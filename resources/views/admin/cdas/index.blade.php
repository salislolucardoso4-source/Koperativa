@extends('layouts.admin')

@section('title', 'CDA & Re-investimentu Grupu')
@section('page-title', 'Jestaun CDA & Re-investimentu Grupu')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">CDA & Re-investimentu</li>
@endsection

@section('content')
<!-- Summary KPI Row -->
<div class="row mb-3">
    <div class="col-6 col-lg-3 mb-3">
        <div class="info-box shadow-sm mb-0" style="border-radius: 14px;">
            <span class="info-box-icon bg-success elevation-1" style="border-radius: 12px;"><i class="fas fa-seedling"></i></span>
            <div class="info-box-content">
                <span class="info-box-text text-muted small font-weight-bold">Total CDA / Grupu</span>
                <span class="info-box-number h6 mb-0 font-weight-bold">{{ $summary['total_cdas'] }} CDA · {{ $summary['total_groups'] }} Grupu</span>
                <small class="text-muted">{{ $cdas->sum(fn($c) => $c->groups->sum('total_members')) }} membru grupu (+{{ $cdas->sum('core_members_total') }} núkleu)</small>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3 mb-3">
        <div class="info-box shadow-sm mb-0" style="border-radius: 14px;">
            <span class="info-box-icon bg-info elevation-1" style="border-radius: 12px;"><i class="fas fa-hand-holding-usd"></i></span>
            <div class="info-box-content">
                <span class="info-box-text text-muted small font-weight-bold">Total Osan Simu</span>
                <span class="info-box-number h5 mb-0 font-weight-bold">${{ number_format((float) $summary['total_fund_received'], 2) }}</span>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3 mb-3">
        <div class="info-box shadow-sm mb-0" style="border-radius: 14px;">
            <span class="info-box-icon bg-primary elevation-1" style="border-radius: 12px;"><i class="fas fa-chart-line"></i></span>
            <div class="info-box-content">
                <span class="info-box-text text-muted small font-weight-bold">Total Retornu</span>
                <span class="info-box-number h5 mb-0 font-weight-bold">${{ number_format((float) $summary['total_return'], 2) }}</span>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3 mb-3">
        <div class="info-box shadow-sm mb-0" style="border-radius: 14px;">
            <span class="info-box-icon {{ $summary['net_diff'] < 0 ? 'bg-danger' : 'bg-success' }} elevation-1" style="border-radius: 12px;"><i class="fas fa-balance-scale"></i></span>
            <div class="info-box-content">
                <span class="info-box-text text-muted small font-weight-bold">Atual / Target Re-investe</span>
                <span class="info-box-number h6 mb-0 font-weight-bold">${{ number_format((float) $summary['total_actual'], 2) }} / ${{ number_format((float) $summary['total_target'], 2) }}</span>
                <small class="{{ $summary['net_diff'] < 0 ? 'text-danger' : 'text-success' }} font-weight-bold">
                    {{ $summary['net_diff'] < 0 ? 'Deve: $' . number_format(abs((float) $summary['net_diff']), 2) : 'Saldo: $' . number_format((float) $summary['net_diff'], 2) }}
                </small>
            </div>
        </div>
    </div>
</div>

<div class="card card-outline card-success shadow-sm">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap" style="gap: 0.5rem;">
            <h3 class="card-title font-weight-bold mb-0">
                <i class="fas fa-table mr-1 text-success"></i> Lista CDA & Atividade Produsaun
            </h3>
            <div class="card-tools">
                <a href="{{ route('admin.cdas.create') }}" class="btn btn-emerald btn-sm">
                    <i class="fas fa-plus mr-1"></i> Aumenta CDA Foun
                </a>
            </div>
        </div>
    </div>

    <div class="card-body border-bottom py-2 bg-light">
        <form action="{{ route('admin.cdas.index') }}" method="GET" class="form-row align-items-center">
            <div class="col-md-6 mb-2 mb-md-0">
                <input type="text" name="search" class="form-control form-control-sm" value="{{ request('search') }}" placeholder="Buka kódigu, naran CDA, suku, postu administrativu, munisípiu...">
            </div>
            <div class="col-md-3 mb-2 mb-md-0">
                <select name="year" class="form-control form-control-sm">
                    <option value="">-- Tinan Hotu --</option>
                    @foreach($years as $y)
                        <option value="{{ $y }}" {{ (string) request('year') === (string) $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 text-md-right">
                <button type="submit" class="btn btn-sm btn-emerald">
                    <i class="fas fa-search mr-1"></i> Buka
                </button>
                @if(request('search') || request('year'))
                    <a href="{{ route('admin.cdas.index') }}" class="btn btn-sm btn-secondary ml-1">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover m-0">
                <thead class="bg-light">
                    <tr>
                        <th>Kódigu</th>
                        <th>Naran CDA</th>
                        <th>Lokalizasaun</th>
                        <th class="text-center">Tinan</th>
                        <th class="text-center">Grupu</th>
                        <th class="text-right">Total Osan Simu</th>
                        <th class="text-right">Total Retornu</th>
                        <th class="text-right">Target</th>
                        <th class="text-right">Atual</th>
                        <th class="text-right">Deve / Saldo</th>
                        <th class="text-center" style="min-width: 190px;">Asaun</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($cdas as $cda)
                        @php $diff = $cda->net_balance_difference; @endphp
                        <tr>
                            <td><code class="font-weight-bold text-success">{{ $cda->code }}</code></td>
                            <td>
                                <a href="{{ route('admin.cdas.show', $cda->id) }}" class="font-weight-bold text-dark">
                                    {{ $cda->name }}
                                </a>
                                @if($cda->branch)
                                    <br><small class="text-muted"><i class="fas fa-sitemap mr-1"></i>{{ $cda->branch->name }}</small>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $cda->suco }}</strong>, PA {{ $cda->administrative_post }}
                                <br><small class="text-muted">{{ $cda->municipality }}{{ $cda->aldeia ? ' • Aldeia ' . $cda->aldeia : '' }}</small>
                            </td>
                            <td class="text-center"><span class="badge badge-secondary">{{ $cda->year }}</span></td>
                            <td class="text-center"><span class="badge badge-info px-2 py-1">{{ $cda->groups->count() }}</span></td>
                            <td class="text-right font-weight-bold">${{ number_format($cda->total_fund_received, 2) }}</td>
                            <td class="text-right">${{ number_format($cda->total_return_amount, 2) }}</td>
                            <td class="text-right">${{ number_format($cda->total_reinvest_target, 2) }}</td>
                            <td class="text-right font-weight-bold text-success">${{ number_format($cda->total_reinvest_actual, 2) }}</td>
                            <td class="text-right">
                                @if($diff < -0.009)
                                    <span class="badge badge-danger px-2 py-1">-${{ number_format(abs($diff), 2) }} (Deve)</span>
                                @elseif($diff > 0.009)
                                    <span class="badge badge-info px-2 py-1">+${{ number_format($diff, 2) }} (Saldo)</span>
                                @else
                                    <span class="badge badge-success px-2 py-1">Lunas</span>
                                @endif
                            </td>
                            <td class="text-center text-nowrap">
                                <a href="{{ route('admin.cdas.show', $cda->id) }}" class="btn btn-info btn-sm" title="Detallu & Alokasaun">
                                    <i class="fas fa-eye"></i> Detallu
                                </a>
                                <a href="{{ route('admin.cdas.edit', $cda->id) }}" class="btn btn-warning btn-sm" title="Hadia">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.cdas.destroy', $cda->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Tebes atu hamoos CDA {{ addslashes($cda->name) }} ho grupu hotu iha laran?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Hamoos">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="text-center py-4 text-muted">Seidauk iha dadus CDA.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
