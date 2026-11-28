@extends('layouts.admin')

@section('title', 'Relatóriu Fluksu Kaixa (Cash Flow)')
@section('page-title', 'Relatóriu Fluksu Kaixa (Cash Flow)')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.reports.index') }}">Relatóriu</a></li>
    <li class="breadcrumb-item active">Fluksu Kaixa</li>
@endsection

@push('styles')
<style>
    @media print {
        .main-header, .main-sidebar, .breadcrumb, .filter-section, .btn-print, footer { display: none !important; }
        .content-wrapper { margin-left: 0 !important; padding: 0 !important; background: white !important; }
        .card { border: none !important; box-shadow: none !important; }
        .print-header { display: block !important; }
    }
    .print-header { display: none; }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <!-- Filter Bar -->
    <div class="card card-default filter-section">
        <div class="card-body">
            <form action="{{ route('admin.reports.cash_flow') }}" method="GET" class="form-row align-items-end">
                <div class="col-md-3 form-group mb-0">
                    <label for="start_date">Husi Data:</label>
                    <input type="date" name="start_date" id="start_date" class="form-control" value="{{ $startDate }}">
                </div>
                <div class="col-md-3 form-group mb-0">
                    <label for="end_date">To'o Data:</label>
                    <input type="date" name="end_date" id="end_date" class="form-control" value="{{ $endDate }}">
                </div>
                <div class="col-md-3 form-group mb-0">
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
                <div class="col-md-3 form-group mb-0 d-flex">
                    <button type="submit" class="btn btn-emerald mr-2">
                        <i class="fas fa-filter mr-1"></i> Filtra
                    </button>
                    <button type="button" onclick="window.print()" class="btn btn-secondary btn-print">
                        <i class="fas fa-print mr-1"></i> Imprime / PDF
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Widgets -->
    <div class="row">
        <div class="col-md-4">
            <div class="info-box bg-success">
                <span class="info-box-icon"><i class="fas fa-arrow-down"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Totál Osan Tama (Inflow)</span>
                    <span class="info-box-number h4 mb-0">{{ format_currency($totalInflow) }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="info-box bg-danger">
                <span class="info-box-icon"><i class="fas fa-arrow-up"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Totál Osan Sai (Outflow)</span>
                    <span class="info-box-number h4 mb-0">{{ format_currency($totalOutflow) }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="info-box bg-{{ $netCashFlow >= 0 ? 'info' : 'warning' }}">
                <span class="info-box-icon"><i class="fas fa-balance-scale"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Fluksu Kaixa Líkidu (Net Cash Flow)</span>
                    <span class="info-box-number h4 mb-0">{{ format_currency($netCashFlow) }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Inflows Table -->
        <div class="col-md-6">
            <div class="card card-outline card-success">
                <div class="card-header">
                    <h5 class="card-title font-weight-bold text-success mb-0">
                        <i class="fas fa-plus-circle mr-1"></i> Detallu Osan Tama (Cash Inflow)
                    </h5>
                </div>
                <div class="card-body table-responsive p-0" style="max-height: 450px;">
                    <table class="table table-sm table-head-fixed">
                        <thead>
                            <tr>
                                <th>Data</th>
                                <th>Jurnál</th>
                                <th>Deskrisaun</th>
                                <th class="text-right">Montante</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($inflowDetails as $row)
                                <tr>
                                    <td>{{ $row->journal->journal_date->format('d/m/Y') }}</td>
                                    <td><small class="badge badge-light border">{{ $row->journal->journal_number }}</small></td>
                                    <td>{{ $row->journal->description }}</td>
                                    <td class="text-right font-weight-bold text-success">{{ format_currency($row->debit) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-3">La iha transasaun osan tama.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Outflows Table -->
        <div class="col-md-6">
            <div class="card card-outline card-danger">
                <div class="card-header">
                    <h5 class="card-title font-weight-bold text-danger mb-0">
                        <i class="fas fa-minus-circle mr-1"></i> Detallu Osan Sai (Cash Outflow)
                    </h5>
                </div>
                <div class="card-body table-responsive p-0" style="max-height: 450px;">
                    <table class="table table-sm table-head-fixed">
                        <thead>
                            <tr>
                                <th>Data</th>
                                <th>Jurnál</th>
                                <th>Deskrisaun</th>
                                <th class="text-right">Montante</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($outflowDetails as $row)
                                <tr>
                                    <td>{{ $row->journal->journal_date->format('d/m/Y') }}</td>
                                    <td><small class="badge badge-light border">{{ $row->journal->journal_number }}</small></td>
                                    <td>{{ $row->journal->description }}</td>
                                    <td class="text-right font-weight-bold text-danger">{{ format_currency($row->credit) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-3">La iha transasaun osan sai.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
