@extends('layouts.admin')

@section('title', 'Painel Prinsipál')
@section('page-title')
    Painel Prinsipál (Dashboard)
    @if($currentBranch)
        <small class="badge badge-info ml-2"><i class="fas fa-map-marker-alt"></i> {{ $currentBranch->name }}</small>
    @else
        <small class="badge badge-success ml-2"><i class="fas fa-globe"></i> Konsolidadu (Sukursál Hotu)</small>
    @endif
@endsection

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
<!-- Info boxes -->
<div class="row">
    <!-- Total Active Members -->
    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box shadow-sm elevation-1">
            <span class="info-box-icon bg-success elevation-1"><i class="fas fa-users"></i></span>
            <div class="info-box-content">
                <span class="info-box-text text-muted">Total Membru Ativu</span>
                <span class="info-box-number h4 mb-0 font-weight-bold">{{ number_format($totalActiveMembers) }}</span>
                <small class="text-success"><i class="fas fa-check"></i> Membru rejistadu</small>
            </div>
        </div>
    </div>

    <!-- Total Savings Balance -->
    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box shadow-sm elevation-1">
            <span class="info-box-icon bg-info elevation-1"><i class="fas fa-piggy-bank"></i></span>
            <div class="info-box-content">
                <span class="info-box-text text-muted">Total Saldu Poupança</span>
                <span class="info-box-number h4 mb-0 font-weight-bold">${{ number_format((float)$totalSavingsBalance, 2) }}</span>
                <small class="text-info"><i class="fas fa-wallet"></i> Pokok, Wajib, Sukarela</small>
            </div>
        </div>
    </div>

    <!-- Total Active Loan Portfolio -->
    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box shadow-sm elevation-1">
            <span class="info-box-icon bg-primary elevation-1"><i class="fas fa-hand-holding-usd"></i></span>
            <div class="info-box-content">
                <span class="info-box-text text-muted">Kartiera Kréditu Ativu</span>
                <span class="info-box-number h4 mb-0 font-weight-bold">${{ number_format((float)$totalLoanPortfolio, 2) }}</span>
                <small class="text-primary"><i class="fas fa-file-contract"></i> Saldu prinsipál restante</small>
            </div>
        </div>
    </div>

    <!-- NPL Ratio -->
    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box shadow-sm elevation-1">
            <span class="info-box-icon {{ $nplRatio > 5.0 ? 'bg-danger' : ($nplRatio > 2.0 ? 'bg-warning text-dark' : 'bg-secondary') }} elevation-1">
                <i class="fas fa-chart-pie"></i>
            </span>
            <div class="info-box-content">
                <span class="info-box-text text-muted">Persentajen NPL</span>
                <span class="info-box-number h4 mb-0 font-weight-bold">{{ number_format($nplRatio, 2) }}%</span>
                <small class="{{ $nplRatio <= 5.0 ? 'text-success' : 'text-danger' }}">
                    <i class="fas fa-info-circle"></i> {{ $nplRatio <= 5.0 ? 'Saudável (< 5.0%)' : 'Atensaun (> 5.0%)' }}
                </small>
            </div>
        </div>
    </div>
</div>
<!-- /.row -->

<!-- Main Chart Row -->
<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-success shadow-sm">
            <div class="card-header border-0">
                <div class="d-flex justify-content-between align-items-center">
                    <h3 class="card-title font-weight-bold">
                        <i class="fas fa-chart-line mr-1 text-success"></i> Komparasaun Depózitu Poupança vs Dezemborsamentu Kréditu (12 Fulan Ikus)
                    </h3>
                    <div class="card-tools">
                        <span class="badge badge-success px-2 py-1"><i class="fas fa-square mr-1"></i> Depózitu ($)</span>
                        <span class="badge badge-primary px-2 py-1"><i class="fas fa-square mr-1"></i> Dezemborsu Kréditu ($)</span>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="position-relative mb-4">
                    <canvas id="financial-comparison-chart" height="90"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity Tables -->
<div class="row">
    <!-- Recent Savings Transactions -->
    <div class="col-md-6">
        <div class="card card-outline card-info shadow-sm">
            <div class="card-header border-transparent">
                <h3 class="card-title font-weight-bold">
                    <i class="fas fa-history mr-1 text-info"></i> Tranzasaun Poupança Foin Lalais
                </h3>
                <div class="card-tools">
                    <a href="{{ route('admin.savings.index') }}" class="btn btn-tool btn-sm">
                        <i class="fas fa-external-link-alt"></i> Haree Hotu
                    </a>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover m-0">
                        <thead>
                            <tr>
                                <th>Kódigu Trx</th>
                                <th>Membru</th>
                                <th>Tipu</th>
                                <th class="text-right">Montante</th>
                                <th>Data</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentTransactions as $tx)
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.savings.receipt', $tx->id) }}" class="font-weight-bold text-info">
                                            {{ $tx->transaction_code }}
                                        </a>
                                    </td>
                                    <td>{{ $tx->memberSaving->member->full_name ?? '-' }}</td>
                                    <td>
                                        @if($tx->type === 'deposit')
                                            <span class="badge badge-success"><i class="fas fa-arrow-down mr-1"></i> Depózitu</span>
                                        @elseif($tx->type === 'withdrawal')
                                            <span class="badge badge-danger"><i class="fas fa-arrow-up mr-1"></i> Levantamentu</span>
                                        @else
                                            <span class="badge badge-secondary">{{ ucfirst($tx->type) }}</span>
                                        @endif
                                    </td>
                                    <td class="text-right font-weight-bold">${{ number_format((float)$tx->amount, 2) }}</td>
                                    <td><small class="text-muted">{{ $tx->transaction_date->format('d/m/Y H:i') }}</small></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-3">Seidauk iha tranzasaun foun.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Loans -->
    <div class="col-md-6">
        <div class="card card-outline card-primary shadow-sm">
            <div class="card-header border-transparent">
                <h3 class="card-title font-weight-bold">
                    <i class="fas fa-file-invoice-dollar mr-1 text-primary"></i> Proposta & Kréditu Foin Lalais
                </h3>
                <div class="card-tools">
                    <a href="{{ route('admin.loans.index') }}" class="btn btn-tool btn-sm">
                        <i class="fas fa-external-link-alt"></i> Haree Hotu
                    </a>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover m-0">
                        <thead>
                            <tr>
                                <th>Núm. Kréditu</th>
                                <th>Membru</th>
                                <th>Produtu</th>
                                <th class="text-right">Prinsipál</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentLoans as $ln)
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.loans.show', $ln->id) }}" class="font-weight-bold text-primary">
                                            {{ $ln->loan_number }}
                                        </a>
                                    </td>
                                    <td>{{ $ln->member->full_name ?? '-' }}</td>
                                    <td><small class="badge badge-light">{{ $ln->loanProduct->name ?? '-' }}</small></td>
                                    <td class="text-right font-weight-bold">${{ number_format((float)$ln->principal_amount, 2) }}</td>
                                    <td>
                                        <span class="{{ $ln->status->badgeClass() }}">
                                            {{ $ln->status->label() }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-3">Seidauk iha proposta kréditu foun.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {
    const ctx = document.getElementById('financial-comparison-chart').getContext('2d');
    const chartLabels = {!! json_encode($chartLabels) !!};
    const depositsData = {!! json_encode($depositsData) !!};
    const disbursementsData = {!! json_encode($disbursementsData) !!};

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: chartLabels,
            datasets: [
                {
                    label: 'Depózitu ($)',
                    backgroundColor: '#10B981',
                    borderColor: '#047857',
                    borderWidth: 1,
                    data: depositsData,
                    borderRadius: 4
                },
                {
                    label: 'Dezemborsu Kréditu ($)',
                    backgroundColor: '#3B82F6',
                    borderColor: '#1D4ED8',
                    borderWidth: 1,
                    data: disbursementsData,
                    borderRadius: 4
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let label = context.dataset.label || '';
                            if (label) {
                                label += ': $';
                            }
                            if (context.parsed.y !== null) {
                                label += Number(context.parsed.y).toLocaleString('en-US', {minimumFractionDigits: 2});
                            }
                            return label;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return '$' + Number(value).toLocaleString();
                        }
                    }
                }
            }
        }
    });
});
</script>
@endpush
