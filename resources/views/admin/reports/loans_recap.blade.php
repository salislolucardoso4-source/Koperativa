@extends('layouts.admin')

@section('title', 'Rekapitulasaun Kréditu (Rekap Pinjaman)')
@section('page-title', 'Rekapitulasaun Kréditu (Rekap Pinjaman)')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.reports.index') }}">Relatóriu</a></li>
    <li class="breadcrumb-item active">Rekap Kréditu</li>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Filter -->
    <div class="card card-default">
        <div class="card-body">
            <form action="{{ route('admin.reports.loans_recap') }}" method="GET" class="form-row align-items-end">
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

    <!-- Summary Metrics -->
    <div class="row">
        <div class="col-md-3">
            <div class="info-box bg-success">
                <span class="info-box-icon"><i class="fas fa-hand-holding-usd"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Totál Dezemborsa</span>
                    <span class="info-box-number h5 mb-0">{{ format_currency($totalDisbursed) }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="info-box bg-warning">
                <span class="info-box-icon"><i class="fas fa-clock"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Sisa Dívida Prinsipál</span>
                    <span class="info-box-number h5 mb-0">{{ format_currency($totalRemaining) }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="info-box bg-info">
                <span class="info-box-icon"><i class="fas fa-file-contract"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Kréditu Ativu</span>
                    <span class="info-box-number h5 mb-0">{{ $activeLoansCount }} Kontratu</span>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="info-box bg-secondary">
                <span class="info-box-icon"><i class="fas fa-check-double"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Kréditu Selu Hotu (Lunas)</span>
                    <span class="info-box-number h5 mb-0">{{ $paidOffCount }} Kontratu</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Loan List -->
    <div class="card card-outline card-success">
        <div class="card-header">
            <h5 class="card-title font-weight-bold mb-0">
                <i class="fas fa-list mr-1"></i> Lista Portofóliu Kréditu Membru
            </h5>
        </div>
        <div class="card-body p-0 table-responsive">
            <table class="table table-hover table-striped">
                <thead class="bg-light">
                    <tr>
                        <th>Númeru Kréditu</th>
                        <th>Membru</th>
                        <th>Produtu</th>
                        <th class="text-right">Montante Prinsipál</th>
                        <th class="text-right">Sisa Dívida</th>
                        <th class="text-center">Prazu</th>
                        <th>Kolektibilidade</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($loans as $loan)
                        <tr>
                            <td>
                                <a href="{{ route('admin.loans.show', $loan->id) }}" class="font-weight-bold text-emerald">
                                    {{ $loan->loan_number }}
                                </a>
                            </td>
                            <td>
                                <span class="font-weight-bold">{{ $loan->member->full_name }}</span><br>
                                <small class="text-muted">{{ $loan->member->cif_number }}</small>
                            </td>
                            <td>{{ $loan->loanProduct->name }}</td>
                            <td class="text-right font-weight-bold">{{ format_currency($loan->principal_amount) }}</td>
                            <td class="text-right font-weight-bold text-danger">{{ format_currency($loan->remaining_principal) }}</td>
                            <td class="text-center">{{ $loan->tenor_months }} Fulan</td>
                            <td>
                                <span class="badge badge-info">{{ $loan->collectibility->value ?? 'Lancar' }}</span>
                            </td>
                            <td>
                                <span class="badge badge-{{ $loan->status->value === 'paid_off' ? 'success' : ($loan->status->value === 'disbursed' ? 'primary' : 'warning') }}">
                                    {{ ucfirst(str_replace('_', ' ', $loan->status->value)) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted py-3">La iha dadus kréditu.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
