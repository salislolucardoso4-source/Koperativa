@extends('layouts.member')

@section('title', 'Painel Membru - ' . $member->full_name)

@section('content')
<!-- Welcome Banner -->
<div class="card border-0 shadow-sm rounded-4 mb-4 text-white" style="background: linear-gradient(135deg, #064e3b 0%, #047857 100%);">
    <div class="card-body p-4 p-md-5">
        <div class="row align-items-center">
            <div class="col-md-8">
                <span class="badge bg-warning text-dark px-3 py-1 rounded-pill mb-2 fw-bold">
                    <i class="fa-solid fa-id-card me-1"></i> CIF: {{ $member->cif_number }}
                </span>
                <h2 class="fw-bold mb-1">Bem-vindu, {{ $member->full_name }}!</h2>
                <p class="text-white-50 mb-0">
                    <i class="fa-solid fa-building me-1"></i> Sukursál: <b>{{ $member->branch->name ?? 'Timor-Leste' }}</b> |
                    Estatutu: <span class="badge bg-light text-success fw-bold">{{ $member->status->label() }}</span>
                </p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <a href="{{ route('member.apply_loan') }}" class="btn btn-warning btn-lg rounded-pill fw-bold text-dark px-4 shadow">
                    <i class="fa-solid fa-plus-circle me-1"></i> Husu Kréditu Foun
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Financial Summary Cards -->
<div class="row g-3 mb-4">
    <!-- Total Savings Balance -->
    <div class="col-md-6">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100 border-start border-success border-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted small fw-bold text-uppercase">Total Saldu Poupança</span>
                    <h2 class="fw-bold text-success mb-0 mt-1">${{ number_format((float)$totalSavings, 2) }}</h2>
                    <small class="text-muted">Total husi ita-boot nia konta poupança hotu</small>
                </div>
                <div class="bg-success-subtle p-3 rounded-circle text-success">
                    <i class="fa-solid fa-piggy-bank fa-2x"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Active Loan Remaining -->
    <div class="col-md-6">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100 border-start border-danger border-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted small fw-bold text-uppercase">Saldu Kréditu Restante</span>
                    <h2 class="fw-bold text-danger mb-0 mt-1">${{ number_format((float)$totalLoanRemaining, 2) }}</h2>
                    <small class="text-muted">Prinsipál kréditu ne'ebé tenke selu</small>
                </div>
                <div class="bg-danger-subtle p-3 rounded-circle text-danger">
                    <i class="fa-solid fa-hand-holding-dollar fa-2x"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Member's Savings Accounts Grid -->
<h4 class="fw-bold mb-3 text-dark">
    <i class="fa-solid fa-wallet text-emerald me-2"></i> Konta Poupança Ita-Boot Nian
</h4>
<div class="row g-3 mb-4">
    @forelse($savings as $sv)
        <div class="col-md-6 col-lg-3">
            <div class="card card-saving shadow-sm bg-white p-3 h-100">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="badge bg-emerald">{{ $sv->savingType->code->value }}</span>
                    <span class="badge bg-light text-secondary border">{{ ucfirst($sv->status) }}</span>
                </div>
                <h6 class="fw-bold mb-1 text-dark">{{ $sv->savingType->name }}</h6>
                <code class="text-muted small d-block mb-3">{{ $sv->account_number }}</code>

                <div class="mt-auto">
                    <span class="text-muted small">Saldu Atuál:</span>
                    <h4 class="fw-bold text-emerald mb-3">${{ number_format((float)$sv->balance, 2) }}</h4>
                    <a href="{{ route('member.statement', $sv->id) }}" class="btn btn-sm btn-outline-success w-100 rounded-pill">
                        <i class="fa-solid fa-file-invoice me-1"></i> Haree Mutasaun
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-light border text-center py-4 text-muted">
                Ita-boot seidauk iha konta poupança ativa.
            </div>
        </div>
    @endforelse
</div>

<!-- Active Loans & Recent Transactions -->
<div class="row g-4">
    <!-- Active Loans -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-0 pt-3 pb-0 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold text-dark mb-0">
                    <i class="fa-solid fa-file-contract text-primary me-2"></i> Kréditu Ativu
                </h5>
                <a href="{{ route('member.loans') }}" class="btn btn-sm btn-link text-decoration-none">Haree Hotu</a>
            </div>
            <div class="card-body">
                @forelse($activeLoans as $loan)
                    <div class="border rounded-3 p-3 mb-3 bg-light">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <span class="fw-bold text-primary">{{ $loan->loan_number }}</span>
                                <div class="small text-muted">{{ $loan->loanProduct->name }}</div>
                            </div>
                            <span class="{{ $loan->status->badgeClass() }}">{{ $loan->status->label() }}</span>
                        </div>

                        <div class="row g-2 small text-muted my-2">
                            <div class="col-6">Prinsipál: <b class="text-dark">${{ number_format((float)$loan->principal_amount, 2) }}</b></div>
                            <div class="col-6 text-end">Restante: <b class="text-danger">${{ number_format((float)$loan->remaining_principal, 2) }}</b></div>
                            <div class="col-6">Prazu: <b class="text-dark">{{ $loan->tenor_months }} Fulan</b></div>
                            <div class="col-6 text-end">Funan: <b class="text-dark">{{ $loan->interest_rate }}%/fulan</b></div>
                        </div>

                        <div class="text-end mt-2">
                            <a href="{{ route('member.loan_schedule', $loan->id) }}" class="btn btn-sm btn-primary rounded-pill px-3">
                                <i class="fa-solid fa-calendar-days me-1"></i> Jadwál Prestasaun
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4 text-muted">
                        <i class="fa-solid fa-check-circle fa-2x text-success mb-2 d-block"></i>
                        Ita-boot la iha dívida kréditu ativa iha momentu ne'e.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Recent Transactions -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-0 pt-3 pb-0">
                <h5 class="fw-bold text-dark mb-0">
                    <i class="fa-solid fa-clock-rotate-left text-success me-2"></i> Tranzasaun Foin Lalais
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Data</th>
                                <th>Tipu</th>
                                <th class="text-end">Montante</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentTransactions as $tx)
                                <tr>
                                    <td>
                                        <div class="small fw-bold">{{ $tx->transaction_date->format('d/m/Y') }}</div>
                                        <div class="text-muted" style="font-size: 11px;">{{ $tx->memberSaving->savingType->name ?? '' }}</div>
                                    </td>
                                    <td>
                                        @if($tx->type === 'deposit')
                                            <span class="badge bg-success-subtle text-success">Depózitu</span>
                                        @elseif($tx->type === 'withdrawal')
                                            <span class="badge bg-danger-subtle text-danger">Levantamentu</span>
                                        @else
                                            <span class="badge bg-secondary-subtle text-secondary">{{ ucfirst($tx->type) }}</span>
                                        @endif
                                    </td>
                                    <td class="text-end font-weight-bold {{ $tx->type === 'deposit' ? 'text-success' : 'text-danger' }}">
                                        {{ $tx->type === 'deposit' ? '+' : '-' }}${{ number_format((float)$tx->amount, 2) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-3 text-muted">Seidauk iha tranzasaun foun.</td>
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
