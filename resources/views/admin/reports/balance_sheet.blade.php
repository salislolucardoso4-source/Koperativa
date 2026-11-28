@extends('layouts.admin')

@section('title', 'Balansu Jerál (Neraca / Balance Sheet)')
@section('page-title', 'Balansu Jerál (Neraca / Balance Sheet)')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.reports.index') }}">Relatóriu</a></li>
    <li class="breadcrumb-item active">Balansu Jerál</li>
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
            <form action="{{ route('admin.reports.balance_sheet') }}" method="GET" class="form-row align-items-end">
                <div class="col-md-4 form-group mb-0">
                    <label for="as_of_date">Data Balansu (Per Tanggal):</label>
                    <input type="date" name="as_of_date" id="as_of_date" class="form-control" value="{{ $asOfDate }}">
                </div>
                <div class="col-md-4 form-group mb-0">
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
                    <button type="button" onclick="window.print()" class="btn btn-secondary btn-print">
                        <i class="fas fa-print mr-1"></i> Imprime / PDF
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Printable Report Container -->
    <div class="card card-outline card-success">
        <div class="card-body">
            <!-- Print Header -->
            <div class="print-header text-center mb-4 border-bottom pb-3">
                <h3 class="font-weight-bold mb-0">KSP TIMOR-LESTE</h3>
                <h4>BALANSU JERÁL (BALANCE SHEET)</h4>
                <p class="text-muted mb-0">Posisaun to'o data: {{ date('d F Y', strtotime($asOfDate)) }}</p>
            </div>

            <div class="row">
                <!-- Left Column: Assets (Ativu) -->
                <div class="col-md-6 border-right">
                    <h5 class="font-weight-bold text-success border-bottom pb-2 mb-3">
                        <i class="fas fa-coins mr-1"></i> ATIVU (ASSETS)
                    </h5>
                    <table class="table table-sm table-striped">
                        <tbody>
                            @forelse($grouped['asset'] ?? [] as $acc)
                                <tr>
                                    <td><span class="badge badge-light border">{{ $acc['code'] }}</span></td>
                                    <td>{{ $acc['name'] }}</td>
                                    <td class="text-right font-weight-bold">{{ format_currency($acc['balance']) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted">La iha dadus ativu.</td></tr>
                            @endforelse
                        </tbody>
                        <tfoot class="bg-light">
                            <tr>
                                <th colspan="2" class="text-right font-weight-bold">TOTÁL ATIVU:</th>
                                <th class="text-right font-weight-bold text-success h5 mb-0">
                                    {{ format_currency($totals['asset'] ?? 0) }}
                                </th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- Right Column: Liabilities (Obrigasaun) & Equity (Patrimóniu) -->
                <div class="col-md-6">
                    <h5 class="font-weight-bold text-danger border-bottom pb-2 mb-3">
                        <i class="fas fa-hand-holding-usd mr-1"></i> OBRIGASAUN (LIABILITIES)
                    </h5>
                    <table class="table table-sm table-striped mb-4">
                        <tbody>
                            @forelse($grouped['liability'] ?? [] as $acc)
                                <tr>
                                    <td><span class="badge badge-light border">{{ $acc['code'] }}</span></td>
                                    <td>{{ $acc['name'] }}</td>
                                    <td class="text-right font-weight-bold">{{ format_currency($acc['balance']) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted">La iha dadus obrigasaun.</td></tr>
                            @endforelse
                        </tbody>
                        <tfoot class="bg-light">
                            <tr>
                                <th colspan="2" class="text-right font-weight-bold">Totál Obrigasaun:</th>
                                <th class="text-right font-weight-bold text-danger">
                                    {{ format_currency($totals['liability'] ?? 0) }}
                                </th>
                            </tr>
                        </tfoot>
                    </table>

                    <h5 class="font-weight-bold text-primary border-bottom pb-2 mb-3">
                        <i class="fas fa-landmark mr-1"></i> PATRIMÓNIU LÍKIDU (EQUITY)
                    </h5>
                    <table class="table table-sm table-striped">
                        <tbody>
                            @forelse($grouped['equity'] ?? [] as $acc)
                                <tr>
                                    <td><span class="badge badge-light border">{{ $acc['code'] }}</span></td>
                                    <td>{{ $acc['name'] }}</td>
                                    <td class="text-right font-weight-bold">{{ format_currency($acc['balance']) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted">La iha dadus patrimóniu.</td></tr>
                            @endforelse
                        </tbody>
                        <tfoot class="bg-light">
                            <tr>
                                <th colspan="2" class="text-right font-weight-bold">Totál Patrimóniu:</th>
                                <th class="text-right font-weight-bold text-primary">
                                    {{ format_currency($totals['equity'] ?? 0) }}
                                </th>
                            </tr>
                            <tr class="bg-dark text-white">
                                <th colspan="2" class="text-right font-weight-bold">TOTÁL OBRIGASAUN + PATRIMÓNIU:</th>
                                <th class="text-right font-weight-bold h5 mb-0 text-warning">
                                    {{ format_currency(($totals['liability'] ?? 0) + ($totals['equity'] ?? 0)) }}
                                </th>
                            </tr>
                        </tfoot>
                    </table>

                    @php
                        $assetSum = $totals['asset'] ?? 0;
                        $liabEquitSum = ($totals['liability'] ?? 0) + ($totals['equity'] ?? 0);
                        $isBalanced = abs($assetSum - $liabEquitSum) < 0.05;
                    @endphp
                    <div class="mt-3 text-center">
                        @if($isBalanced)
                            <span class="badge badge-success p-2 font-weight-bold">
                                <i class="fas fa-check-circle mr-1"></i> BALANSU EKILIBRADU (BALANCED: Ativu = Obrigasaun + Patrimóniu)
                            </span>
                        @else
                            <span class="badge badge-danger p-2 font-weight-bold">
                                <i class="fas fa-exclamation-triangle mr-1"></i> BALANSU LA EKILIBRADU (Diferensa: {{ format_currency(abs($assetSum - $liabEquitSum)) }})
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
