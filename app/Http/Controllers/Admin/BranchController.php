<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Group;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BranchController extends Controller
{
    public function index(Request $request): View
    {
        $query = Branch::withCount(['members', 'loans']);

        if ($search = trim((string) $request->input('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('municipality', 'like', "%{$search}%")
                    ->orWhere('administrative_post', 'like', "%{$search}%")
                    ->orWhere('aldeia', 'like', "%{$search}%")
                    ->orWhere('manager_name', 'like', "%{$search}%");
            });
        }

        if ($groupFilter = $request->input('group_name')) {
            $query->where('group_name', $groupFilter);
        }

        $branches = $query->orderBy('id')->get();
        $groups = Group::orderBy('name')->get();

        return view('admin.branches.index', compact('branches', 'groups'));
    }

    public function create(): View
    {
        $groups = Group::where('is_active', true)->orderBy('name')->get();
        return view('admin.branches.create', compact('groups'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => 'required|string|max:10|unique:branches,code',
            'name' => 'required|string|max:255',
            'group_name' => 'nullable|string|max:150',
            'municipality' => 'required|string|max:100',
            'administrative_post' => 'nullable|string|max:100',
            'suco' => 'nullable|string|max:100',
            'aldeia' => 'nullable|string|max:100',
            'address' => 'required|string',
            'phone' => 'required|string|max:20',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'manager_name' => 'nullable|string|max:255',
            'is_active' => 'boolean',
        ]);

        $validated['code'] = strtoupper(trim($validated['code']));
        $validated['is_active'] = $request->boolean('is_active', true);

        Branch::create($validated);

        return redirect()->route('admin.branches.index')
            ->with('success', "Sukursál foun '{$validated['name']}' kria ho susesu!");
    }

    public function show(int $id): View
    {
        $branch = Branch::withCount(['members', 'loans', 'users', 'memberSavings'])->findOrFail($id);
        return view('admin.branches.show', compact('branch'));
    }

    public function edit(int $id): View
    {
        $branch = Branch::findOrFail($id);
        $groups = Group::where('is_active', true)->orderBy('name')->get();
        return view('admin.branches.edit', compact('branch', 'groups'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $branch = Branch::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'group_name' => 'nullable|string|max:150',
            'municipality' => 'required|string|max:100',
            'administrative_post' => 'nullable|string|max:100',
            'suco' => 'nullable|string|max:100',
            'aldeia' => 'nullable|string|max:100',
            'address' => 'required|string',
            'phone' => 'required|string|max:20',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'manager_name' => 'nullable|string|max:255',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $branch->update($validated);

        return redirect()->route('admin.branches.index')
            ->with('success', 'Dadus sukursál atualiza ho susesu!');
    }

    public function destroy(int $id): RedirectResponse
    {
        $branch = Branch::withCount(['members', 'loans', 'users', 'memberSavings', 'journals'])->findOrFail($id);

        $linkedCount = $branch->members_count
            + $branch->loans_count
            + $branch->users_count
            + $branch->member_savings_count
            + $branch->journals_count;

        if ($linkedCount > 0) {
            return redirect()->route('admin.branches.index')
                ->with('error', "La bele hamoos sukursál '{$branch->name}' tanba sei iha dadus membru/kréditu/uzuariu ne'ebé liga. Favor desativa de'it status sukursál.");
        }

        $name = $branch->name;
        $branch->delete();

        return redirect()->route('admin.branches.index')
            ->with('success', "Sukursál '{$name}' hamoos ho susesu!");
    }
}
