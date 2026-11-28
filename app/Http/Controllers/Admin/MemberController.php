<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\MemberStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMemberRequest;
use App\Models\Branch;
use App\Models\Member;
use App\Repositories\Contracts\MemberRepositoryInterface;
use App\Services\MemberService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MemberController extends Controller
{
    public function __construct(
        protected MemberRepositoryInterface $memberRepository,
        protected MemberService $memberService
    ) {}

    public function index(Request $request): View
    {
        $filters = [
            'search' => $request->input('search'),
            'status' => $request->input('status'),
            'branch_id' => $request->input('branch_id'),
        ];

        $members = $this->memberRepository->getAllPaginated(15, $filters);
        $branches = Branch::where('is_active', true)->get();

        return view('admin.members.index', compact('members', 'branches', 'filters'));
    }

    public function create(): View
    {
        $branches = Branch::where('is_active', true)->get();
        return view('admin.members.create', compact('branches'));
    }

    public function store(StoreMemberRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $photo = $request->file('photo');
        $idDoc = $request->file('id_document');

        $member = $this->memberService->registerMember($data, $photo, $idDoc);

        return redirect()->route('admin.members.show', $member->id)
            ->with('success', "Membru foun '{$member->full_name}' ho CIF: {$member->cif_number} rejista ho susesu!");
    }

    public function show(int $id): View
    {
        $member = $this->memberRepository->findById($id);
        if (!$member) {
            abort(404, 'Membru la hetan.');
        }

        return view('admin.members.show', compact('member'));
    }

    public function edit(int $id): View
    {
        $member = $this->memberRepository->findById($id);
        if (!$member) {
            abort(404, 'Membru la hetan.');
        }

        $branches = Branch::where('is_active', true)->get();
        return view('admin.members.edit', compact('member', 'branches'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $member = Member::findOrFail($id);

        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'occupation' => 'required|string|max:100',
            'monthly_income' => 'required|numeric|min:0',
            'municipality' => 'required|string|max:100',
            'administrative_post' => 'required|string|max:100',
            'suco' => 'required|string|max:100',
            'aldeia' => 'required|string|max:100',
            'address_detail' => 'required|string',
            'status' => 'required|in:pending,active,inactive,resigned',
        ]);

        $this->memberRepository->update($member, $validated);

        return redirect()->route('admin.members.show', $member->id)
            ->with('success', 'Dadus membru atualiza ho susesu!');
    }

    public function approve(int $id): RedirectResponse
    {
        $member = Member::findOrFail($id);

        $this->memberService->approveMember($member);

        return redirect()->back()
            ->with('success', "Membru '{$member->full_name}' hetan aprovasaun no konta poupança inisiál loke ona!");
    }

    public function card(int $id): View
    {
        $member = $this->memberRepository->findById($id);
        if (!$member) {
            abort(404, 'Membru la hetan.');
        }

        return view('admin.members.card', compact('member'));
    }
}
