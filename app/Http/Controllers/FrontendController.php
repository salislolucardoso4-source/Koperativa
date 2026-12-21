<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\MemberStatus;
use App\Http\Requests\StoreMemberRequest;
use App\Models\Branch;
use App\Models\Cda;
use App\Models\ClientCare;
use App\Models\ClientCareMessage;
use App\Models\CmsContent;
use App\Models\Group;
use App\Models\LoanProduct;
use App\Models\Member;
use App\Models\MemberSaving;
use App\Services\LoanCalculationService;
use App\Services\MemberService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FrontendController extends Controller
{
    public function __construct(
        protected MemberService $memberService,
        protected LoanCalculationService $loanCalculationService
    ) {}

    public function index(): View
    {
        // Real-time statistics from DB
        $totalMembers = Member::where('status', MemberStatus::ACTIVE->value)->count();
        $totalBranches = Branch::where('is_active', true)->count();
        $totalSavings = MemberSaving::where('status', 'active')->sum('balance');

        // Live CDA & production group statistics from admin panel
        $cdas = Cda::with(['groups', 'branch'])->where('is_active', true)->orderBy('id')->get();
        $totalCdas = $cdas->count();
        $totalGroups = Group::count();
        $totalCdaGroupMembers = $cdas->sum(fn ($c) => $c->groups->sum(fn ($g) => $g->total_members));
        $totalCdaCoreMembers = $cdas->sum(fn ($c) => $c->core_members_total);
        $totalCdaMembers = $totalCdaGroupMembers + $totalCdaCoreMembers;
        $totalCdaFundReceived = round((float) $cdas->sum(fn ($c) => $c->total_fund_received), 2);
        $totalCdaReturn = round((float) $cdas->sum(fn ($c) => $c->total_return_amount), 2);
        $totalCdaReinvestTarget = round((float) $cdas->sum(fn ($c) => $c->total_reinvest_target), 2);
        $totalCdaReinvestActual = round((float) $cdas->sum(fn ($c) => $c->total_reinvest_actual), 2);

        $hero = CmsContent::where('section', 'hero')->where('is_published', true)->first();
        $about = CmsContent::where('section', 'about')->where('is_published', true)->first();
        $visionMission = CmsContent::where('section', 'vision_mission')->where('is_published', true)->first();
        $simulatorContent = CmsContent::where('section', 'simulator')->where('is_published', true)->first();
        $branchesIntro = CmsContent::where('section', 'branches')->where('is_published', true)->first();
        $news = CmsContent::where('section', 'news')->where('is_published', true)->latest()->take(3)->get();

        $loanProducts = LoanProduct::all();
        $branches = Branch::where('is_active', true)->get();
        $clientCares = ClientCare::with('branch')
            ->where('is_active', true)
            ->orderByDesc('is_primary')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $branchesData = $branches->map(function ($b) {
            return [
                'name' => $b->name,
                'code' => $b->code,
                'address' => $b->address,
                'phone' => $b->phone,
                'manager' => $b->manager_name ?? '-',
                'lat' => (float) ($b->latitude ?? -8.5568600),
                'lng' => (float) ($b->longitude ?? 125.5603100),
                'isHead' => str_contains(strtolower($b->name), 'dili') || str_contains(strtolower($b->name), 'sede'),
            ];
        })->values();

        return view('frontend.index', compact(
            'totalMembers',
            'totalBranches',
            'totalSavings',
            'cdas',
            'totalCdas',
            'totalGroups',
            'totalCdaGroupMembers',
            'totalCdaCoreMembers',
            'totalCdaMembers',
            'totalCdaFundReceived',
            'totalCdaReturn',
            'totalCdaReinvestTarget',
            'totalCdaReinvestActual',
            'hero',
            'about',
            'visionMission',
            'simulatorContent',
            'branchesIntro',
            'news',
            'loanProducts',
            'branches',
            'branchesData',
            'clientCares'
        ));
    }

    public function storeClientCareMessage(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'client_care_id' => 'nullable|exists:client_cares,id',
            'full_name' => 'required|string|max:150',
            'phone' => 'required|string|max:40',
            'email' => 'nullable|email|max:150',
            'subject' => 'required|string|max:200',
            'message' => 'required|string|max:2000',
        ]);

        $validated['status'] = 'new';
        ClientCareMessage::create($validated);

        return redirect()->to(route('home') . '#client-care')
            ->with('client_care_success', 'Obrigadu! Ita-boot nia mensajen / reklamasaun haruka ona ba ekipa Atendimentu Kliente. Ami sei kontaktu ita lalais.');
    }

    public function simulateLoan(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'principal' => 'required|numeric|min:1',
            'rate' => 'required|numeric|min:0',
            'tenor' => 'required|integer|min:1|max:120',
            'method' => 'required|in:flat,effective,annuity',
            'admin_percent' => 'nullable|numeric|min:0',
        ]);

        $result = $this->loanCalculationService->calculateSchedule(
            principal: (float) $validated['principal'],
            monthlyRatePercent: (float) $validated['rate'],
            tenorMonths: (int) $validated['tenor'],
            method: $validated['method'],
            adminFeePercent: (float) ($validated['admin_percent'] ?? 0.0)
        );

        return response()->json($result);
    }

    public function registerMember(StoreMemberRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $photo = $request->file('photo');
        $idDoc = $request->file('id_document');

        $data['status'] = MemberStatus::PENDING->value;

        try {
            $member = $this->memberService->registerMember($data, $photo, $idDoc);

            return redirect()->route('home', ['#register'])
                ->with('success', "Obrigado! Rejistrasaun membru '{$member->full_name}' submete ona ho CIF Provisóriu: {$member->cif_number}. Ekipa kooperativa sei halo verifikasaun no ativa ita-boot nia konta.");
        } catch (Exception $e) {
            return redirect()->route('home', ['#register'])
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function verifyMember(string $token): View
    {
        $member = Member::withoutGlobalScopes()
            ->with(['branch', 'savings.savingType'])
            ->where('qr_token', $token)
            ->first();

        if (!$member) {
            abort(404, 'Kartaun membru la válidu ka la eziste iha sistema.');
        }

        return view('frontend.verify_member', compact('member'));
    }
}
