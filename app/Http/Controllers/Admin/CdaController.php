<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Cda;
use App\Models\CdaGroup;
use App\Models\CdaOfficer;
use App\Models\Group;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CdaController extends Controller
{
    public function index(Request $request): View
    {
        $query = Cda::with(['branch', 'groups', 'officers']);

        if ($search = trim((string) $request->input('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('municipality', 'like', "%{$search}%")
                    ->orWhere('administrative_post', 'like', "%{$search}%")
                    ->orWhere('suco', 'like', "%{$search}%")
                    ->orWhere('aldeia', 'like', "%{$search}%");
            });
        }

        if ($year = $request->input('year')) {
            $query->where('year', (int) $year);
        }

        $cdas = $query->orderByDesc('year')->orderBy('name')->get();
        $years = Cda::select('year')->distinct()->orderByDesc('year')->pluck('year');

        $summary = [
            'total_cdas' => $cdas->count(),
            'total_groups' => $cdas->sum(fn ($c) => $c->groups->count()),
            'total_fund_received' => $cdas->sum(fn ($c) => $c->total_fund_received),
            'total_return' => $cdas->sum(fn ($c) => $c->total_return_amount),
            'total_target' => $cdas->sum(fn ($c) => $c->total_reinvest_target),
            'total_actual' => $cdas->sum(fn ($c) => $c->total_reinvest_actual),
            'net_diff' => $cdas->sum(fn ($c) => $c->net_balance_difference),
        ];

        return view('admin.cdas.index', compact('cdas', 'years', 'summary'));
    }

    public function create(): View
    {
        $branches = Branch::where('is_active', true)->orderBy('name')->get();
        return view('admin.cdas.create', compact('branches'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => 'required|string|max:30|unique:cdas,code',
            'name' => 'required|string|max:150',
            'branch_id' => 'nullable|exists:branches,id',
            'municipality' => 'required|string|max:100',
            'administrative_post' => 'required|string|max:100',
            'suco' => 'required|string|max:100',
            'aldeia' => 'nullable|string|max:100',
            'year' => 'required|integer|min:2000|max:2100',
            'members_female' => 'required|integer|min:0',
            'members_male' => 'required|integer|min:0',
            'members_youth' => 'required|integer|min:0',
            'direct_fund_received' => 'required|numeric|min:0',
            'reinvest_percent' => 'required|numeric|min:0|max:100',
            'member_share_percent' => 'required|numeric|min:0|max:100',
            'pp_amount' => 'required|numeric|min:0',
            'po_amount' => 'required|numeric|min:0',
            'adn_amount' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $validated['code'] = strtoupper(trim($validated['code']));
        $validated['is_active'] = $request->boolean('is_active', true);

        $cda = Cda::create($validated);

        return redirect()->route('admin.cdas.show', $cda->id)
            ->with('success', "CDA '{$cda->name}' kria ho susesu!");
    }

    public function show(int $id): View
    {
        $cda = Cda::with(['branch', 'groups.group', 'officers'])->findOrFail($id);
        $masterGroups = Group::where('is_active', true)->orderBy('name')->get();

        return view('admin.cdas.show', compact('cda', 'masterGroups'));
    }

    public function edit(int $id): View
    {
        $cda = Cda::findOrFail($id);
        $branches = Branch::where('is_active', true)->orderBy('name')->get();

        return view('admin.cdas.edit', compact('cda', 'branches'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $cda = Cda::with('groups')->findOrFail($id);

        $validated = $request->validate([
            'code' => 'required|string|max:30|unique:cdas,code,' . $cda->id,
            'name' => 'required|string|max:150',
            'branch_id' => 'nullable|exists:branches,id',
            'municipality' => 'required|string|max:100',
            'administrative_post' => 'required|string|max:100',
            'suco' => 'required|string|max:100',
            'aldeia' => 'nullable|string|max:100',
            'year' => 'required|integer|min:2000|max:2100',
            'members_female' => 'required|integer|min:0',
            'members_male' => 'required|integer|min:0',
            'members_youth' => 'required|integer|min:0',
            'direct_fund_received' => 'required|numeric|min:0',
            'reinvest_percent' => 'required|numeric|min:0|max:100',
            'member_share_percent' => 'required|numeric|min:0|max:100',
            'pp_amount' => 'required|numeric|min:0',
            'po_amount' => 'required|numeric|min:0',
            'adn_amount' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $oldPercent = (float) $cda->reinvest_percent;
        $validated['code'] = strtoupper(trim($validated['code']));
        $validated['is_active'] = $request->boolean('is_active');

        $cda->update($validated);

        // Recalculate group targets if reinvest percent changed
        if (abs($oldPercent - (float) $validated['reinvest_percent']) > 0.001) {
            foreach ($cda->groups as $g) {
                $calc = CdaGroup::computeFinancials(
                    (float) $g->return_amount,
                    (float) $validated['reinvest_percent'],
                    (float) $g->reinvest_actual
                );
                $g->update($calc);
            }
        }

        return redirect()->route('admin.cdas.show', $cda->id)
            ->with('success', "Dadus CDA '{$cda->name}' atualiza ho susesu!");
    }

    public function destroy(int $id): RedirectResponse
    {
        $cda = Cda::findOrFail($id);
        $name = $cda->name;
        $cda->delete();

        return redirect()->route('admin.cdas.index')
            ->with('success', "CDA '{$name}' hamoos ho susesu!");
    }

    public function storeGroup(Request $request, int $id): RedirectResponse
    {
        $cda = Cda::findOrFail($id);

        $validated = $request->validate([
            'group_id' => 'nullable|exists:groups,id',
            'name' => 'required|string|max:150',
            'activity_type' => 'required|string|max:150',
            'activity_detail' => 'nullable|string|max:100',
            'members_female' => 'required|integer|min:0',
            'members_male' => 'required|integer|min:0',
            'members_youth' => 'required|integer|min:0',
            'members_female_alt' => 'nullable|integer|min:0',
            'fund_received' => 'required|numeric|min:0',
            'return_amount' => 'required|numeric|min:0',
            'return_note' => 'nullable|string|max:100',
            'reinvest_actual' => 'required|numeric|min:0',
            'is_retired' => 'nullable|boolean',
            'notes' => 'nullable|string',
        ]);

        $isRetired = $request->boolean('is_retired');
        $validated['is_retired'] = $isRetired;

        $calc = CdaGroup::computeFinancials(
            (float) $validated['return_amount'],
            (float) $cda->reinvest_percent,
            (float) $validated['reinvest_actual'],
            $isRetired,
            (float) $validated['fund_received']
        );

        $cda->groups()->create(array_merge($validated, $calc));

        return redirect()->route('admin.cdas.show', $cda->id)
            ->with('success', "Grupu '{$validated['name']}' aumenta ona ba {$cda->name}!");
    }

    public function updateGroup(Request $request, int $id, int $groupId): RedirectResponse
    {
        $cda = Cda::findOrFail($id);
        $group = $cda->groups()->findOrFail($groupId);

        $validated = $request->validate([
            'group_id' => 'nullable|exists:groups,id',
            'name' => 'required|string|max:150',
            'activity_type' => 'required|string|max:150',
            'activity_detail' => 'nullable|string|max:100',
            'members_female' => 'required|integer|min:0',
            'members_male' => 'required|integer|min:0',
            'members_youth' => 'required|integer|min:0',
            'members_female_alt' => 'nullable|integer|min:0',
            'fund_received' => 'required|numeric|min:0',
            'return_amount' => 'required|numeric|min:0',
            'return_note' => 'nullable|string|max:100',
            'reinvest_actual' => 'required|numeric|min:0',
            'is_retired' => 'nullable|boolean',
            'notes' => 'nullable|string',
        ]);

        $isRetired = $request->boolean('is_retired');
        $validated['is_retired'] = $isRetired;

        $calc = CdaGroup::computeFinancials(
            (float) $validated['return_amount'],
            (float) $cda->reinvest_percent,
            (float) $validated['reinvest_actual'],
            $isRetired,
            (float) $validated['fund_received']
        );

        $group->update(array_merge($validated, $calc));

        return redirect()->route('admin.cdas.show', $cda->id)
            ->with('success', "Dadus grupu '{$validated['name']}' atualiza ho susesu!");
    }

    public function destroyGroup(int $id, int $groupId): RedirectResponse
    {
        $cda = Cda::findOrFail($id);
        $group = $cda->groups()->findOrFail($groupId);
        $name = $group->name;
        $group->delete();

        return redirect()->route('admin.cdas.show', $cda->id)
            ->with('success', "Grupu '{$name}' hamoos husi {$cda->name}!");
    }

    public function storeOfficer(Request $request, int $id): RedirectResponse
    {
        $cda = Cda::findOrFail($id);

        $validated = $request->validate([
            'role_title' => 'required|string|max:150',
            'full_name' => 'nullable|string|max:150',
            'phone' => 'nullable|string|max:50',
            'extra_note' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $validated['sort_order'] = (int) ($validated['sort_order'] ?? ($cda->officers()->max('sort_order') + 1));

        $cda->officers()->create($validated);

        return redirect()->route('admin.cdas.show', $cda->id)
            ->with('success', "Struktura '{$validated['role_title']}' aumenta ho susesu!");
    }

    public function updateOfficer(Request $request, int $id, int $officerId): RedirectResponse
    {
        $cda = Cda::findOrFail($id);
        $officer = $cda->officers()->findOrFail($officerId);

        $validated = $request->validate([
            'role_title' => 'required|string|max:150',
            'full_name' => 'nullable|string|max:150',
            'phone' => 'nullable|string|max:50',
            'extra_note' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $validated['sort_order'] = (int) ($validated['sort_order'] ?? $officer->sort_order);

        $officer->update($validated);

        return redirect()->route('admin.cdas.show', $cda->id)
            ->with('success', "Struktura '{$validated['role_title']}' atualiza ho susesu!");
    }

    public function destroyOfficer(int $id, int $officerId): RedirectResponse
    {
        $cda = Cda::findOrFail($id);
        $officer = $cda->officers()->findOrFail($officerId);
        $role = $officer->role_title;
        $officer->delete();

        return redirect()->route('admin.cdas.show', $cda->id)
            ->with('success', "Struktura '{$role}' hamoos ho susesu!");
    }
}
