<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Group;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GroupController extends Controller
{
    public function index(): View
    {
        $groups = Group::withCount('branches')->orderBy('code')->get();
        return view('admin.groups.index', compact('groups'));
    }

    public function create(): View
    {
        return view('admin.groups.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => 'required|string|max:20|unique:groups,code',
            'name' => 'required|string|max:150|unique:groups,name',
            'leader_name' => 'nullable|string|max:150',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $validated['code'] = strtoupper(trim($validated['code']));
        $validated['is_active'] = $request->boolean('is_active', true);

        Group::create($validated);

        return redirect()->route('admin.groups.index')
            ->with('success', "Naran grupu '{$validated['name']}' kria ho susesu!");
    }

    public function edit(int $id): View
    {
        $group = Group::findOrFail($id);
        return view('admin.groups.edit', compact('group'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $group = Group::findOrFail($id);
        $oldName = $group->name;

        $validated = $request->validate([
            'code' => 'required|string|max:20|unique:groups,code,' . $group->id,
            'name' => 'required|string|max:150|unique:groups,name,' . $group->id,
            'leader_name' => 'nullable|string|max:150',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $validated['code'] = strtoupper(trim($validated['code']));
        $validated['is_active'] = $request->boolean('is_active');

        $group->update($validated);

        // Keep branches synced if the group name changed
        if ($oldName !== $validated['name']) {
            Branch::where('group_name', $oldName)->update(['group_name' => $validated['name']]);
        }

        return redirect()->route('admin.groups.index')
            ->with('success', "Dadus grupu '{$validated['name']}' atualiza ho susesu!");
    }

    public function destroy(int $id): RedirectResponse
    {
        $group = Group::findOrFail($id);
        $name = $group->name;

        Branch::where('group_name', $name)->update(['group_name' => null]);
        $group->delete();

        return redirect()->route('admin.groups.index')
            ->with('success', "Grupu '{$name}' hamoos ho susesu!");
    }
}
