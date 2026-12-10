<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\MemberStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMemberRequest;
use App\Models\Branch;
use App\Models\Group;
use App\Models\Member;
use App\Models\User;
use App\Repositories\Contracts\MemberRepositoryInterface;
use App\Services\MemberService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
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
        $memberLoginAccounts = Member::withoutGlobalScopes()
            ->with(['user', 'branch'])
            ->whereNotNull('user_id')
            ->orderBy('full_name')
            ->get();

        return view('admin.members.index', compact('members', 'branches', 'filters', 'memberLoginAccounts'));
    }

    public function create(): View
    {
        $branches = Branch::where('is_active', true)->get();
        $groups = Group::where('is_active', true)->orderBy('name')->get();
        return view('admin.members.create', compact('branches', 'groups'));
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
        $groups = Group::where('is_active', true)->orderBy('name')->get();
        return view('admin.members.edit', compact('member', 'branches', 'groups'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $member = Member::findOrFail($id);

        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'group_name' => 'nullable|string|max:150',
            'phone' => 'required|string|max:20',
            'occupation' => 'required|string|max:100',
            'monthly_income' => 'required|numeric|min:0',
            'municipality' => 'required|string|max:100',
            'administrative_post' => 'required|string|max:100',
            'suco' => 'required|string|max:100',
            'aldeia' => 'required|string|max:100',
            'address_detail' => 'required|string',
            'status' => 'required|in:pending,active,inactive,resigned',
            'photo' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            if ($member->photo_path && Storage::disk('public')->exists($member->photo_path)) {
                Storage::disk('public')->delete($member->photo_path);
            }
            $validated['photo_path'] = $request->file('photo')->store('members/photos', 'public');
        }
        unset($validated['photo']);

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

    public function updatePhoto(Request $request, int $id): RedirectResponse
    {
        $member = Member::findOrFail($id);

        $request->validate([
            'photo' => 'required|image|max:2048',
        ]);

        if ($member->photo_path && Storage::disk('public')->exists($member->photo_path)) {
            Storage::disk('public')->delete($member->photo_path);
        }

        $path = $request->file('photo')->store('members/photos', 'public');
        $member->update(['photo_path' => $path]);

        return redirect()->back()->with('success', 'Foto membru atualiza ho susesu!');
    }

    public function resetAllPasswords(Request $request): RedirectResponse
    {
        $authUser = Auth::user();
        abort_unless(
            $authUser && method_exists($authUser, 'hasRole') && $authUser->hasRole('super_admin'),
            403,
            'So Super Admin mak iha autorizasaun atu halo reset password membru hotu.'
        );

        $validated = $request->validate([
            'branch_id' => 'nullable|exists:branches,id',
            'new_password' => 'required|string|min:6|confirmed',
        ]);

        $memberQuery = Member::withoutGlobalScopes()->whereNotNull('user_id');
        if (!empty($validated['branch_id'])) {
            $memberQuery->where('branch_id', (int) $validated['branch_id']);
        }

        $memberUserIds = $memberQuery->pluck('user_id')->unique()->values();

        if ($memberUserIds->isEmpty()) {
            return redirect()->back()->with('error', 'La hetan konta login membru ida atu halo reset password.');
        }

        $hashed = Hash::make($validated['new_password']);

        // Never allow accidental reset of the current Super Admin user
        $affected = User::whereIn('id', $memberUserIds)
            ->where('id', '!=', $authUser->id)
            ->update(['password' => $hashed]);

        return redirect()->back()
            ->with('success', "Password ba konta membru {$affected} reset ho susesu!");
    }

    public function resetPassword(Request $request, int $id): RedirectResponse
    {
        $authUser = Auth::user();
        abort_unless(
            $authUser && method_exists($authUser, 'hasRole') && $authUser->hasRole('super_admin'),
            403,
            'So Super Admin mak iha autorizasaun atu halo reset password membru.'
        );

        $member = Member::withoutGlobalScopes()->with('user')->findOrFail($id);

        if ($member->user) {
            $validated = $request->validate([
                'new_password' => 'required|string|min:6|confirmed',
            ]);

            $member->user->update([
                'password' => Hash::make($validated['new_password']),
            ]);

            return redirect()->back()
                ->with('success', "Password ba membru '{$member->full_name}' ({$member->user->email}) reset ho susesu!");
        }

        $validated = $request->validate([
            'email' => 'required|email|unique:users,email',
            'new_password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'branch_id' => $member->branch_id,
            'name' => $member->full_name,
            'email' => $validated['email'],
            'phone' => $member->phone,
            'password' => Hash::make($validated['new_password']),
            'is_active' => true,
        ]);
        $user->assignRole('member');
        $member->update(['user_id' => $user->id]);

        return redirect()->back()
            ->with('success', "Konta login foun ({$user->email}) no password ba membru '{$member->full_name}' kria ho susesu!");
    }
}
