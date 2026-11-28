@extends('layouts.admin')

@section('title', 'Detallu Aluguer Aset')
@section('page-title', 'Detallu Fatura Aluguer: ' . $rental->invoice_number)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.rentals.index') }}">Aluguer</a></li>
    <li class="breadcrumb-item active">{{ $rental->invoice_number }}</li>
@endsection

@section('content')
<div class="container-fluid">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    <div class="row">
        <!-- Invoice Details -->
        <div class="col-md-8">
            <div class="card card-outline card-success">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title font-weight-bold">
                        <i class="fas fa-file-invoice-dollar mr-1"></i> Informasaun Fatura Aluguer
                    </h3>
                    <div class="card-tools ml-auto">
                        <a href="{{ route('admin.rentals.receipt', $rental->id) }}" target="_blank" class="btn btn-sm btn-secondary">
                            <i class="fas fa-print mr-1"></i> Imprime Kwitansi / Fatura
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-sm-6">
                            <h6 class="mb-1 text-muted">Sukursál:</h6>
                            <h5 class="font-weight-bold text-dark">{{ $rental->branch->name ?? '-' }}</h5>
                            <div>Kódigu Sukursál: {{ $rental->branch->code ?? '-' }}</div>
                            <div>Data Rejistu: {{ $rental->created_at->format('d/m/Y H:i') }}</div>
                        </div>
                        <div class="col-sm-6 text-sm-right">
                            <h6 class="mb-1 text-muted">Númeru Fatura:</h6>
                            <h4 class="font-weight-bold text-emerald">{{ $rental->invoice_number }}</h4>
                            <div>Status Aluguer: 
                                <span class="badge badge-{{ $rental->rental_status === 'completed' ? 'secondary' : 'primary' }}">
                                    {{ ucfirst($rental->rental_status) }}
                                </span>
                            </div>
                            <div>Status Pagamentu: 
                                <span class="badge badge-{{ $rental->payment_status === 'paid' ? 'success' : 'warning' }}">
                                    {{ ucfirst($rental->payment_status) }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="row mb-4 border-top pt-3">
                        <div class="col-sm-6">
                            <h6 class="font-weight-bold text-secondary">Dadus Alugadór:</h6>
                            <p class="mb-1 font-weight-bold">{{ $rental->renter_name }}</p>
                            <p class="mb-1 text-muted">Tipu: <span class="badge badge-info">{{ ucfirst($rental->renter_type) }}</span></p>
                            <p class="mb-1"><i class="fas fa-phone mr-1"></i> {{ $rental->renter_phone }}</p>
                            @if($rental->renter_identity_number)
                                <p class="mb-0"><i class="fas fa-id-card mr-1"></i> {{ $rental->renter_identity_number }}</p>
                            @endif
                        </div>
                        <div class="col-sm-6">
                            <h6 class="font-weight-bold text-secondary">Dadus Aset:</h6>
                            <p class="mb-1 font-weight-bold">{{ $rental->asset->name ?? '-' }}</p>
                            <p class="mb-1 text-muted">Kódigu Aset: <span class="badge badge-secondary">{{ $rental->asset->asset_code ?? '-' }}</span></p>
                            <p class="mb-1">Kategoria: {{ $rental->asset->category ?? '-' }}</p>
                            <p class="mb-0">Périodu: {{ $rental->start_date->format('d/m/Y H:i') }} to {{ $rental->end_date->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="bg-light">
                                <tr>
                                    <th>Deskrisaun</th>
                                    <th class="text-center">Durasaun</th>
                                    <th class="text-right">Tarifa / Unidade</th>
                                    <th class="text-right">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <strong>Aluguer: {{ $rental->asset->name ?? '-' }}</strong><br>
                                        <small class="text-muted">Tarifa: {{ ucfirst($rental->rate_type) }}</small>
                                    </td>
                                    <td class="text-center">{{ $rental->duration_units }} {{ $rental->rate_type === 'daily' ? 'Loron' : 'Oras' }}</td>
                                    <td class="text-right">{{ format_currency($rental->rate_per_unit) }}</td>
                                    <td class="text-right font-weight-bold">{{ format_currency($rental->rental_fee) }}</td>
                                </tr>
                                @if((float)$rental->deposit_amount > 0)
                                    <tr>
                                        <td colspan="3" class="text-right">Depózitu Guaranția (Jaminan):</td>
                                        <td class="text-right font-weight-bold">{{ format_currency($rental->deposit_amount) }}</td>
                                    </tr>
                                @endif
                                @if((float)$rental->discount_amount > 0)
                                    <tr>
                                        <td colspan="3" class="text-right text-danger">Deskontu:</td>
                                        <td class="text-right text-danger font-weight-bold">- {{ format_currency($rental->discount_amount) }}</td>
                                    </tr>
                                @endif
                                <tr class="bg-light">
                                    <td colspan="3" class="text-right font-weight-bold">TOTAL MONTANTE:</td>
                                    <td class="text-right font-weight-bold text-dark h5">{{ format_currency($rental->total_amount) }}</td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="text-right font-weight-bold text-success">SELU ONA:</td>
                                    <td class="text-right font-weight-bold text-success">{{ format_currency($rental->paid_amount) }}</td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="text-right font-weight-bold text-danger">SISA DEVE:</td>
                                    <td class="text-right font-weight-bold text-danger">{{ format_currency($rental->remaining_due) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment & Action Column -->
        <div class="col-md-4">
            @if($rental->remaining_due > 0)
                <div class="card card-outline card-warning">
                    <div class="card-header">
                        <h4 class="card-title font-weight-bold"><i class="fas fa-hand-holding-usd mr-1"></i> Selu Sisa Aluguer</h4>
                    </div>
                    <form action="{{ route('admin.rentals.pay', $rental->id) }}" method="POST">
                        @csrf
                        <div class="card-body">
                            <div class="form-group">
                                <label for="amount">Montante Pagamentu ($ USD)</label>
                                <input type="number" step="0.01" name="amount" id="amount" class="form-control" max="{{ $rental->remaining_due }}" value="{{ $rental->remaining_due }}" required>
                            </div>
                            <p class="text-muted small">Pagamentu ne'e sei grava automatikamente ba buku jurnál jerál (Auto-Journaling).</p>
                        </div>
                        <div class="card-footer">
                            <button type="submit" class="btn btn-warning btn-block font-weight-bold">
                                <i class="fas fa-money-bill-wave mr-1"></i> Konfirma Pagamentu
                            </button>
                        </div>
                    </form>
                </div>
            @endif

            @if($rental->rental_status === 'active')
                <div class="card card-outline card-info">
                    <div class="card-header">
                        <h4 class="card-title font-weight-bold"><i class="fas fa-undo mr-1"></i> Finaliza & Entrega Aset</h4>
                    </div>
                    <div class="card-body">
                        <p class="text-muted">Wainhira durasaun aluguer remata ona no aset fila fali mai sukursál, konfirma atu muda status aset ba <strong>Disponivel</strong>.</p>
                        <form action="{{ route('admin.rentals.complete', $rental->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-info btn-block font-weight-bold" onclick="return confirm('Tebes aset ne\'e entrega ona no aluguer remata?')">
                                <i class="fas fa-check-double mr-1"></i> Finaliza Aluguer
                            </button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
