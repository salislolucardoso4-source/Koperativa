@extends('layouts.admin')

@section('title', 'Relatóriu Kolektibilidade & NPL')
@section('page-title', 'Relatóriu Kolektibilidade & NPL (Non-Performing Loan)')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.reports.index') }}">Relatóriu</a></li>
    <li class="breadcrumb-item active">NPL</li>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Filter -->
    <div class="card card-default">
        <div class="card-body">
            <form action="{{ route('admin.reports.npl') }}" method="GET" class="form-row align-items-end">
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

    <!-- NPL Indicator Card -->
    <div class="row">
        <div class="col-md-4">
            <div class="card card-outline card-{{ $nplRatio > 5.0 ? 'danger' : 'success' }} text-center p-3">
                <h6 class="text-muted font-weight-bold">RÁSIU NPL ATUÁL (NON-PERFORMING LOAN)</h6>
                <h1 class="display-4 font-weight-bold {{ $nplRatio > 5.0 ? 'text-danger' : 'text-success' }} mb-0">
                    {{ number_format($nplRatio, 2) }}%
                </h1>
                <small class="text-muted mt-2">
                    {{ $nplRatio <= 5.0 ? '✅ Kondisaun Finanseira Saudavel (NPL <= 5%)' : '⚠️ Presiza Atensaun (NPL liu 5%)' }}
                </small>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-outline card-info text-center p-3">
                <h6 class="text-muted font-weight-bold">TOTÁL PORTOFÓLIU KRÉDITU ATIVU</h6>
                <h2 class="font-weight-bold text-dark mb-0 mt-3">
                    {{ format_currency($totalPortfolio) }}
                </h2>
                <small class="text-muted mt-2">Bazeia ba sisa dívida kréditu ativu hotu</small>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-outline card-danger text-center p-3">
                <h6 class="text-muted font-weight-bold">TOTÁL DÍVIDA KRÉDITU MACET (NPL)</h6>
                <h2 class="font-weight-bold text-danger mb-0 mt-3">
                    {{ format_currency($nplPrincipal) }}
                </h2>
                <small class="text-muted mt-2">Totál sisa dívida Kol 3, 4, no 5</small>
            </div>
        </div>
    </div>

    <!-- Collectibility Breakdown Table -->
    <div class="card card-outline card-success">
        <div class="card-header">
            <h5 class="card-title font-weight-bold mb-0">
                <i class="fas fa-table mr-1"></i> Klasifikasaun Kolektibilidade Portofóliu (Bazeia ba Padrão Regulador)
            </h5>
        </div>
        <div class="card-body p-0">
            <table class="table table-hover table-striped">
                <thead class="bg-light">
                    <tr>
                        <th>Nivel Kolektibilidade</th>
                        <th>Kritériu Atrasu</th>
                        <th class="text-center">Totál Kréditu</th>
                        <th class="text-right">Montante Sisa Dívida ($ USD)</th>
                        <th class="text-right">Persentajen (%)</th>
                        <th class="text-center">Status NPL</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($grouped as $key => $item)
                        @php
                            $pct = $totalPortfolio > 0 ? round(($item['principal'] / $totalPortfolio) * 100, 2) : 0;
                            $isNpl = in_array($key, ['kurang_lancar', 'diragukan', 'macet']);
                        @endphp
                        <tr>
                            <td class="font-weight-bold">{{ $item['name'] }}</td>
                            <td>
                                @if($key === 'lancar') 0 - 30 Loron
                                @elseif($key === 'dalam_perhatian_khusus') 31 - 90 Loron
                                @elseif($key === 'kurang_lancar') 91 - 120 Loron
                                @elseif($key === 'diragukan') 121 - 180 Loron
                                @else Liu 180 Loron
                                @endif
                            </td>
                            <td class="text-center font-weight-bold">{{ $item['count'] }}</td>
                            <td class="text-right font-weight-bold {{ $isNpl ? 'text-danger' : 'text-dark' }}">{{ format_currency($item['principal']) }}</td>
                            <td class="text-right font-weight-bold">{{ $pct }}%</td>
                            <td class="text-center">
                                @if($isNpl)
                                    <span class="badge badge-danger">NPL (Macet)</span>
                                @else
                                    <span class="badge badge-success">Performing</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="bg-light">
                        <th colspan="2" class="text-right font-weight-bold">TOTÁL PORTOFÓLIU:</th>
                        <th class="text-center font-weight-bold">{{ array_sum(array_column($grouped, 'count')) }}</th>
                        <th class="text-right font-weight-bold text-success h5 mb-0">{{ format_currency($totalPortfolio) }}</th>
                        <th class="text-right font-weight-bold">100.00%</th>
                        <th></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection
