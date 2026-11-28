<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BranchController extends Controller
{
    public function index(): View
    {
        $branches = Branch::withCount(['members', 'loans'])->get();
        return view('admin.branches.index', compact('branches'));
    }

    public function create(): View
    {
        return view('admin.branches.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => 'required|string|max:10|unique:branches,code',
            'name' => 'required|string|max:255',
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

        $validated['is_active'] = $request->boolean('is_active', true);

        Branch::create($validated);

        return redirect()->route('admin.branches.index')
            ->with('success', "Sukursál foun '{$validated['name']}' kria ho susesu!");
    }

    public function edit(int $id): View
    {
        $branch = Branch::findOrFail($id);
        return view('admin.branches.edit', compact('branch'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $branch = Branch::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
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
}
