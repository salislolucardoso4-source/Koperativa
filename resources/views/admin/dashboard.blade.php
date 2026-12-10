@extends('layouts.admin')

@section('title', 'Painel Prinsipál')
@section('page-title')
    <span class="font-weight-bold text-dark">Painel Prinsipál</span>
    @if($currentBranch)
        <small class="badge badge-pill px-3 py-1 ml-2" style="background: rgba(14, 165, 233, 0.14); color: #0369a1; font-size: 0.78rem;">
            <i class="fas fa-map-marker-alt mr-1"></i> {{ $currentBranch->name }}
        </small>
    @else
        <small class="badge badge-pill px-3 py-1 ml-2" style="background: rgba(16, 185, 129, 0.15); color: #047857; font-size: 0.78rem;">
            <i class="fas fa-globe mr-1"></i> Konsolidadu (Sukursál Hotu)
        </small>
    @endif
@endsection

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@push('styles')
<style>
    .dash-hero {
        position: relative;
        overflow: hidden;
        border-radius: 18px;
        background: linear-gradient(135deg, #064e3b 0%, #047857 52%, #0d9488 100%);
        color: #ffffff;
        padding: 1.65rem 1.85rem;
        box-shadow: 0 14px 32px -12px rgba(4, 120, 87, 0.45);
        margin-bottom: 1.5rem;
    }
    .dash-hero::before {
        content: "";
        position: absolute;
        top: -60px;
        right: -40px;
        width: 240px;
        height: 240px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(253, 224, 71, 0.22) 0%, rgba(253, 224, 71, 0) 70%);
        pointer-events: none;
    }
    .dash-hero::after {
        content: "";
        position: absolute;
        bottom: -80px;
        right: 160px;
        width: 220px;
        height: 220px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(167, 243, 208, 0.18) 0%, rgba(167, 243, 208, 0) 70%);
        pointer-events: none;
    }
    .dash-hero-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(6px);
        padding: 0.3rem 0.85rem;
        border-radius: 999px;
        font-size: 0.78rem;
        font-weight: 600;
        color: #ecfdf5;
    }
    .dash-quick-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.52rem 1rem;
        border-radius: 11px;
        font-size: 0.84rem;
        font-weight: 600;
        transition: all 0.2s ease;
        text-decoration: none !important;
    }
    .dash-quick-btn-light {
        background: #ffffff;
        color: #065f46 !important;
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.12);
    }
    .dash-quick-btn-light:hover {
        transform: translateY(-2px);
        background: #ecfdf5;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.18);
    }
    .dash-quick-btn-glass {
        background: rgba(255, 255, 255, 0.15);
        color: #ffffff !important;
        border: 1px solid rgba(255, 255, 255, 0.28);
        backdrop-filter: blur(6px);
    }
    .dash-quick-btn-glass:hover {
        transform: translateY(-2px);
        background: rgba(255, 255, 255, 0.25);
    }

    /* KPI Stat Cards */
    .kpi-card {
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(15, 23, 42, 0.06);
        border-radius: 16px;
        background: #ffffff;
        padding: 1.3rem 1.35rem;
        box-shadow: 0 4px 20px -4px rgba(15, 23, 42, 0.07);
        transition: transform 0.22s ease, box-shadow 0.22s ease;
        height: 100%;
    }
    .kpi-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 14px 28px -8px rgba(15, 23, 42, 0.13);
    }
    .kpi-card-accent {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
    }
    .kpi-icon-box {
        width: 50px;
        height: 50px;
        border-radius: 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
        color: #ffffff;
        flex-shrink: 0;
    }
    .kpi-label {
        font-size: 0.78rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #64748b;
        margin-bottom: 0.3rem;
    }
    .kpi-value {
        font-size: 1.65rem;
        font-weight: 800;
        color: #0f172a;
        letter-spacing: -0.02em;
        font-variant-numeric: tabular-nums;
        line-height: 1.2;
    }
    .kpi-watermark {
        position: absolute;
        right: -10px;
        bottom: -14px;
        font-size: 4.5rem;
        opacity: 0.045;
        pointer-events: none;
    }
    .kpi-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        padding: 0.2rem 0.6rem;
        border-radius: 999px;
        font-size: 0.73rem;
        font-weight: 600;
    }
    .pill-emerald { background: #ecfdf5; color: #047857; }
    .pill-cyan    { background: #ecfeff; color: #0e7490; }
    .pill-blue    { background: #eff6ff; color: #1d4ed8; }
    .pill-amber   { background: #fffbeb; color: #b45309; }
    .pill-rose    { background: #fff1f2; color: #be123c; }

    /* Modern Cards */
    .modern-card {
        border: 1px solid rgba(15, 23, 42, 0.06);
        border-radius: 16px;
        background: #ffffff;
        box-shadow: 0 4px 20px -4px rgba(15, 23, 42, 0.07);
        overflow: hidden;
    }
    .modern-card .card-header {
        background: #ffffff;
        border-bottom: 1px solid #f1f5f9;
        padding: 1.1rem 1.35rem;
    }
    .modern-card .card-title {
        float: none;
        display: block;
        font-size: 1rem;
        font-weight: 700;
        color: #0f172a;
        margin: 0 0 0.15rem 0;
    }
    .summary-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.4rem 0.85rem;
        border-radius: 10px;
        font-size: 0.8rem;
        font-weight: 600;
        font-variant-numeric: tabular-nums;
    }
    .ldr-center-wrap {
        position: relative;
        height: 230px;
    }
    .ldr-center-text {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        text-align: center;
        pointer-events: none;
    }

    /* Tables */
    .modern-table thead th {
        background: #f8fafc;
        border-top: 0;
        border-bottom: 1px solid #e2e8f0;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #64748b;
        padding: 0.75rem 1rem;
    }
    .modern-table tbody td {
        vertical-align: middle;
        padding: 0.8rem 1rem;
        border-top: 1px solid #f1f5f9;
        font-size: 0.87rem;
        color: #1e293b;
    }
    .modern-table tbody tr:hover {
        background-color: #f8fafc;
    }
    .member-avatar {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.72rem;
        font-weight: 700;
        flex-shrink: 0;
    }
    .tabular-nums {
        font-variant-numeric: tabular-nums;
    }
    .npl-bar-track {
        height: 6px;
        border-radius: 999px;
        background: #e2e8f0;
        overflow: hidden;
        margin-top: 0.55rem;
    }
    .npl-bar-fill {
        height: 100%;
        border-radius: 999px;
        transition: width 0.6s ease;
    }
</style>
@endpush

@section('content')
@php
    $totalDeposits12m = collect($depositsData)->sum();
    $totalDisbursements12m = collect($disbursementsData)->sum();
    $savingsFloat = (float) $totalSavingsBalance;
    $loanFloat = (float) $totalLoanPortfolio;
    $ldrRatio = $savingsFloat > 0 ? round(($loanFloat / $savingsFloat) * 100, 1) : 0;
    $nplWidth = min(max((float) $nplRatio * 10, 4), 100);
    $nplState = $nplRatio > 5.0 ? 'danger' : ($nplRatio > 2.0 ? 'warning' : 'success');
@endphp

<!-- Hero Welcome Banner -->
<div class="dash-hero">
    <div class="row align-items-center" style="position: relative; z-index: 2;">
        <div class="col-lg-7 mb-3 mb-lg-0">
            <div class="d-flex flex-wrap align-items-center mb-2" style="gap: 0.5rem;">
                <span class="dash-hero-pill">
                    <i class="fas fa-calendar-alt text-warning"></i>
                    {{ now()->format('d M Y') }}
                </span>
                <span class="dash-hero-pill">
                    <i class="fas fa-building text-warning"></i>
                    {{ $currentBranch ? $currentBranch->name : 'Konsolidadu · Sukursál Hotu' }}
                </span>
            </div>
            <h2 class="font-weight-bold mb-1" style="font-size: 1.55rem; letter-spacing: -0.02em;">
                Bem-vindu, {{ Auth::user()->name ?? 'Administrador' }}!
            </h2>
            <p class="mb-0" style="color: rgba(236, 253, 245, 0.88); font-size: 0.92rem;">
                Rezumu operasionál poupança, kréditu, no saúde finanseira KSP Timor-Leste iha tempu reál.
            </p>
        </div>
        <div class="col-lg-5 text-lg-right">
            <div class="d-flex flex-wrap justify-content-lg-end" style="gap: 0.6rem;">
                <a href="{{ route('admin.members.create') }}" class="dash-quick-btn dash-quick-btn-light">
                    <i class="fas fa-user-plus"></i> Membru Foun
                </a>
                <a href="{{ route('admin.savings.deposit') }}" class="dash-quick-btn dash-quick-btn-glass">
                    <i class="fas fa-piggy-bank"></i> Depózitu
                </a>
                <a href="{{ route('admin.loans.create') }}" class="dash-quick-btn dash-quick-btn-glass">
                    <i class="fas fa-hand-holding-usd"></i> Kréditu Foun
                </a>
            </div>
        </div>
    </div>
</div>

<!-- KPI Stat Cards -->
<div class="row mb-4">
    <!-- Total Active Members -->
    <div class="col-12 col-sm-6 col-xl-3 mb-3 mb-xl-0">
        <div class="kpi-card">
            <div class="kpi-card-accent" style="background: linear-gradient(90deg, #10b981, #059669);"></div>
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="kpi-label">Total Membru Ativu</div>
                    <div class="kpi-value">{{ number_format($totalActiveMembers) }}</div>
                </div>
                <div class="kpi-icon-box" style="background: linear-gradient(135deg, #10b981, #047857); box-shadow: 0 8px 18px -4px rgba(16, 185, 129, 0.5);">
                    <i class="fas fa-users"></i>
                </div>
            </div>
            <div class="mt-3">
                <span class="kpi-pill pill-emerald">
                    <i class="fas fa-check-circle"></i> Membru rejistadu & ativu
                </span>
            </div>
            <i class="fas fa-users kpi-watermark text-success"></i>
        </div>
    </div>

    <!-- Total Savings Balance -->
    <div class="col-12 col-sm-6 col-xl-3 mb-3 mb-xl-0">
        <div class="kpi-card">
            <div class="kpi-card-accent" style="background: linear-gradient(90deg, #06b6d4, #0284c7);"></div>
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="kpi-label">Total Saldu Poupança</div>
                    <div class="kpi-value">${{ number_format($savingsFloat, 2) }}</div>
                </div>
                <div class="kpi-icon-box" style="background: linear-gradient(135deg, #06b6d4, #0284c7); box-shadow: 0 8px 18px -4px rgba(6, 182, 212, 0.5);">
                    <i class="fas fa-piggy-bank"></i>
                </div>
            </div>
            <div class="mt-3">
                <span class="kpi-pill pill-cyan">
                    <i class="fas fa-wallet"></i> Pokok, Wajib & Sukarela
                </span>
            </div>
            <i class="fas fa-piggy-bank kpi-watermark text-info"></i>
        </div>
    </div>

    <!-- Total Active Loan Portfolio -->
    <div class="col-12 col-sm-6 col-xl-3 mb-3 mb-sm-0">
        <div class="kpi-card">
            <div class="kpi-card-accent" style="background: linear-gradient(90deg, #3b82f6, #4f46e5);"></div>
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="kpi-label">Kartiera Kréditu Ativu</div>
                    <div class="kpi-value">${{ number_format($loanFloat, 2) }}</div>
                </div>
                <div class="kpi-icon-box" style="background: linear-gradient(135deg, #3b82f6, #4f46e5); box-shadow: 0 8px 18px -4px rgba(59, 130, 246, 0.5);">
                    <i class="fas fa-hand-holding-usd"></i>
                </div>
            </div>
            <div class="mt-3">
                <span class="kpi-pill pill-blue">
                    <i class="fas fa-file-contract"></i> Saldu prinsipál restante
                </span>
            </div>
            <i class="fas fa-hand-holding-usd kpi-watermark text-primary"></i>
        </div>
    </div>

    <!-- NPL Ratio -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="kpi-card">
            <div class="kpi-card-accent" style="background: {{ $nplState === 'danger' ? 'linear-gradient(90deg, #f43f5e, #e11d48)' : ($nplState === 'warning' ? 'linear-gradient(90deg, #f59e0b, #d97706)' : 'linear-gradient(90deg, #10b981, #14b8a6)') }};"></div>
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="kpi-label">Persentajen NPL</div>
                    <div class="kpi-value">{{ number_format($nplRatio, 2) }}%</div>
                </div>
                <div class="kpi-icon-box" style="background: {{ $nplState === 'danger' ? 'linear-gradient(135deg, #f43f5e, #be123c)' : ($nplState === 'warning' ? 'linear-gradient(135deg, #f59e0b, #d97706)' : 'linear-gradient(135deg, #14b8a6, #0f766e)') }}; box-shadow: 0 8px 18px -4px rgba(15, 118, 110, 0.45);">
                    <i class="fas fa-shield-alt"></i>
                </div>
            </div>
            <div class="npl-bar-track">
                <div class="npl-bar-fill" style="width: {{ $nplWidth }}%; background: {{ $nplState === 'danger' ? '#e11d48' : ($nplState === 'warning' ? '#f59e0b' : '#10b981') }};"></div>
            </div>
            <div class="mt-2">
                <span class="kpi-pill {{ $nplRatio <= 5.0 ? 'pill-emerald' : 'pill-rose' }}">
                    <i class="fas {{ $nplRatio <= 5.0 ? 'fa-check-double' : 'fa-exclamation-triangle' }}"></i>
                    {{ $nplRatio <= 5.0 ? 'Saudável (< 5.0%)' : 'Atensaun (> 5.0%)' }}
                </span>
            </div>
            <i class="fas fa-chart-pie kpi-watermark"></i>
        </div>
    </div>
</div>

<!-- Analytics Row: 12-Month Bar Chart + Portfolio Mix Doughnut -->
<div class="row mb-4">
    <div class="col-lg-8 mb-4 mb-lg-0">
        <div class="card modern-card h-100">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center" style="gap: 0.75rem;">
                <div>
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-2 text-success"></i> Komparasaun Depózitu vs Dezemborsu Kréditu
                    </h3>
                    <small class="text-muted">Evolusaun finanseira iha fulan 12 ikus (USD)</small>
                </div>
                <div class="d-flex flex-wrap" style="gap: 0.5rem;">
                    <span class="summary-chip pill-emerald">
                        <span style="width: 9px; height: 9px; border-radius: 3px; background: #10b981; display: inline-block;"></span>
                        Depózitu: ${{ number_format((float)$totalDeposits12m, 2) }}
                    </span>
                    <span class="summary-chip pill-blue">
                        <span style="width: 9px; height: 9px; border-radius: 3px; background: #3b82f6; display: inline-block;"></span>
                        Kréditu: ${{ number_format((float)$totalDisbursements12m, 2) }}
                    </span>
                </div>
            </div>
            <div class="card-body">
                <div class="position-relative" style="height: 295px;">
                    <canvas id="financial-comparison-chart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card modern-card h-100">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-balance-scale mr-2 text-primary"></i> Balansu Likidez (LDR)
                </h3>
                <small class="text-muted">Kompozisaun Poupança vs Kartiera Kréditu</small>
            </div>
            <div class="card-body d-flex flex-column justify-content-between">
                <div class="ldr-center-wrap">
                    <canvas id="portfolio-mix-chart"></canvas>
                    <div class="ldr-center-text">
                        <div class="text-muted font-weight-bold" style="font-size: 0.72rem; letter-spacing: 0.06em; text-transform: uppercase;">Ráziu LDR</div>
                        <div class="font-weight-bold text-dark tabular-nums" style="font-size: 1.55rem; line-height: 1.15;">{{ number_format($ldrRatio, 1) }}%</div>
                        <span class="kpi-pill {{ $ldrRatio <= 90 ? 'pill-emerald' : 'pill-amber' }} mt-1">
                            {{ $ldrRatio <= 90 ? 'Likidez Di\'ak' : 'Kréditu Aas' }}
                        </span>
                    </div>
                </div>
                <div class="mt-3 pt-3 border-top">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted" style="font-size: 0.84rem;">
                            <i class="fas fa-circle mr-2" style="color: #10b981; font-size: 0.65rem;"></i>Saldu Poupança
                        </span>
                        <span class="font-weight-bold text-dark tabular-nums">${{ number_format($savingsFloat, 2) }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted" style="font-size: 0.84rem;">
                            <i class="fas fa-circle mr-2" style="color: #3b82f6; font-size: 0.65rem;"></i>Kartiera Kréditu
                        </span>
                        <span class="font-weight-bold text-dark tabular-nums">${{ number_format($loanFloat, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity Tables -->
<div class="row">
    <!-- Recent Savings Transactions -->
    <div class="col-lg-6 mb-4">
        <div class="card modern-card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="card-title">
                        <i class="fas fa-exchange-alt mr-2 text-info"></i> Tranzasaun Poupança Foin Lalais
                    </h3>
                    <small class="text-muted">Atividade depózitu no levantamentu ikus</small>
                </div>
                <a href="{{ route('admin.savings.index') }}" class="btn btn-sm btn-outline-info rounded-pill px-3 font-weight-bold">
                    Haree Hotu <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table modern-table m-0">
                        <thead>
                            <tr>
                                <th>Kódigu</th>
                                <th>Membru</th>
                                <th>Tipu</th>
                                <th class="text-right">Montante</th>
                                <th>Data</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentTransactions as $tx)
                                @php
                                    $txMemberName = $tx->memberSaving->member->full_name ?? '-';
                                    $txInitial = strtoupper(substr($txMemberName, 0, 1));
                                @endphp
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.savings.receipt', $tx->id) }}" class="font-weight-bold text-info">
                                            {{ $tx->transaction_code }}
                                        </a>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center" style="gap: 0.55rem;">
                                            <span class="member-avatar pill-cyan">{{ $txInitial }}</span>
                                            <span class="font-weight-medium">{{ $txMemberName }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        @if($tx->type === 'deposit')
                                            <span class="kpi-pill pill-emerald"><i class="fas fa-arrow-down"></i> Depózitu</span>
                                        @elseif($tx->type === 'withdrawal')
                                            <span class="kpi-pill pill-rose"><i class="fas fa-arrow-up"></i> Levantamentu</span>
                                        @else
                                            <span class="badge badge-secondary">{{ ucfirst($tx->type) }}</span>
                                        @endif
                                    </td>
                                    <td class="text-right font-weight-bold tabular-nums">${{ number_format((float)$tx->amount, 2) }}</td>
                                    <td><small class="text-muted">{{ $tx->transaction_date->format('d/m/Y H:i') }}</small></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        <i class="fas fa-inbox fa-2x mb-2 d-block opacity-50"></i>
                                        Seidauk iha tranzasaun foun.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Loans -->
    <div class="col-lg-6 mb-4">
        <div class="card modern-card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="card-title">
                        <i class="fas fa-file-invoice-dollar mr-2 text-primary"></i> Proposta & Kréditu Foin Lalais
                    </h3>
                    <small class="text-muted">Pedidu no dezemborsamentu kréditu ikus</small>
                </div>
                <a href="{{ route('admin.loans.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 font-weight-bold">
                    Haree Hotu <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table modern-table m-0">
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
                                @php
                                    $lnMemberName = $ln->member->full_name ?? '-';
                                    $lnInitial = strtoupper(substr($lnMemberName, 0, 1));
                                @endphp
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.loans.show', $ln->id) }}" class="font-weight-bold text-primary">
                                            {{ $ln->loan_number }}
                                        </a>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center" style="gap: 0.55rem;">
                                            <span class="member-avatar pill-blue">{{ $lnInitial }}</span>
                                            <span class="font-weight-medium">{{ $lnMemberName }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge badge-light border px-2 py-1" style="font-weight: 600; color: #334155;">
                                            {{ $ln->loanProduct->name ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="text-right font-weight-bold tabular-nums">${{ number_format((float)$ln->principal_amount, 2) }}</td>
                                    <td>
                                        <span class="{{ $ln->status->badgeClass() }} px-2 py-1" style="border-radius: 999px;">
                                            {{ $ln->status->label() }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        <i class="fas fa-folder-open fa-2x mb-2 d-block opacity-50"></i>
                                        Seidauk iha proposta kréditu foun.
                                    </td>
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
    // 1. 12-Month Financial Comparison Chart with Gradient Bars
    const barCanvas = document.getElementById('financial-comparison-chart');
    if (barCanvas) {
        const ctx = barCanvas.getContext('2d');
        const chartLabels = {!! json_encode($chartLabels) !!};
        const depositsData = {!! json_encode($depositsData) !!};
        const disbursementsData = {!! json_encode($disbursementsData) !!};

        const depositGrad = ctx.createLinearGradient(0, 0, 0, 290);
        depositGrad.addColorStop(0, '#10b981');
        depositGrad.addColorStop(1, '#047857');

        const loanGrad = ctx.createLinearGradient(0, 0, 0, 290);
        loanGrad.addColorStop(0, '#60a5fa');
        loanGrad.addColorStop(1, '#2563eb');

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: chartLabels,
                datasets: [
                    {
                        label: 'Depózitu ($)',
                        backgroundColor: depositGrad,
                        hoverBackgroundColor: '#059669',
                        data: depositsData,
                        borderRadius: 7,
                        maxBarThickness: 28
                    },
                    {
                        label: 'Dezemborsu Kréditu ($)',
                        backgroundColor: loanGrad,
                        hoverBackgroundColor: '#1d4ed8',
                        data: disbursementsData,
                        borderRadius: 7,
                        maxBarThickness: 28
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#0f172a',
                        titleColor: '#f8fafc',
                        bodyColor: '#e2e8f0',
                        padding: 12,
                        cornerRadius: 10,
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) label += ': $';
                                if (context.parsed.y !== null) {
                                    label += Number(context.parsed.y).toLocaleString('en-US', { minimumFractionDigits: 2 });
                                }
                                return label;
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { color: '#64748b', font: { size: 11, weight: '600' } }
                    },
                    y: {
                        beginAtZero: true,
                        border: { dash: [4, 4] },
                        grid: { color: '#f1f5f9' },
                        ticks: {
                            color: '#64748b',
                            font: { size: 11 },
                            callback: function(value) {
                                return '$' + Number(value).toLocaleString();
                            }
                        }
                    }
                }
            }
        });
    }

    // 2. Portfolio Mix Doughnut Chart
    const mixCanvas = document.getElementById('portfolio-mix-chart');
    if (mixCanvas) {
        const savingsVal = {{ $savingsFloat }};
        const loanVal = {{ $loanFloat }};
        const hasValues = (savingsVal + loanVal) > 0;

        new Chart(mixCanvas.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: ['Saldu Poupança ($)', 'Kartiera Kréditu ($)'],
                datasets: [{
                    data: hasValues ? [savingsVal, loanVal] : [1, 0],
                    backgroundColor: hasValues ? ['#10b981', '#3b82f6'] : ['#e2e8f0', '#e2e8f0'],
                    hoverOffset: 6,
                    borderWidth: 3,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '72%',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        enabled: hasValues,
                        backgroundColor: '#0f172a',
                        padding: 10,
                        cornerRadius: 8,
                        callbacks: {
                            label: function(context) {
                                return context.label + ': $' + Number(context.parsed).toLocaleString('en-US', { minimumFractionDigits: 2 });
                            }
                        }
                    }
                }
            }
        });
    }
});
</script>
@endpush
