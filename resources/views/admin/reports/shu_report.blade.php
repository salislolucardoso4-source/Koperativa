@extends('layouts.admin')

@section('title', 'Relatóriu Alokasaun & Distribuisaun SHU')
@section('page-title', 'Relatóriu Alokasaun & Distribuisaun SHU')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.reports.index') }}">Relatóriu</a></li>
    <li class="breadcrumb-item active">Alokasaun SHU</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="card card-outline card-success">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title font-weight-bold mb-0">
                <i class="fas fa-percentage mr-1"></i> Istóriku Distribuisaun SHU Kada Tinan Fiskál
            </h5>
            <div class="card-tools ml-auto">
                <button type="button" onclick="window.print()" class="btn btn-secondary btn-sm">
                    <i class="fas fa-print mr-1"></i> Imprime / PDF
                </button>
            </div>
        </div>
        <div class="card-body p-0 table-responsive">
            <table class="table table-hover table-striped">
                <thead class="bg-light">
                    <tr>
                        <th>Tinan Fiskál</th>
                        <th>Sukursál</th>
                        <th class="text-right">Lukru Líkidu (SHU)</th>
                        <th class="text-center">Jasa Modal (%)</th>
                        <th class="text-center">Jasa Usaha (%)</th>
                        <th class="text-center">Rezerva (%)</th>
                        <th class="text-center">Membru Simu</th>
                        <th>Status</th>
                        <th class="text-center">Asaun</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($distributions as $dist)
                        <tr>
                            <td class="font-weight-bold text-emerald h5">{{ $dist->fiscal_year }}</td>
                            <td>{{ $dist->branch->name ?? 'Konsolidadu' }}</td>
                            <td class="text-right font-weight-bold text-success">{{ format_currency($dist->total_net_profit) }}</td>
                            <td class="text-center">{{ $dist->member_saving_pool_percent }}%</td>
                            <td class="text-center">{{ $dist->member_loan_pool_percent }}%</td>
                            <td class="text-center">{{ $dist->reserve_fund_percent }}%</td>
                            <td class="text-center font-weight-bold">{{ $dist->allocations->count() }} Membru</td>
                            <td>
                                <span class="badge badge-{{ $dist->status === 'distributed' ? 'success' : 'warning' }}">
                                    {{ ucfirst($dist->status) }}
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.shu.show', $dist->id) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye mr-1"></i> Rekap Membru
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="text-center text-muted py-3">La iha dadus distribuisaun SHU.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
