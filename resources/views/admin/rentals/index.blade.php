@extends('layouts.admin')

@section('title', 'Transasaun Aluguer Aset')
@section('page-title', 'Transasaun Aluguer Aset (Rental)')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
    <li class="breadcrumb-item active">Aluguer Aset</li>
@endsection

@section('content')
<div class="container-fluid">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="row">
        <div class="col-12">
            <div class="card card-outline card-success">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title font-weight-bold">
                        <i class="fas fa-file-invoice mr-1"></i> Lista Fatura & Kontratu Aluguer
                    </h3>
                    <div class="card-tools ml-auto">
                        <a href="{{ route('admin.rentals.create') }}" class="btn btn-emerald btn-sm">
                            <i class="fas fa-plus mr-1"></i> Rejista Aluguer Foun
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead class="bg-light">
                                <tr>
                                    <th>Fatura</th>
                                    <th>Aset</th>
                                    <th>Alugadór</th>
                                    <th>Périodu Aluga</th>
                                    <th>Total ($)</th>
                                    <th>Selu Ona ($)</th>
                                    <th>Status Pagamentu</th>
                                    <th>Status Aluguer</th>
                                    <th class="text-center">Asaun</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($rentals as $rental)
                                    <tr>
                                        <td>
                                            <a href="{{ route('admin.rentals.show', $rental->id) }}" class="font-weight-bold text-emerald">
                                                {{ $rental->invoice_number }}
                                            </a>
                                        </td>
                                        <td>
                                            <span class="font-weight-bold">{{ $rental->asset->name ?? '-' }}</span><br>
                                            <small class="text-muted">{{ $rental->asset->asset_code ?? '' }}</small>
                                        </td>
                                        <td>
                                            <span class="font-weight-bold">{{ $rental->renter_name }}</span>
                                            <small class="badge badge-{{ $rental->renter_type === 'member' ? 'success' : 'secondary' }} ml-1">
                                                {{ $rental->renter_type === 'member' ? 'Membru' : 'Públiku' }}
                                            </small><br>
                                            <small class="text-muted"><i class="fas fa-phone fa-xs"></i> {{ $rental->renter_phone }}</small>
                                        </td>
                                        <td>
                                            <small>{{ $rental->start_date->format('d/m/Y') }} - {{ $rental->end_date->format('d/m/Y') }}</small><br>
                                            <small class="badge badge-light border">{{ $rental->duration_units }} {{ $rental->rate_type === 'daily' ? 'Loron' : 'Oras' }}</small>
                                        </td>
                                        <td class="font-weight-bold">{{ format_currency($rental->total_amount) }}</td>
                                        <td class="text-success font-weight-bold">{{ format_currency($rental->paid_amount) }}</td>
                                        <td>
                                            @if($rental->payment_status === 'paid')
                                                <span class="badge badge-success"><i class="fas fa-check-circle mr-1"></i> Selu Hotu</span>
                                            @elseif($rental->payment_status === 'partially_paid')
                                                <span class="badge badge-warning text-dark"><i class="fas fa-clock mr-1"></i> Selu Balun</span>
                                            @else
                                                <span class="badge badge-danger"><i class="fas fa-times mr-1"></i> Seidauk Selu</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($rental->rental_status === 'active')
                                                <span class="badge badge-primary">Ativu</span>
                                            @elseif($rental->rental_status === 'completed')
                                                <span class="badge badge-secondary">Finalizadu</span>
                                            @elseif($rental->rental_status === 'cancelled')
                                                <span class="badge badge-danger">Kanseladu</span>
                                            @else
                                                <span class="badge badge-info">{{ ucfirst($rental->rental_status) }}</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('admin.rentals.show', $rental->id) }}" class="btn btn-sm btn-info" title="Haree Detallu">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.rentals.receipt', $rental->id) }}" target="_blank" class="btn btn-sm btn-secondary" title="Imprime Kwitansi">
                                                <i class="fas fa-print"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center py-4 text-muted">Seidauk iha transasaun aluguer aset.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
