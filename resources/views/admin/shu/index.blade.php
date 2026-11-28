@extends('layouts.admin')

@section('title', 'Distribuisaun SHU')
@section('page-title', 'Distribuisaun Sobra husi Rezultadu (SHU)')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">SHU</li>
@endsection

@section('content')
<div class="card card-outline card-success shadow-sm">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <h3 class="card-title font-weight-bold">
                <i class="fas fa-percentage mr-1 text-success"></i> Istóriku Distribuisaun SHU ba Membru Sira
            </h3>
            <div class="card-tools">
                <a href="{{ route('admin.shu.create') }}" class="btn btn-emerald btn-sm">
                    <i class="fas fa-calculator mr-1"></i> Kalkula SHU Foun
                </a>
            </div>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover m-0">
                <thead class="bg-light">
                    <tr>
                        <th>Tinan Fiskál</th>
                        <th>Sukursál</th>
                        <th class="text-right">Total Lukru Líkidu</th>
                        <th>Fahe Pool (Poupança / Kréditu / Rezerva)</th>
                        <th>Status</th>
                        <th>Data Distribui</th>
                        <th class="text-center">Asaun</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($distributions as $d)
                        <tr>
                            <td class="font-weight-bold h5 mb-0 text-success">{{ $d->fiscal_year }}</td>
                            <td><span class="badge badge-light border">{{ $d->branch->name ?? 'Konsolidadu (Sukursál Hotu)' }}</span></td>
                            <td class="text-right font-weight-bold text-dark h6 mb-0">
                                ${{ number_format((float)$d->total_net_profit, 2) }}
                            </td>
                            <td>
                                <span class="badge badge-success">{{ $d->member_saving_pool_percent }}% Poupança</span>
                                <span class="badge badge-primary">{{ $d->member_loan_pool_percent }}% Kréditu</span>
                                <span class="badge badge-secondary">{{ $d->reserve_fund_percent }}% Rezerva</span>
                            </td>
                            <td>
                                @if($d->status === 'distributed')
                                    <span class="badge badge-success"><i class="fas fa-check-circle mr-1"></i> Distribuidu</span>
                                @else
                                    <span class="badge badge-warning text-dark"><i class="fas fa-clock mr-1"></i> Esboso (Draft)</span>
                                @endif
                            </td>
                            <td><small>{{ $d->distributed_at ? $d->distributed_at->format('d/m/Y H:i') : '-' }}</small></td>
                            <td class="text-center">
                                <a href="{{ route('admin.shu.show', $d->id) }}" class="btn btn-info btn-sm">
                                    <i class="fas fa-eye mr-1"></i> Detallu & Alokasaun
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                <i class="fas fa-percentage fa-2x mb-2 d-block"></i>
                                Seidauk iha kalkulasaun SHU rejistadu.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-light">
        {{ $distributions->links() }}
    </div>
</div>
@endsection
