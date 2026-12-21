@extends('layouts.admin')

@section('title', $cda->name . ' (' . $cda->year . ')')
@section('page-title')
    {{ $cda->name }}
    <small class="badge badge-success ml-2">{{ $cda->code }}</small>
@endsection

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.cdas.index') }}">CDA & Re-investimentu</a></li>
    <li class="breadcrumb-item active">{{ $cda->name }}</li>
@endsection

@push('styles')
<style>
    .cda-hero {
        position: relative;
        overflow: hidden;
        border-radius: 16px;
        background: linear-gradient(135deg, #064e3b 0%, #047857 55%, #0d9488 100%);
        color: #fff;
        padding: 1.5rem 1.75rem;
        margin-bottom: 1.25rem;
        box-shadow: 0 12px 28px -10px rgba(4, 120, 87, 0.4);
    }
    .cda-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        background: rgba(255,255,255,0.15);
        border: 1px solid rgba(255,255,255,0.22);
        border-radius: 999px;
        padding: 0.25rem 0.75rem;
        font-size: 0.78rem;
        font-weight: 600;
        color: #ecfdf5;
    }
    .cda-kpi {
        border-radius: 14px;
        border: 1px solid rgba(15, 23, 42, 0.06);
        background: #fff;
        padding: 1rem 1.15rem;
        box-shadow: 0 4px 16px -6px rgba(15, 23, 42, 0.08);
        height: 100%;
    }
    .tabular-nums { font-variant-numeric: tabular-nums; }
</style>
@endpush

@section('content')
@php
    $totalGroupF = $cda->groups->sum('members_female');
    $totalGroupM = $cda->groups->sum('members_male');
    $totalGroupY = $cda->groups->sum('members_youth');
    $totalGroupMembers = $totalGroupF + $totalGroupM + $totalGroupY;

    $totalMemberPool = round($cda->total_reinvest_actual * ((float)$cda->member_share_percent / 100), 2);
    $totalCdaRetained = round($cda->total_reinvest_actual - $totalMemberPool, 2);

    $discrepantGroups = $cda->groups->filter(fn ($g) => !is_null($g->members_female_alt) && $g->members_female_alt !== $g->members_female);
    $vacantOfficers = $cda->officers->filter(fn ($o) => $o->is_vacant);
@endphp

<!-- Hero Header -->
<div class="cda-hero">
    <div class="d-flex flex-wrap justify-content-between align-items-center" style="gap: 1rem;">
        <div>
            <div class="d-flex flex-wrap mb-2" style="gap: 0.45rem;">
                <span class="cda-pill"><i class="fas fa-calendar-alt text-warning"></i> Tinan {{ $cda->year }}</span>
                <span class="cda-pill"><i class="fas fa-map-marker-alt text-warning"></i> Suco {{ $cda->suco }}, PA {{ $cda->administrative_post }}, {{ $cda->municipality }}</span>
                @if($cda->branch)
                    <span class="cda-pill"><i class="fas fa-sitemap text-warning"></i> {{ $cda->branch->name }}</span>
                @endif
                <span class="cda-pill"><i class="fas fa-users text-warning"></i> Núkleu CDA: {{ $cda->core_members_total }} (F:{{ $cda->members_female }}, M:{{ $cda->members_male }}, Joven:{{ $cda->members_youth }})</span>
            </div>
            <h3 class="font-weight-bold mb-1">{{ $cda->name }} — Re-investimentu & Alokasaun Poupança</h3>
            <p class="mb-0 small" style="color: rgba(236,253,245,0.88);">
                Regra: Re-investe <strong>{{ number_format((float)$cda->reinvest_percent, 0) }}%</strong> husi retornu • Fahe <strong>{{ number_format((float)$cda->member_share_percent, 0) }}%</strong> ba poupança membru (PP ${{ number_format((float)$cda->pp_amount, 2) }}, PO ${{ number_format((float)$cda->po_amount, 2) }}/mensal, ADN ${{ number_format((float)$cda->adn_amount, 2) }}, restu PV) &amp; <strong>{{ number_format(100 - (float)$cda->member_share_percent, 0) }}%</strong> ba CDA.
            </p>
        </div>
        <div class="d-flex flex-wrap" style="gap: 0.5rem;">
            <a href="{{ route('admin.cdas.index') }}" class="btn btn-light btn-sm font-weight-bold text-success">
                <i class="fas fa-arrow-left mr-1"></i> Lista CDA
            </a>
            <a href="{{ route('admin.cdas.edit', $cda->id) }}" class="btn btn-warning btn-sm font-weight-bold">
                <i class="fas fa-edit mr-1"></i> Hadia CDA
            </a>
        </div>
    </div>
</div>

<!-- KPI Summary Cards -->
<div class="row mb-4">
    <div class="col-6 col-xl-2 mb-3 mb-xl-0">
        <div class="cda-kpi">
            <div class="small text-muted font-weight-bold text-uppercase">Total Osan Simu</div>
            <div class="h5 font-weight-bold text-dark tabular-nums mb-1">${{ number_format($cda->total_fund_received, 2) }}</div>
            <small class="text-muted">Diretu CDA: ${{ number_format((float)$cda->direct_fund_received, 2) }}</small>
        </div>
    </div>
    <div class="col-6 col-xl-2 mb-3 mb-xl-0">
        <div class="cda-kpi">
            <div class="small text-muted font-weight-bold text-uppercase">Total Retornu</div>
            <div class="h5 font-weight-bold text-primary tabular-nums mb-1">${{ number_format($cda->total_return_amount, 2) }}</div>
            <small class="text-muted">{{ $cda->groups->count() }} Grupu ativu</small>
        </div>
    </div>
    <div class="col-6 col-xl-2 mb-3 mb-xl-0">
        <div class="cda-kpi">
            <div class="small text-muted font-weight-bold text-uppercase">Target ({{ number_format((float)$cda->reinvest_percent, 0) }}%)</div>
            <div class="h5 font-weight-bold text-info tabular-nums mb-1">${{ number_format($cda->total_reinvest_target, 2) }}</div>
            <small class="text-muted">Sheet 1 (Target)</small>
        </div>
    </div>
    <div class="col-6 col-xl-2 mb-3 mb-xl-0">
        <div class="cda-kpi">
            <div class="small text-muted font-weight-bold text-uppercase">Realizasaun Atual</div>
            <div class="h5 font-weight-bold text-success tabular-nums mb-1">${{ number_format($cda->total_reinvest_actual, 2) }}</div>
            @php $pctPaid = $cda->total_reinvest_target > 0 ? round(($cda->total_reinvest_actual / $cda->total_reinvest_target) * 100, 1) : 0; @endphp
            <small class="text-success font-weight-bold">{{ $pctPaid }}% husi target</small>
        </div>
    </div>
    <div class="col-6 col-xl-2 mb-3 mb-xl-0">
        <div class="cda-kpi">
            <div class="small text-muted font-weight-bold text-uppercase">Deve / Saldo Líq.</div>
            @php $netDiff = $cda->net_balance_difference; @endphp
            <div class="h5 font-weight-bold {{ $netDiff < 0 ? 'text-danger' : 'text-success' }} tabular-nums mb-1">
                {{ $netDiff < 0 ? '-$' . number_format(abs($netDiff), 2) : '+$' . number_format($netDiff, 2) }}
            </div>
            <small class="text-muted">Deve: ${{ number_format($cda->total_gross_debt, 2) }} | Saldo: ${{ number_format($cda->total_gross_credit, 2) }}</small>
        </div>
    </div>
    <div class="col-6 col-xl-2">
        <div class="cda-kpi">
            <div class="small text-muted font-weight-bold text-uppercase">Fahe {{ number_format((float)$cda->member_share_percent, 0) }}% / {{ number_format(100 - (float)$cda->member_share_percent, 0) }}%</div>
            <div class="h6 font-weight-bold text-dark tabular-nums mb-1">Membru: ${{ number_format($totalMemberPool, 2) }}</div>
            <small class="text-muted">CDA: ${{ number_format($totalCdaRetained, 2) }}</small>
        </div>
    </div>
</div>

<!-- Audit / Data Review Notice -->
@if($cda->notes || $discrepantGroups->isNotEmpty() || $vacantOfficers->isNotEmpty())
<div class="alert alert-warning shadow-sm" style="border-radius: 12px; border-left: 5px solid #d97706;">
    <h6 class="font-weight-bold mb-1"><i class="fas fa-clipboard-check mr-1"></i> Nota Review & Validasaun Dadus:</h6>
    <ul class="mb-0 pl-3 small">
        @if($cda->notes)
            <li>{{ $cda->notes }}</li>
        @endif
        @foreach($discrepantGroups as $dg)
            <li><strong>Diferensa membru iha {{ $dg->name }}:</strong> Sheet 1 hakerek F={{ $dg->members_female_alt }} (Total {{ $dg->members_female_alt + $dg->members_male + $dg->members_youth }}), maibé Sheet 2 hakerek F={{ $dg->members_female }} (Total {{ $dg->total_members }}).</li>
        @endforeach
        @if($vacantOfficers->isNotEmpty())
            <li><strong>Pozisaun vakante ({{ $vacantOfficers->count() }}):</strong> {{ $vacantOfficers->pluck('role_title')->implode(', ') }}.</li>
        @endif
    </ul>
</div>
@endif

<!-- Table 1: Production Groups & Target vs Actual Reinvestment -->
<div class="card card-outline card-success shadow-sm mb-4">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap" style="gap: 0.5rem;">
        <h3 class="card-title font-weight-bold mb-0">
            <i class="fas fa-layer-group mr-1 text-success"></i> 1. Grupu Produsaun & Re-investimentu (Target {{ number_format((float)$cda->reinvest_percent, 0) }}% vs Atual)
        </h3>
        <button type="button" class="btn btn-emerald btn-sm" data-toggle="modal" data-target="#addGroupModal">
            <i class="fas fa-plus mr-1"></i> Aumenta Grupu
        </button>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover m-0">
                <thead class="bg-light">
                    <tr>
                        <th>Grupu</th>
                        <th class="text-center">F</th>
                        <th class="text-center">M</th>
                        <th class="text-center">Joven</th>
                        <th class="text-center">Total</th>
                        <th>Tipu Atividades</th>
                        <th class="text-right">Osan Simu ($)</th>
                        <th class="text-right">Retornu ($)</th>
                        <th class="text-right">Target {{ number_format((float)$cda->reinvest_percent, 0) }}%</th>
                        <th class="text-right">Atual ($)</th>
                        <th class="text-right">Deve / Saldo</th>
                        <th>Nota</th>
                        <th class="text-center" style="min-width: 110px;">Asaun</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($cda->groups as $g)
                        <tr class="{{ $g->is_retired ? 'table-danger' : '' }}">
                            <td>
                                <strong>{{ $g->name }}</strong>
                                @if($g->is_retired)
                                    <span class="badge badge-dark ml-1">Retira</span>
                                @endif
                                @if(!is_null($g->members_female_alt) && $g->members_female_alt !== $g->members_female)
                                    <span class="badge badge-warning ml-1" title="Sheet 1: F={{ $g->members_female_alt }}, Sheet 2: F={{ $g->members_female }}">
                                        <i class="fas fa-exclamation-triangle"></i>
                                    </span>
                                @endif
                            </td>
                            <td class="text-center">{{ $g->members_female }}</td>
                            <td class="text-center">{{ $g->members_male }}</td>
                            <td class="text-center">{{ $g->members_youth }}</td>
                            <td class="text-center font-weight-bold">
                                {{ $g->total_members > 0 ? $g->total_members : '-' }}
                            </td>
                            <td>
                                {{ $g->activity_type }}
                                @if($g->activity_detail)
                                    <br><small class="text-muted">{{ $g->activity_detail }}</small>
                                @endif
                            </td>
                            <td class="text-right tabular-nums">${{ number_format((float)$g->fund_received, 2) }}</td>
                            <td class="text-right tabular-nums">
                                @if($g->return_note)
                                    <span class="badge {{ $g->is_retired ? 'badge-danger' : 'badge-warning' }}">{{ $g->return_note }}</span>
                                @else
                                    ${{ number_format((float)$g->return_amount, 2) }}
                                @endif
                            </td>
                            <td class="text-right tabular-nums text-info font-weight-bold">
                                ${{ number_format((float)$g->reinvest_target, 2) }}
                                @if($g->is_retired)
                                    <br><small class="text-muted">(100% kapitál)</small>
                                @endif
                            </td>
                            <td class="text-right tabular-nums text-success font-weight-bold">
                                ${{ number_format((float)$g->reinvest_actual, 2) }}
                                @if(!is_null($g->actual_rate_percent) && !$g->is_retired && abs($g->actual_rate_percent - (float)$cda->reinvest_percent) > 0.5)
                                    <br><small class="badge badge-warning">{{ number_format($g->actual_rate_percent, 1) }}%</small>
                                @endif
                            </td>
                            <td class="text-right tabular-nums">
                                @if($g->status === 'retira')
                                    <span class="badge badge-dark px-2 py-1">Grupu Retira ({{ $g->balance_difference == 0 ? 'Devolve 100%' : '$' . number_format((float)$g->balance_difference, 2) }})</span>
                                @elseif($g->status === 'pendente')
                                    <span class="badge badge-secondary px-2 py-1">Seidauk Retornu</span>
                                @else
                                    <span class="badge {{ $g->status_badge_class }} px-2 py-1">
                                        {{ $g->balance_difference < 0 ? '-$' . number_format(abs((float)$g->balance_difference), 2) : ($g->balance_difference > 0 ? '+$' . number_format((float)$g->balance_difference, 2) : '$0.00') }}
                                        ({{ $g->status_label }})
                                    </span>
                                @endif
                            </td>
                            <td><small class="text-muted">{{ $g->notes ?? '-' }}</small></td>
                            <td class="text-center text-nowrap">
                                <button type="button" class="btn btn-warning btn-xs" title="Hadia" onclick='openEditGroupModal(@json($g))'>
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form action="{{ route('admin.cdas.groups.destroy', [$cda->id, $g->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Tebes atu hamoos grupu {{ addslashes($g->name) }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-xs" title="Hamoos">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="13" class="text-center py-3 text-muted">Seidauk iha grupu.</td></tr>
                    @endforelse

                    <!-- Direct CDA Fund row -->
                    @if((float)$cda->direct_fund_received > 0 || $cda->core_members_total > 0)
                    <tr class="table-warning">
                        <td><strong>CDA (Diretu)</strong></td>
                        <td class="text-center">{{ $cda->members_female }}</td>
                        <td class="text-center">{{ $cda->members_male }}</td>
                        <td class="text-center">{{ $cda->members_youth }}</td>
                        <td class="text-center font-weight-bold">{{ $cda->core_members_total }}</td>
                        <td><small class="text-muted">Alokasaun operasionál CDA</small></td>
                        <td class="text-right tabular-nums font-weight-bold">${{ number_format((float)$cda->direct_fund_received, 2) }}</td>
                        <td class="text-right">-</td>
                        <td class="text-right">-</td>
                        <td class="text-right">-</td>
                        <td class="text-right">-</td>
                        <td colspan="2"><small class="text-muted">Membru núkleu CDA</small></td>
                    </tr>
                    @endif
                </tbody>
                <tfoot class="bg-light font-weight-bold">
                    <tr>
                        <td>TOTAL</td>
                        <td class="text-center">{{ $totalGroupF }}</td>
                        <td class="text-center">{{ $totalGroupM }}</td>
                        <td class="text-center">{{ $totalGroupY }}</td>
                        <td class="text-center">{{ $totalGroupMembers }}</td>
                        <td>{{ $cda->groups->pluck('activity_type')->unique()->count() }} Tipu</td>
                        <td class="text-right tabular-nums">${{ number_format($cda->total_fund_received, 2) }}</td>
                        <td class="text-right tabular-nums">${{ number_format($cda->total_return_amount, 2) }}</td>
                        <td class="text-right tabular-nums text-info">${{ number_format($cda->total_reinvest_target, 2) }}</td>
                        <td class="text-right tabular-nums text-success">${{ number_format($cda->total_reinvest_actual, 2) }}</td>
                        <td class="text-right tabular-nums {{ $netDiff < 0 ? 'text-danger' : 'text-success' }}">
                            {{ $netDiff < 0 ? '-$' . number_format(abs($netDiff), 2) : '+$' . number_format($netDiff, 2) }}
                        </td>
                        <td colspan="2"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<!-- Table 2: 60% Member Savings Allocation Breakdown -->
@if((float)$cda->member_share_percent > 0)
<div class="card card-outline card-info shadow-sm mb-4">
    <div class="card-header">
        <h3 class="card-title font-weight-bold mb-0">
            <i class="fas fa-piggy-bank mr-1 text-info"></i> 2. Alokasaun Poupança {{ number_format((float)$cda->member_share_percent, 0) }}% kada Membru (PP, PO, ADN, PV) &amp; {{ number_format(100 - (float)$cda->member_share_percent, 0) }}% CDA
        </h3>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover m-0">
                <thead class="bg-light">
                    <tr>
                        <th>Grupu</th>
                        <th class="text-center">Total Membru</th>
                        <th class="text-right">Re-investe Atual</th>
                        <th class="text-right">Média/Pessoa</th>
                        <th class="text-right">{{ number_format((float)$cda->member_share_percent, 0) }}% / Pessoa</th>
                        <th class="text-right">PP (${{ number_format((float)$cda->pp_amount, 0) }})</th>
                        <th class="text-right">PO (${{ number_format((float)$cda->po_amount, 0) }})</th>
                        <th class="text-right">ADN (${{ number_format((float)$cda->adn_amount, 0) }})</th>
                        <th class="text-right">PV (Voluntária)</th>
                        <th class="text-right">Total {{ number_format((float)$cda->member_share_percent, 0) }}% Membru</th>
                        <th class="text-right">Total {{ number_format(100 - (float)$cda->member_share_percent, 0) }}% CDA</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($cda->groups as $g)
                        @php $alloc = $g->allocation_breakdown; @endphp
                        <tr>
                            <td><strong>{{ $g->name }}</strong></td>
                            <td class="text-center">{{ $alloc['total_members'] }}</td>
                            <td class="text-right tabular-nums">${{ number_format((float)$g->reinvest_actual, 2) }}</td>
                            <td class="text-right tabular-nums">${{ number_format($alloc['per_member_gross'], 2) }}</td>
                            <td class="text-right tabular-nums font-weight-bold text-primary">${{ number_format($alloc['per_member_share'], 2) }}</td>
                            <td class="text-right tabular-nums">${{ number_format($alloc['pp'], 2) }}</td>
                            <td class="text-right tabular-nums">${{ number_format($alloc['po'], 2) }}</td>
                            <td class="text-right tabular-nums">${{ number_format($alloc['adn'], 2) }}</td>
                            <td class="text-right tabular-nums font-weight-bold text-success">${{ number_format($alloc['pv'], 2) }}</td>
                            <td class="text-right tabular-nums font-weight-bold">${{ number_format($alloc['total_member_pool'], 2) }}</td>
                            <td class="text-right tabular-nums font-weight-bold text-info">${{ number_format($alloc['total_cda_retained'], 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="11" class="text-center py-3 text-muted">Seidauk iha dadus alokasaun.</td></tr>
                    @endforelse
                </tbody>
                <tfoot class="bg-light font-weight-bold">
                    <tr>
                        <td>TOTAL</td>
                        <td class="text-center">{{ $totalGroupMembers }}</td>
                        <td class="text-right tabular-nums">${{ number_format($cda->total_reinvest_actual, 2) }}</td>
                        <td colspan="6" class="text-right text-muted small">Total fahe ba poupança membru &amp; retidu iha CDA:</td>
                        <td class="text-right tabular-nums text-success">${{ number_format($totalMemberPool, 2) }}</td>
                        <td class="text-right tabular-nums text-info">${{ number_format($totalCdaRetained, 2) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@else
<div class="alert alert-info shadow-sm mb-4" style="border-radius: 12px;">
    <i class="fas fa-info-circle mr-1"></i>
    <strong>Alokasaun Poupança 60% / 40% seidauk ativu:</strong> Dadus Excel ba <strong>{{ $cda->name }}</strong> seidauk inklui regra fahe poupança PP/PO/ADN/PV. Atu ativa regra fahe ba membru, klik <strong>Hadia CDA</strong> no define persentajen <em>Ba Membru (%)</em>.
</div>
@endif

<!-- Table 3: CDA Organizational Structure & Contacts -->
<div class="card card-outline card-primary shadow-sm mb-4">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap" style="gap: 0.5rem;">
        <h3 class="card-title font-weight-bold mb-0">
            <i class="fas fa-sitemap mr-1 text-primary"></i> 3. Estrutura Diretiva &amp; Kontaktu BDR / CDA
        </h3>
        <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addOfficerModal">
            <i class="fas fa-user-plus mr-1"></i> Aumenta Pozisaun
        </button>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover m-0">
                <thead class="bg-light">
                    <tr>
                        <th style="width: 60px;" class="text-center">#</th>
                        <th>Pozisaun / Departamentu</th>
                        <th>Naran Responsável</th>
                        <th>Telefone / WA</th>
                        <th>Nota</th>
                        <th class="text-center" style="width: 110px;">Asaun</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($cda->officers as $idx => $off)
                        <tr>
                            <td class="text-center">{{ $idx + 1 }}</td>
                            <td><strong>{{ $off->role_title }}</strong></td>
                            <td>
                                @if($off->full_name)
                                    {{ $off->full_name }}
                                @else
                                    <span class="badge badge-warning">Vakante / Seidauk prienxe</span>
                                @endif
                            </td>
                            <td>{{ $off->phone ?? '-' }}</td>
                            <td><small class="text-muted">{{ $off->extra_note ?? '-' }}</small></td>
                            <td class="text-center text-nowrap">
                                <button type="button" class="btn btn-warning btn-xs" title="Hadia" onclick='openEditOfficerModal(@json($off))'>
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form action="{{ route('admin.cdas.officers.destroy', [$cda->id, $off->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Tebes atu hamoos pozisaun {{ addslashes($off->role_title) }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-xs" title="Hamoos">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-3 text-muted">Seidauk iha estrutura diretiva.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Group Modal -->
<div class="modal fade" id="addGroupModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-emerald text-white">
                <h5 class="modal-title font-weight-bold"><i class="fas fa-plus-circle mr-1"></i> Aumenta Grupu ba {{ $cda->name }}</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form action="{{ route('admin.cdas.groups.store', $cda->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="font-weight-bold small">Naran Grupu <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="font-weight-bold small">Liga ba Naran Grupu (Master)</label>
                            <select name="group_id" class="form-control">
                                <option value="">-- Opsionál --</option>
                                @foreach($masterGroups as $mg)
                                    <option value="{{ $mg->id }}">{{ $mg->name }} ({{ $mg->code }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-7 mb-3">
                            <label class="font-weight-bold small">Tipu Atividades <span class="text-danger">*</span></label>
                            <input type="text" name="activity_type" class="form-control" placeholder="Ex: Hakiak Karau Vaka" required>
                        </div>
                        <div class="col-md-5 mb-3">
                            <label class="font-weight-bold small">Detallu Atividade</label>
                            <input type="text" name="activity_detail" class="form-control" placeholder="Ex: 19 cabesas">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="font-weight-bold small">Membru F</label>
                            <input type="number" name="members_female" class="form-control" value="0" min="0" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="font-weight-bold small">Membru M</label>
                            <input type="number" name="members_male" class="form-control" value="0" min="0" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="font-weight-bold small">Joven</label>
                            <input type="number" name="members_youth" class="form-control" value="0" min="0" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="font-weight-bold small">F Alternativa (Sheet 1)</label>
                            <input type="number" name="members_female_alt" class="form-control" min="0" placeholder="Opsionál">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="font-weight-bold small">Osan Simu ($) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="fund_received" class="form-control" value="0" min="0" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="font-weight-bold small">Retornu ($) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="return_amount" class="form-control" value="0" min="0" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="font-weight-bold small">Re-investe Atual ($) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="reinvest_actual" class="form-control" value="0" min="0" required>
                        </div>
                        <div class="col-md-7 mb-3">
                            <label class="font-weight-bold small">Nota Retornu (opsionál, ex: "6,250 ton", "Grupu Retira")</label>
                            <input type="text" name="return_note" class="form-control" placeholder="Husik mamuk se retornu iha USD">
                        </div>
                        <div class="col-md-5 mb-3 d-flex align-items-center">
                            <div class="custom-control custom-switch mt-3">
                                <input type="checkbox" name="is_retired" class="custom-control-input" id="addGroupRetired" value="1">
                                <label class="custom-control-label font-weight-bold text-danger" for="addGroupRetired">Grupu Retira (devolve 100%)</label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <label class="font-weight-bold small">Nota</label>
                            <textarea name="notes" class="form-control" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-emerald font-weight-bold">Grava Grupu</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Group Modal -->
<div class="modal fade" id="editGroupModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title font-weight-bold"><i class="fas fa-edit mr-1"></i> Hadia Grupu CDA</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form id="edit-group-form" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="font-weight-bold small">Naran Grupu <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="eg-name" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="font-weight-bold small">Liga ba Naran Grupu (Master)</label>
                            <select name="group_id" id="eg-group-id" class="form-control">
                                <option value="">-- Opsionál --</option>
                                @foreach($masterGroups as $mg)
                                    <option value="{{ $mg->id }}">{{ $mg->name }} ({{ $mg->code }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-7 mb-3">
                            <label class="font-weight-bold small">Tipu Atividades <span class="text-danger">*</span></label>
                            <input type="text" name="activity_type" id="eg-activity-type" class="form-control" required>
                        </div>
                        <div class="col-md-5 mb-3">
                            <label class="font-weight-bold small">Detallu Atividade</label>
                            <input type="text" name="activity_detail" id="eg-activity-detail" class="form-control">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="font-weight-bold small">Membru F</label>
                            <input type="number" name="members_female" id="eg-f" class="form-control" min="0" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="font-weight-bold small">Membru M</label>
                            <input type="number" name="members_male" id="eg-m" class="form-control" min="0" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="font-weight-bold small">Joven</label>
                            <input type="number" name="members_youth" id="eg-y" class="form-control" min="0" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="font-weight-bold small">F Alternativa (Sheet 1)</label>
                            <input type="number" name="members_female_alt" id="eg-f-alt" class="form-control" min="0">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="font-weight-bold small">Osan Simu ($) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="fund_received" id="eg-fund" class="form-control" min="0" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="font-weight-bold small">Retornu ($) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="return_amount" id="eg-return" class="form-control" min="0" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="font-weight-bold small">Re-investe Atual ($) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="reinvest_actual" id="eg-actual" class="form-control" min="0" required>
                        </div>
                        <div class="col-md-7 mb-3">
                            <label class="font-weight-bold small">Nota Retornu (opsionál, ex: "6,250 ton", "Grupu Retira")</label>
                            <input type="text" name="return_note" id="eg-return-note" class="form-control">
                        </div>
                        <div class="col-md-5 mb-3 d-flex align-items-center">
                            <div class="custom-control custom-switch mt-3">
                                <input type="checkbox" name="is_retired" class="custom-control-input" id="eg-retired" value="1">
                                <label class="custom-control-label font-weight-bold text-danger" for="eg-retired">Grupu Retira (devolve 100%)</label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <label class="font-weight-bold small">Nota</label>
                            <textarea name="notes" id="eg-notes" class="form-control" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-warning font-weight-bold">Salva Modifikasaun</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add Officer Modal -->
<div class="modal fade" id="addOfficerModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title font-weight-bold"><i class="fas fa-user-plus mr-1"></i> Aumenta Pozisaun Diretiva</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form action="{{ route('admin.cdas.officers.store', $cda->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label class="font-weight-bold small">Pozisaun / Departamentu <span class="text-danger">*</span></label>
                        <input type="text" name="role_title" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold small">Naran Responsável (husik mamuk se vakante)</label>
                        <input type="text" name="full_name" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold small">Telefone / WA</label>
                        <input type="text" name="phone" class="form-control">
                    </div>
                    <div class="form-group mb-0">
                        <label class="font-weight-bold small">Nota</label>
                        <input type="text" name="extra_note" class="form-control">
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-primary font-weight-bold">Grava Pozisaun</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Officer Modal -->
<div class="modal fade" id="editOfficerModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title font-weight-bold"><i class="fas fa-edit mr-1"></i> Hadia Pozisaun Diretiva</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form id="edit-officer-form" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="form-group">
                        <label class="font-weight-bold small">Pozisaun / Departamentu <span class="text-danger">*</span></label>
                        <input type="text" name="role_title" id="eo-role" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold small">Naran Responsável (husik mamuk se vakante)</label>
                        <input type="text" name="full_name" id="eo-name" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold small">Telefone / WA</label>
                        <input type="text" name="phone" id="eo-phone" class="form-control">
                    </div>
                    <div class="form-group mb-0">
                        <label class="font-weight-bold small">Nota</label>
                        <input type="text" name="extra_note" id="eo-note" class="form-control">
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-warning font-weight-bold">Salva Modifikasaun</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openEditGroupModal(g) {
    document.getElementById('edit-group-form').action = "{{ url('admin/cdas/' . $cda->id . '/groups') }}/" + g.id;
    document.getElementById('eg-name').value = g.name || '';
    document.getElementById('eg-group-id').value = g.group_id || '';
    document.getElementById('eg-activity-type').value = g.activity_type || '';
    document.getElementById('eg-activity-detail').value = g.activity_detail || '';
    document.getElementById('eg-f').value = g.members_female ?? 0;
    document.getElementById('eg-m').value = g.members_male ?? 0;
    document.getElementById('eg-y').value = g.members_youth ?? 0;
    document.getElementById('eg-f-alt').value = g.members_female_alt ?? '';
    document.getElementById('eg-fund').value = g.fund_received ?? 0;
    document.getElementById('eg-return').value = g.return_amount ?? 0;
    document.getElementById('eg-actual').value = g.reinvest_actual ?? 0;
    document.getElementById('eg-return-note').value = g.return_note || '';
    document.getElementById('eg-retired').checked = !!g.is_retired;
    document.getElementById('eg-notes').value = g.notes || '';
    $('#editGroupModal').modal('show');
}

function openEditOfficerModal(o) {
    document.getElementById('edit-officer-form').action = "{{ url('admin/cdas/' . $cda->id . '/officers') }}/" + o.id;
    document.getElementById('eo-role').value = o.role_title || '';
    document.getElementById('eo-name').value = o.full_name || '';
    document.getElementById('eo-phone').value = o.phone || '';
    document.getElementById('eo-note').value = o.extra_note || '';
    $('#editOfficerModal').modal('show');
}
</script>
@endpush
