@extends('layouts.admin')

@section('title', 'Rekapitulasaun Poupança (Rekap Simpanan)')
@section('page-title', 'Rekapitulasaun Poupança (Rekap Simpanan)')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.reports.index') }}">Relatóriu</a></li>
    <li class="breadcrumb-item active">Rekap Poupança</li>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Filter -->
    <div class="card card-default">
        <div class="card-body">
            <form action="{{ route('admin.reports.savings_recap') }}" method="GET" class="form-row align-items-end">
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

    <!-- Summary Cards -->
    <div class="row">
        <div class="col-md-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ format_currency($totalAllSavings) }}</h3>
                    <p>Totál Saldu Poupança Membru Hotu</p>
                </div>
                <div class="icon"><i class="fas fa-piggy-bank"></i></div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ $totalAccounts }}</h3>
                    <p>Totál Konta Poupança Rejistadu</p>
                </div>
                <div class="icon"><i class="fas fa-id-card"></i></div>
            </div>
        </div>
    </div>

    <!-- Breakdown Table -->
    <div class="card card-outline card-success">
        <div class="card-header">
            <h5 class="card-title font-weight-bold mb-0">
                <i class="fas fa-list mr-1"></i> Rekapitulasaun Saldu kada Tipu Poupança
            </h5>
        </div>
        <div class="card-body p-0">
            <table class="table table-hover table-striped">
                <thead class="bg-light">
                    <tr>
                        <th>Tipu Poupança</th>
                        <th>Kódigu</th>
                        <th>Mínimu Depózitu</th>
                        <th>Taxa Funan (% / Tinan)</th>
                        <th class="text-center">Totál Konta</th>
                        <th class="text-right">Totál Saldu ($ USD)</th>
                        <th class="text-right">Persentajen (%)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recap as $item)
                        @php
                            $pct = $totalAllSavings > 0 ? round(($item['total_balance'] / $totalAllSavings) * 100, 2) : 0;
                        @endphp
                        <tr>
                            <td class="font-weight-bold text-dark">{{ $item['type']->name }}</td>
                            <td><span class="badge badge-secondary">{{ $item['type']->code->value }}</span></td>
                            <td>{{ format_currency($item['type']->min_deposit) }}</td>
                            <td>{{ number_format((float) $item['type']->interest_rate_annual, 2) }}%</td>
                            <td class="text-center font-weight-bold">{{ $item['accounts_count'] }}</td>
                            <td class="text-right font-weight-bold text-success">{{ format_currency($item['total_balance']) }}</td>
                            <td class="text-right">
                                <span class="badge badge-info">{{ $pct }}%</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="bg-light">
                        <th colspan="4" class="text-right font-weight-bold">TOTÁL KONSOLIDADU:</th>
                        <th class="text-center font-weight-bold">{{ $totalAccounts }} Konta</th>
                        <th class="text-right font-weight-bold text-success h5 mb-0">{{ format_currency($totalAllSavings) }}</th>
                        <th class="text-right font-weight-bold">100.00%</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection
