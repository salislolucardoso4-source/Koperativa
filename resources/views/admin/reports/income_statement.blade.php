@extends('layouts.admin')

@section('title', 'Relatóriu Lukru & Lakon (Income Statement)')
@section('page-title', 'Relatóriu Lukru & Lakon (Income Statement)')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.reports.index') }}">Relatóriu</a></li>
    <li class="breadcrumb-item active">Lukru & Lakon</li>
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
            <form action="{{ route('admin.reports.income_statement') }}" method="GET" class="form-row align-items-end">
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

    <div class="card card-outline card-success">
        <div class="card-body">
            <!-- Print Header -->
            <div class="print-header text-center mb-4 border-bottom pb-3">
                <h3 class="font-weight-bold mb-0">KSP TIMOR-LESTE</h3>
                <h4>RELATÓRIU LUKRU & LAKON (INCOME STATEMENT)</h4>
                <p class="text-muted mb-0">Périodu: {{ date('d/m/Y', strtotime($startDate)) }} to'o {{ date('d/m/Y', strtotime($endDate)) }}</p>
            </div>

            <!-- Revenue Section -->
            <h5 class="font-weight-bold text-success border-bottom pb-2 mb-3">
                <i class="fas fa-arrow-alt-circle-down mr-1"></i> 1. RESEITA OPERASIONÁL (REVENUE)
            </h5>
            <table class="table table-hover table-striped mb-4">
                <thead class="bg-light">
                    <tr>
                        <th style="width: 15%">Kódigu COA</th>
                        <th>Konta Reseita</th>
                        <th class="text-right" style="width: 25%">Montante ($ USD)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($revenues as $rev)
                        <tr>
                            <td><span class="badge badge-light border">{{ $rev['code'] }}</span></td>
                            <td>{{ $rev['name'] }}</td>
                            <td class="text-right font-weight-bold text-success">{{ format_currency($rev['amount']) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-muted">La iha reseita durante périodu ne'e.</td></tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="bg-light">
                        <th colspan="2" class="text-right font-weight-bold">TOTÁL RESEITA:</th>
                        <th class="text-right font-weight-bold text-success h5 mb-0">{{ format_currency($totalRevenue) }}</th>
                    </tr>
                </tfoot>
            </table>

            <!-- Expense Section -->
            <h5 class="font-weight-bold text-danger border-bottom pb-2 mb-3">
                <i class="fas fa-arrow-alt-circle-up mr-1"></i> 2. DESPEZA OPERASIONÁL (EXPENSES)
            </h5>
            <table class="table table-hover table-striped mb-4">
                <thead class="bg-light">
                    <tr>
                        <th style="width: 15%">Kódigu COA</th>
                        <th>Konta Despeza</th>
                        <th class="text-right" style="width: 25%">Montante ($ USD)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($expenses as $exp)
                        <tr>
                            <td><span class="badge badge-light border">{{ $exp['code'] }}</span></td>
                            <td>{{ $exp['name'] }}</td>
                            <td class="text-right font-weight-bold text-danger">{{ format_currency($exp['amount']) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-muted">La iha despeza durante périodu ne'e.</td></tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="bg-light">
                        <th colspan="2" class="text-right font-weight-bold">TOTÁL DESPEZA:</th>
                        <th class="text-right font-weight-bold text-danger h5 mb-0">{{ format_currency($totalExpense) }}</th>
                    </tr>
                </tfoot>
            </table>

            <!-- Net Surplus / SHU Section -->
            <div class="card bg-light border p-3">
                <div class="row align-items-center">
                    <div class="col-sm-8">
                        <h4 class="font-weight-bold mb-1">SOBRA DE RESULTADOS / LUKRU LÍKIDU (SHU):</h4>
                        <p class="text-muted mb-0">Kalkuladu husi: Totál Reseita ({{ format_currency($totalRevenue) }}) - Totál Despeza ({{ format_currency($totalExpense) }})</p>
                    </div>
                    <div class="col-sm-4 text-sm-right">
                        <h2 class="font-weight-bold {{ $netProfit >= 0 ? 'text-success' : 'text-danger' }} mb-0">
                            {{ format_currency($netProfit) }}
                        </h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
