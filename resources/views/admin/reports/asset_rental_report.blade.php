@extends('layouts.admin')

@section('title', 'Relatóriu Aset & Transasaun Aluguer')
@section('page-title', 'Relatóriu Aset & Transasaun Aluguer')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.reports.index') }}">Relatóriu</a></li>
    <li class="breadcrumb-item active">Aset & Aluguer</li>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Filter -->
    <div class="card card-default">
        <div class="card-body">
            <form action="{{ route('admin.reports.asset_rental') }}" method="GET" class="form-row align-items-end">
                <div class="col-md-5 form-group mb-0">
                    <label for="branch_id">Sukursál:</label>
                    <select name="branch_id" id="branch_id" class="form-control">
                        <option value="">-- Sukursál Hotu (Konsolidadu) --</option>
                        @foreach($branches as $b)
                            <option value="{{ $b->id }}" {{ $branchId == $b->id ? 'selected' : '' }}>
                                {{ $b->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 form-group mb-0 d-flex">
                    <button type="submit" class="btn btn-emerald mr-2">
                        <i class="fas fa-filter mr-1"></i> Filtra
                    </button>
                    <button type="button" onclick="window.print()" class="btn btn-secondary">
                        <i class="fas fa-print mr-1"></i> Imprime / PDF
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Widgets -->
    <div class="row">
        <div class="col-md-4">
            <div class="info-box bg-primary">
                <span class="info-box-icon"><i class="fas fa-boxes"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Totál Valór Sosa Aset</span>
                    <span class="info-box-number h5 mb-0">{{ format_currency($totalAssetCost) }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="info-box bg-success">
                <span class="info-box-icon"><i class="fas fa-hand-holding-usd"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Totál Reseita Aluguer Hetan</span>
                    <span class="info-box-number h5 mb-0">{{ format_currency($totalRentalIncome) }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="info-box bg-info">
                <span class="info-box-icon"><i class="fas fa-file-invoice"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Fatura Aluguer Hotu</span>
                    <span class="info-box-number h5 mb-0">{{ $rentalsCount }} Fatura</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Assets List -->
    <div class="card card-outline card-success">
        <div class="card-header">
            <h5 class="card-title font-weight-bold mb-0">
                <i class="fas fa-list mr-1"></i> Lista Aset & Rendimentu Aluguer
            </h5>
        </div>
        <div class="card-body p-0 table-responsive">
            <table class="table table-hover table-striped">
                <thead class="bg-light">
                    <tr>
                        <th>Kódigu Aset</th>
                        <th>Naran Aset</th>
                        <th>Kategoria</th>
                        <th>Kondisaun</th>
                        <th class="text-right">Valór Sosa</th>
                        <th class="text-right">Tarifa / Loron</th>
                        <th class="text-center">Totál Aluga</th>
                        <th>Status Atuál</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($assets as $asset)
                        <tr>
                            <td><span class="badge badge-secondary">{{ $asset->asset_code }}</span></td>
                            <td class="font-weight-bold">{{ $asset->name }}</td>
                            <td>{{ $asset->category }}</td>
                            <td><span class="badge badge-info">{{ $asset->condition }}</span></td>
                            <td class="text-right">{{ format_currency($asset->purchase_cost) }}</td>
                            <td class="text-right font-weight-bold text-success">{{ format_currency($asset->rental_rate_daily) }}</td>
                            <td class="text-center font-weight-bold">{{ $asset->rentals->count() }} Dala</td>
                            <td>
                                <span class="badge badge-{{ $asset->status === 'available' ? 'success' : 'warning' }}">
                                    {{ ucfirst($asset->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted py-3">La iha dadus aset.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
