@extends('layouts.frontend')

@section('title', 'KSP Timor-Leste - Kooperativa Poupança no Kréditu Multi-Sukursál')

@section('content')
<!-- Hero Section & Real-Time Stats -->
<section class="hero-section" id="hero" @if(!empty($hero->image_path)) style="background: linear-gradient(135deg, rgba(2, 44, 34, 0.9), rgba(4, 120, 87, 0.85)), url('{{ asset('storage/' . $hero->image_path) }}') center/cover no-repeat;" @endif>
    <div id="hero-particles"></div>
    <div class="container hero-content">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <div class="hero-badge mb-3">
                    <i class="fa-solid fa-star text-warning"></i>
                    <span>Kooperativa Multi-Sukursál Líder iha Timor-Leste</span>
                </div>
                <h1 class="hero-title mb-3">
                    {{ $hero->title ?? 'Kooperativa Poupança no Kréditu Multi-Sukursál Timor-Leste' }}
                </h1>
                <p class="lead mb-4" style="color: rgba(236, 253, 245, 0.88); font-size: 1.08rem;">
                    {{ $hero->excerpt ?? 'Hamutuk Harii Futuru Ekonómiku Família no Negósiu ho Fiar, Transparénsia, no Moeda Dólar Amerikanu ($ USD).' }}
                </p>
                <div class="d-flex flex-wrap gap-3 mb-4">
                    <a href="#simulator" class="btn btn-gold btn-lg rounded-pill px-4 shadow">
                        <i class="fa-solid fa-calculator me-2"></i> Simulador Kréditu
                    </a>
                    <a href="#register" class="btn btn-outline-light btn-lg rounded-pill px-4 fw-bold" style="border-width: 1.5px;">
                        <i class="fa-solid fa-user-plus me-2"></i> Rejistu Sai Membru
                    </a>
                </div>
                <div class="d-flex flex-wrap gap-4 pt-2">
                    <span class="hero-trust-pill"><i class="fa-solid fa-shield-check text-warning"></i> Transparante & Seguru</span>
                    <span class="hero-trust-pill"><i class="fa-solid fa-dollar-sign text-warning"></i> 100% Moeda USD</span>
                    <span class="hero-trust-pill"><i class="fa-solid fa-map-location-dot text-warning"></i> Kobre 14 Munisípiu</span>
                </div>
            </div>

            <div class="col-lg-5">
                <!-- Real-Time Stats Cards -->
                <div class="d-flex flex-column gap-3">
                    <!-- Stat 1: Total Active Members (KSP + CDA Groups) -->
                    <div class="stat-card">
                        <div class="d-flex align-items-center gap-3">
                            <div class="stat-icon-circle" style="background: linear-gradient(135deg, #34d399, #059669);">
                                <i class="fa-solid fa-users fa-xl text-white"></i>
                            </div>
                            <div>
                                <span class="small fw-bold text-uppercase" style="color: rgba(236, 253, 245, 0.78); letter-spacing: 0.05em;">Membru Ativu Rejistadu</span>
                                <h2 class="fw-extrabold mb-0 text-white tabular-nums" style="font-weight: 800;">{{ number_format($totalMembers + $totalCdaMembers) }}+</h2>
                                <small style="color: #fef08a;"><i class="fa-solid fa-circle-check me-1"></i> {{ number_format($totalMembers) }} KSP • {{ number_format($totalCdaMembers) }} Membru CDA ({{ $totalGroups }} Grupu)</small>
                            </div>
                        </div>
                    </div>

                    <!-- Stat 2: Total Savings Portfolio & CDA Fund -->
                    <div class="stat-card">
                        <div class="d-flex align-items-center gap-3">
                            <div class="stat-icon-circle" style="background: linear-gradient(135deg, #fcd34d, #f59e0b);">
                                <i class="fa-solid fa-piggy-bank fa-xl text-dark"></i>
                            </div>
                            <div>
                                <span class="small fw-bold text-uppercase" style="color: rgba(236, 253, 245, 0.78); letter-spacing: 0.05em;">Total Poupança Membru ($ USD)</span>
                                <h2 class="fw-extrabold mb-0 text-white tabular-nums" style="font-weight: 800;">${{ number_format((float)$totalSavings, 2) }}</h2>
                                <small style="color: #fef08a;"><i class="fa-solid fa-vault me-1"></i> Fundu CDA: ${{ number_format($totalCdaFundReceived, 2) }} • Re-investe: ${{ number_format($totalCdaReinvestActual, 2) }}</small>
                            </div>
                        </div>
                    </div>

                    <!-- Stat 3: Operational Branches & CDAs -->
                    <div class="stat-card">
                        <div class="d-flex align-items-center gap-3">
                            <div class="stat-icon-circle" style="background: linear-gradient(135deg, #38bdf8, #0284c7);">
                                <i class="fa-solid fa-building-columns fa-xl text-white"></i>
                            </div>
                            <div>
                                <span class="small fw-bold text-uppercase" style="color: rgba(236, 253, 245, 0.78); letter-spacing: 0.05em;">Sukursál Operasionál</span>
                                <h2 class="fw-extrabold mb-0 text-white tabular-nums" style="font-weight: 800;">{{ $totalBranches }} Sukursál</h2>
                                <small style="color: #fef08a;"><i class="fa-solid fa-map-location-dot me-1"></i> {{ $totalCdas }} CDA Ativu • {{ $totalGroups }} Grupu Produsaun</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="hero-wave">
        <svg viewBox="0 0 1440 70" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" style="width: 100%; height: 55px; display: block;">
            <path d="M0 28C240 72 480 72 720 42C960 12 1200 12 1440 48V70H0V28Z" fill="#ffffff"/>
        </svg>
    </div>
</section>

<!-- About & Vision Section -->
<section class="py-5" id="about">
    <div class="container py-4">
        <div class="text-center mb-5">
            <span class="section-eyebrow mb-2"><i class="fa-solid fa-landmark"></i> Kona-ba KSP</span>
            <h2 class="section-title">Prinsípiu & Vizaun Kooperativa</h2>
        </div>

        <div class="row g-4 align-items-stretch">
            <div class="col-lg-6">
                <div class="feature-card p-4 p-lg-5 h-100">
                    <div style="position: absolute; top: 0; left: 0; right: 0; height: 4px; background: linear-gradient(90deg, #10b981, #047857);"></div>
                    <h4 class="fw-bold text-emerald mb-3">
                        <i class="fa-solid fa-handshake me-2"></i> {{ $about->title ?? 'Kona-ba KSP Timor-Leste' }}
                    </h4>
                    <div class="text-muted leading-relaxed mb-4">
                        {!! $about->body ?? 'KSP Timor-Leste harii ho vizaun atu hametin sustentabilidade ekonómiku lokál iha Timor-Leste. Ami serví membru sira iha munisípiu 14 hotu ho jestaun profisionál no governansa di\'ak.' !!}
                    </div>
                    <div class="row g-3 mt-1">
                        <div class="col-6">
                            <div class="p-3 rounded-3 bg-emerald-light border border-success-subtle h-100">
                                <b class="text-emerald d-block mb-1"><i class="fa-solid fa-circle-check me-1"></i> Moeda $ USD</b>
                                <small class="text-muted">Estabilidade finanseiru</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 rounded-3 bg-emerald-light border border-success-subtle h-100">
                                <b class="text-emerald d-block mb-1"><i class="fa-solid fa-circle-check me-1"></i> Fahe SHU</b>
                                <small class="text-muted">Justu ba kada membru</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="feature-card p-4 p-lg-5 h-100">
                    <div style="position: absolute; top: 0; left: 0; right: 0; height: 4px; background: linear-gradient(90deg, #3b82f6, #0d9488);"></div>
                    <h4 class="fw-bold text-primary mb-3">
                        <i class="fa-solid fa-compass me-2"></i> {{ $visionMission->title ?? 'Vizaun & Misaun Kooperativa' }}
                    </h4>
                    <div class="text-muted leading-relaxed mb-0" style="white-space: pre-line;">
                        {!! $visionMission->body ?? 'Sai Kooperativa Finanseira ne\'ebé sustentável, fiar-metin, no inovativu ba dezenvolvimentu sosio-ekonómiku povu Timor-Leste.' !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Live CDA & Production Groups Section (Synced from Admin Panel) -->
@if($cdas->isNotEmpty())
<section class="py-5 bg-white" id="cda">
    <div class="container py-4">
        <div class="text-center mb-5">
            <span class="section-eyebrow mb-2"><i class="fa-solid fa-seedling"></i> Dadus Reál Painel Admin</span>
            <h2 class="section-title">Rede CDA &amp; Grupu Produsaun</h2>
            <p class="text-muted">Rezumu real-time husi programa CDA no grupu produsaun sira iha munisípiu Bobonaro no Lautém.</p>
        </div>

        <!-- Global CDA KPI Strip -->
        <div class="row g-3 mb-4 text-center">
            <div class="col-6 col-lg-3">
                <div class="feature-card p-3 h-100">
                    <small class="text-muted fw-bold text-uppercase d-block">Total CDA &amp; Grupu</small>
                    <h3 class="fw-bold text-emerald mb-0 tabular-nums">{{ $totalCdas }} CDA</h3>
                    <small class="text-muted">{{ $totalGroups }} Grupu • {{ number_format($totalCdaMembers) }} Membru</small>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="feature-card p-3 h-100">
                    <small class="text-muted fw-bold text-uppercase d-block">Total Osan Simu</small>
                    <h3 class="fw-bold text-dark mb-0 tabular-nums">${{ number_format($totalCdaFundReceived, 2) }}</h3>
                    <small class="text-muted">Finansiamentu ba grupu &amp; CDA</small>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="feature-card p-3 h-100">
                    <small class="text-muted fw-bold text-uppercase d-block">Total Retornu</small>
                    <h3 class="fw-bold text-primary mb-0 tabular-nums">${{ number_format($totalCdaReturn, 2) }}</h3>
                    <small class="text-muted">Husi atividade produsaun</small>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="feature-card p-3 h-100">
                    <small class="text-muted fw-bold text-uppercase d-block">Re-investe Atual</small>
                    <h3 class="fw-bold text-success mb-0 tabular-nums">${{ number_format($totalCdaReinvestActual, 2) }}</h3>
                    @php
                        $overallPct = $totalCdaReinvestTarget > 0 ? round(($totalCdaReinvestActual / $totalCdaReinvestTarget) * 100, 1) : 0;
                    @endphp
                    <small class="text-emerald fw-semibold">{{ $overallPct }}% husi target (${{ number_format($totalCdaReinvestTarget, 2) }})</small>
                </div>
            </div>
        </div>

        <!-- Per-CDA Cards -->
        <div class="row g-4">
            @foreach($cdas as $cda)
                @php
                    $cMembers = $cda->groups->sum(fn ($g) => $g->total_members) + $cda->core_members_total;
                    $cTarget = $cda->total_reinvest_target;
                    $cActual = $cda->total_reinvest_actual;
                    $cPct = $cTarget > 0 ? min(100, round(($cActual / $cTarget) * 100, 1)) : 0;
                @endphp
                <div class="col-md-6">
                    <div class="feature-card p-4 h-100">
                        <div style="position: absolute; top: 0; left: 0; right: 0; height: 4px; background: linear-gradient(90deg, #10b981, #0d9488);"></div>
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <span class="badge bg-emerald rounded-pill px-3 py-1 mb-1">{{ $cda->code }}</span>
                                <h5 class="fw-bold text-dark mb-0">{{ $cda->name }}</h5>
                                <small class="text-muted">
                                    <i class="fa-solid fa-location-dot text-danger me-1"></i>
                                    Suco {{ $cda->suco }}, PA {{ $cda->administrative_post }}, {{ $cda->municipality }} ({{ $cda->year }})
                                </small>
                            </div>
                            <span class="badge {{ $cda->net_balance_difference >= -0.009 ? 'bg-success' : 'bg-warning text-dark' }} rounded-pill px-3 py-2">
                                {{ $cda->net_balance_difference >= -0.009 ? 'Lunas 100%' : $cPct . '%' }}
                            </span>
                        </div>

                        <div class="row g-2 text-center my-3">
                            <div class="col-4">
                                <div class="p-2 rounded-3 bg-light">
                                    <small class="text-muted d-block">Grupu</small>
                                    <strong class="text-dark tabular-nums">{{ $cda->groups->count() }}</strong>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="p-2 rounded-3 bg-light">
                                    <small class="text-muted d-block">Membru</small>
                                    <strong class="text-dark tabular-nums">{{ $cMembers }}</strong>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="p-2 rounded-3 bg-light">
                                    <small class="text-muted d-block">Osan Simu</small>
                                    <strong class="text-emerald tabular-nums">${{ number_format($cda->total_fund_received, 0) }}</strong>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between small mb-1">
                            <span class="text-muted">Retornu: <b class="text-dark tabular-nums">${{ number_format($cda->total_return_amount, 2) }}</b></span>
                            <span class="text-muted">Re-investe: <b class="text-success tabular-nums">${{ number_format($cActual, 2) }}</b> / ${{ number_format($cTarget, 2) }}</span>
                        </div>
                        <div class="progress" style="height: 8px; border-radius: 999px; background-color: #e2e8f0;">
                            <div class="progress-bar" role="progressbar" style="width: {{ $cPct }}%; background: linear-gradient(90deg, #10b981, #047857); border-radius: 999px;" aria-valuenow="{{ $cPct }}" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Interactive Credit Simulator Section -->
<section class="py-5 section-soft-bg" id="simulator">
    <div class="container py-4">
        <div class="text-center mb-5">
            <span class="section-eyebrow mb-2"><i class="fa-solid fa-calculator"></i> Kalkuladór Interativu</span>
            <h2 class="section-title">{{ $simulatorContent->title ?? 'Simulador Kréditu & Jadwál Prestasaun' }}</h2>
            <p class="text-muted">{{ $simulatorContent->excerpt ?? 'Hili produtu, montante, prazu, no métodu funan atu haree kedas estimativa prestasaun fulan-fulan.' }}</p>
        </div>

        <div class="row g-4">
            <!-- Simulator Form -->
            <div class="col-lg-5">
                <div class="card calculator-card p-4">
                    <h5 class="fw-bold text-dark mb-4">
                        <i class="fa-solid fa-sliders text-emerald me-2"></i> Konfigura Simulasaun
                    </h5>

                    <!-- Product Select -->
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Hili Produtu Kréditu</label>
                        <select id="sim-product" class="form-select" onchange="onProductChange()">
                            @foreach($loanProducts as $lp)
                                <option value="{{ $lp->id }}"
                                    data-min="{{ $lp->min_amount }}"
                                    data-max="{{ $lp->max_amount }}"
                                    data-mintenor="{{ $lp->min_tenor_months }}"
                                    data-maxtenor="{{ $lp->max_tenor_months }}"
                                    data-rate="{{ $lp->interest_rate_monthly }}"
                                    data-method="{{ $lp->interest_method->value }}"
                                    data-admin="{{ $lp->admin_fee_percent }}">
                                    {{ $lp->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Principal Amount -->
                    <div class="mb-3">
                        <div class="d-flex justify-content-between">
                            <label class="form-label fw-bold small">Montante Kréditu ($ USD)</label>
                            <span class="fw-bold text-emerald" id="amount-val-display">$1,000.00</span>
                        </div>
                        <input type="number" step="50" class="form-control form-control-lg font-weight-bold" id="sim-amount" value="1000" oninput="runSimulation()">
                    </div>

                    <!-- Tenor Months -->
                    <div class="mb-3">
                        <div class="d-flex justify-content-between">
                            <label class="form-label fw-bold small">Prazu Emprestimu (Fulan)</label>
                            <span class="fw-bold text-primary" id="tenor-val-display">6 Fulan</span>
                        </div>
                        <input type="range" class="form-range" id="sim-tenor" min="3" max="24" step="1" value="6" oninput="runSimulation()">
                    </div>

                    <!-- Interest Method -->
                    <div class="mb-4">
                        <label class="form-label fw-bold small">Métodu Funan (Bunga)</label>
                        <select id="sim-method" class="form-select" onchange="runSimulation()">
                            <option value="flat">Funan Fixu (Flat Rate)</option>
                            <option value="effective">Funan Efetivu / Menurun (Effective Rate)</option>
                            <option value="annuity">Anuitas (Annuity Rate)</option>
                        </select>
                    </div>

                    <div class="p-3 bg-light rounded-3 text-muted small">
                        <i class="fa-solid fa-circle-info text-primary me-1"></i> Taxa Funan: <b class="text-dark" id="display-rate">1.50%</b> / fulan | Taxa Admin: <b class="text-dark" id="display-admin">1.0%</b>
                        @if(!empty($simulatorContent?->body))
                            <div class="mt-2 pt-2 border-top text-muted">{!! $simulatorContent->body !!}</div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Simulator Results & Schedule -->
            <div class="col-lg-7">
                <div class="card calculator-card p-4 h-100">
                    <h5 class="fw-bold text-dark mb-4">
                        <i class="fa-solid fa-chart-pie text-emerald me-2"></i> Rezultadu Kalkulasaun Simulasaun
                    </h5>

                    <div class="row g-3 text-center mb-4">
                        <div class="col-sm-4">
                            <div class="p-3 bg-success-subtle rounded-3">
                                <span class="small text-muted d-block">Prestasaun Fulan 1</span>
                                <h3 class="fw-bold text-success mb-0" id="res-monthly">$0.00</h3>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="p-3 bg-primary-subtle rounded-3">
                                <span class="small text-muted d-block">Estimativa Total Funan</span>
                                <h3 class="fw-bold text-primary mb-0" id="res-interest">$0.00</h3>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="p-3 bg-secondary-subtle rounded-3">
                                <span class="small text-muted d-block">Total Selu Hotu</span>
                                <h3 class="fw-bold text-dark mb-0" id="res-total">$0.00</h3>
                            </div>
                        </div>
                    </div>

                    <h6 class="fw-bold text-dark mb-2">
                        <i class="fa-solid fa-table-list me-1"></i> Tabela Prestasaun Fulan-Fulan (Amortizasaun):
                    </h6>
                    <div class="table-responsive flex-grow-1" style="max-height: 280px; overflow-y: auto;">
                        <table class="table table-sm table-striped align-middle mb-0">
                            <thead class="table-light sticky-top">
                                <tr>
                                    <th>Fulan</th>
                                    <th class="text-end">Prinsipál</th>
                                    <th class="text-end">Funan</th>
                                    <th class="text-end">Total Prestasaun</th>
                                    <th class="text-end">Saldu Restante</th>
                                </tr>
                            </thead>
                            <tbody id="sim-schedule-body">
                                <tr><td colspan="5" class="text-center py-3 text-muted">Kalkula daudaun...</td></tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3 text-end">
                        <a href="#register" class="btn btn-emerald rounded-pill px-4">
                            <i class="fa-solid fa-user-plus me-1"></i> Rejistu Sai Membru ba Kréditu Ne'e
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Online Member Registration Section -->
<section class="py-5" id="register">
    <div class="container py-4">
        <div class="text-center mb-5">
            <span class="badge bg-emerald-light text-emerald px-3 py-2 rounded-pill fw-bold mb-2">Adesaun Membru</span>
            <h2 class="fw-bold section-title">Formuláriu Rejistrasaun Membru Online</h2>
            <p class="text-muted">Sai membru KSP Timor-Leste agora hodi goza benefísiu poupança, kréditu fasil, no fahe SHU kada tinan.</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-4 p-4 mb-4 shadow-sm" role="alert">
                <h5 class="fw-bold"><i class="fa-solid fa-circle-check me-2"></i> Rejistrasaun Susesu!</h5>
                <p class="mb-0">{{ session('success') }}</p>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card border-0 shadow rounded-4 p-4 p-md-5 bg-white">
            <form action="{{ route('frontend.register_member') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <!-- 1. Sukursal & Identidade -->
                <h5 class="fw-bold text-emerald border-bottom pb-2 mb-3">
                    <i class="fa-solid fa-id-card me-2"></i> 1. Sukursál & Identidade Pesoál
                </h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Hili Sukursál Besik Ita-Boot <span class="text-danger">*</span></label>
                        <select name="branch_id" class="form-select" required>
                            @foreach($branches as $b)
                                <option value="{{ $b->id }}" {{ old('branch_id') == $b->id ? 'selected' : '' }}>
                                    {{ $b->name }} ({{ $b->municipality }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-bold">Naran Kompletu (tuir Dokumentu Identidade) <span class="text-danger">*</span></label>
                        <input type="text" name="full_name" class="form-control" value="{{ old('full_name') }}" placeholder="Ex: Zeferino dos Reis Tilman" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Tipu Identidade <span class="text-danger">*</span></label>
                        <select name="id_card_type" class="form-select" required>
                            <option value="BI">Bilhete de Identidade (BI)</option>
                            <option value="Kartaun Eleitorál">Kartaun Eleitorál</option>
                            <option value="Pasaporte">Pasaporte</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Númeru Identidade <span class="text-danger">*</span></label>
                        <input type="text" name="id_card_number" class="form-control" value="{{ old('id_card_number') }}" placeholder="Ex: TL-BI-2022-09876" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Seksu <span class="text-danger">*</span></label>
                        <select name="gender" class="form-select" required>
                            <option value="M">Mane (M)</option>
                            <option value="F">Feto (F)</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Data Moris <span class="text-danger">*</span></label>
                        <input type="date" name="birth_date" class="form-control" value="{{ old('birth_date') }}" required>
                    </div>
                </div>

                <!-- 2. Kontaktu & Traballu -->
                <h5 class="fw-bold text-emerald border-bottom pb-2 mb-3">
                    <i class="fa-solid fa-briefcase me-2"></i> 2. Kontaktu & Profisaun
                </h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Númeru Telefone (+670) <span class="text-danger">*</span></label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="+670 77123456" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Profisaun / Traballu <span class="text-danger">*</span></label>
                        <input type="text" name="occupation" class="form-control" value="{{ old('occupation') }}" placeholder="Ex: Emprezáriu Kios, Agrikultór, Funsionáriu" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Rendimentu Fulan-Fulan ($ USD) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" step="0.01" name="monthly_income" class="form-control" value="{{ old('monthly_income', '300.00') }}" required>
                        </div>
                    </div>
                </div>

                <!-- 3. Kaskata Rejiaun Timor-Leste -->
                <h5 class="fw-bold text-emerald border-bottom pb-2 mb-3">
                    <i class="fa-solid fa-map-location-dot me-2"></i> 3. Divizaun Administrativu Timor-Leste
                </h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Munisípiu <span class="text-danger">*</span></label>
                        <select id="reg-muni" name="municipality" class="form-select" required onchange="onMuniChange()">
                            <option value="">-- Hili Munisípiu --</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Postu Administrativu <span class="text-danger">*</span></label>
                        <select id="reg-post" name="administrative_post" class="form-select" required onchange="onPostChange()">
                            <option value="">-- Hili Postu --</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Suku <span class="text-danger">*</span></label>
                        <select id="reg-suco" name="suco" class="form-select" required disabled onchange="onSucoChange()">
                            <option value="">-- Hili Suku --</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Aldeia <span class="text-danger">*</span></label>
                        <select id="reg-aldeia" name="aldeia" class="form-select" required disabled>
                            <option value="">-- Hili Aldeia --</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold">Enderesu Kompletu / Referénsia <span class="text-danger">*</span></label>
                        <textarea name="address_detail" class="form-control" rows="2" placeholder="Enderesu hela-fatin, pontu referénsia besik igreja, eskola, merkadu..." required>{{ old('address_detail') }}</textarea>
                    </div>
                </div>

                <!-- 4. Upload & Portal Account -->
                <h5 class="fw-bold text-emerald border-bottom pb-2 mb-3">
                    <i class="fa-solid fa-cloud-arrow-up me-2"></i> 4. Upload Dokumentu & Konta Portal Membru
                </h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Foto Membru (3x4 ka Pasfoto)</label>
                        <input type="file" name="photo" class="form-control" accept="image/*">
                        <small class="text-muted">Formatu: JPG, PNG. Mázimu 2MB.</small>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Scan Dokumentu Identidade (BI / Eleitorál)</label>
                        <input type="file" name="id_document" class="form-control" accept="image/*,.pdf">
                        <small class="text-muted">Formatu: PDF, JPG, PNG. Mázimu 4MB.</small>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Email (Ba Login Portal Membru)</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="email@membru.tl">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Password Login</label>
                        <input type="password" name="password" class="form-control" placeholder="Mínimu karákter 6">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Konfirma Password</label>
                        <input type="password" name="password_confirmation" class="form-control" placeholder="Repete password">
                    </div>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-emerald btn-lg rounded-pill px-5 fw-bold shadow">
                        <i class="fa-solid fa-paper-plane me-1"></i> Submete Rejistrasaun Membru Agora
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- Interactive Branch Map Section -->
<section class="py-5 section-soft-bg" id="map">
    <div class="container py-4">
        <div class="text-center mb-4">
            <span class="section-eyebrow mb-2"><i class="fa-solid fa-map-location-dot"></i> Rede Servisu Nasionál</span>
            <h2 class="section-title">{{ $branchesIntro->title ?? 'Sukursál Sira & Mapa Interativu' }}</h2>
            <p class="text-muted">{{ $branchesIntro->excerpt ?? 'Vizita ami-nia Sede Prinsipál iha Dili ka sukursál sira iha munisípiu 14 hotu ho kontaktu WhatsApp direta.' }}</p>
        </div>

        <!-- Quick Branch Search -->
        <div class="row justify-content-center mb-4">
            <div class="col-md-6">
                <div class="input-group shadow-sm rounded-pill overflow-hidden bg-white border">
                    <span class="input-group-text bg-white border-0 ps-3 text-emerald">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </span>
                    <input type="text" id="branch-search-input" class="form-control border-0 shadow-none" placeholder="Buka sukursál ka munisípiu (ex: Dili, Baucau, Oecusse)..." oninput="filterFrontendBranches()">
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4" id="frontend-branches-grid" style="max-height: 430px; overflow-y: auto; padding-right: 4px;">
            @foreach($branches as $branch)
                <div class="col-md-6 col-lg-4 branch-card-col" data-search="{{ strtolower($branch->name . ' ' . $branch->municipality . ' ' . $branch->code) }}">
                    <div class="card branch-card shadow-sm p-3 h-100" onclick="focusBranchOnMap('{{ $branch->code }}')">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-emerald px-3 py-1 rounded-pill">{{ $branch->code }}</span>
                            <span class="text-muted small fw-semibold"><i class="fa-solid fa-city me-1 text-emerald"></i> {{ $branch->municipality }}</span>
                        </div>
                        <h6 class="fw-bold text-dark mb-1">{{ $branch->name }}</h6>
                        <p class="text-muted small mb-2" style="font-size: 0.82rem;">
                            <i class="fa-solid fa-location-dot text-danger me-1"></i> {{ $branch->address }}
                        </p>
                        <p class="text-muted small mb-3" style="font-size: 0.82rem;">
                            <i class="fa-solid fa-user-tie text-primary me-1"></i> Gerente: <b>{{ $branch->manager_name ?? '-' }}</b>
                        </p>

                        @php
                            $cleanPhone = preg_replace('/[^0-9]/', '', $branch->phone);
                            $waMessage = urlencode("Olá KSP Timor-Leste {$branch->name}, ha'u hakarak husu informasaun kona-ba poupança no kréditu.");
                        @endphp
                        <div class="mt-auto pt-1 d-flex gap-2">
                            <a href="https://wa.me/{{ $cleanPhone }}?text={{ $waMessage }}" target="_blank" onclick="event.stopPropagation();" class="btn btn-success btn-sm rounded-pill flex-grow-1 fw-bold">
                                <i class="fa-brands fa-whatsapp me-1"></i> WhatsApp
                            </a>
                            <button type="button" class="btn btn-outline-emerald btn-sm rounded-pill px-3" title="Haree iha Mapa">
                                <i class="fa-solid fa-location-crosshairs"></i>
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Leaflet Map Container -->
        <div id="branch-map"></div>
    </div>
</section>

<!-- News & Cooperative Education Section -->
<section class="py-5" id="news">
    <div class="container py-4">
        <div class="text-center mb-5">
            <span class="section-eyebrow mb-2"><i class="fa-solid fa-newspaper"></i> Notísia & Artiklu</span>
            <h2 class="section-title">Notísia & Edukasaun Kooperativa</h2>
            <p class="text-muted">Aprende lójika finanseiru, jestaun poupança, no akompanha dezenvolvimentu KSP Timor-Leste.</p>
        </div>

        <div class="row g-4">
            @forelse($news as $art)
                <div class="col-md-6 col-lg-4">
                    <div class="card feature-card news-card h-100">
                        @if($art->image_path)
                            <div class="position-relative" style="height: 195px; overflow: hidden;">
                                <img src="{{ asset('storage/' . $art->image_path) }}" alt="{{ $art->title }}" class="w-100 h-100" style="object-fit: cover;">
                                <span class="badge bg-dark bg-opacity-75 position-absolute top-0 end-0 m-3 rounded-pill px-3 py-2">
                                    <i class="fa-solid fa-calendar-day me-1 text-warning"></i> {{ $art->created_at->format('d M Y') }}
                                </span>
                            </div>
                        @else
                            <div class="p-4 text-white text-center position-relative" style="background: linear-gradient(135deg, #064e3b, #0d9488); height: 150px; display: flex; align-items: center; justify-content: center;">
                                <i class="fa-solid fa-newspaper fa-3x opacity-75"></i>
                                <span class="badge bg-dark bg-opacity-50 position-absolute top-0 end-0 m-3 rounded-pill px-3 py-2">
                                    <i class="fa-solid fa-calendar-day me-1 text-warning"></i> {{ $art->created_at->format('d M Y') }}
                                </span>
                            </div>
                        @endif
                        <div class="card-body p-4 d-flex flex-column">
                            <h5 class="fw-bold text-dark mb-2">{{ $art->title }}</h5>
                            <p class="text-muted small flex-grow-1">{{ $art->excerpt }}</p>
                            <a href="#about" class="text-emerald fw-bold text-decoration-none mt-2">
                                Lee Kompletu <i class="fa-solid fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted py-4">
                    Seidauk iha artiklu foun.
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Client Care / Atendimentu Kliente Section -->
<section class="py-5 section-soft-bg" id="client-care">
    <div class="container py-4">
        <div class="text-center mb-5">
            <span class="section-eyebrow mb-2"><i class="fa-solid fa-headset"></i> Atendimentu Kliente</span>
            <h2 class="section-title">Kliente Care &amp; Suporta Whatsapp</h2>
            <p class="text-muted">Kontaktu direta ami-nia ekipa liuhusi WhatsApp ka haruka mensajen/reklamasaun ba servisu lalais no transparente.</p>
        </div>

        <div class="row g-4 align-items-stretch">
            <!-- Left: Active WhatsApp Channels -->
            <div class="col-lg-6">
                <div class="d-flex flex-column gap-3 h-100">
                    @forelse($clientCares as $cc)
                        <div class="feature-card p-4">
                            <div style="position: absolute; top: 0; left: 0; right: 0; height: 4px; background: {{ $cc->is_primary ? 'linear-gradient(90deg, #22c55e, #047857)' : 'linear-gradient(90deg, #10b981, #0d9488)' }};"></div>
                            <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
                                <div>
                                    <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                        <span class="badge {{ $cc->is_primary ? 'bg-success' : 'bg-emerald-light text-emerald' }} rounded-pill px-3 py-1">
                                            {{ $cc->department ?? 'Client Care' }}
                                        </span>
                                        @if($cc->is_primary)
                                            <span class="badge bg-warning text-dark rounded-pill px-2 py-1"><i class="fa-solid fa-star me-1"></i>Utama</span>
                                        @endif
                                    </div>
                                    <h5 class="fw-bold text-dark mb-1">{{ $cc->name }}</h5>
                                    <div class="small text-muted mb-1">
                                        <i class="fa-brands fa-whatsapp text-success me-1"></i> <b>{{ $cc->whatsapp_number }}</b>
                                        @if($cc->branch)
                                            <span class="ms-2"><i class="fa-solid fa-building me-1"></i>{{ $cc->branch->name }}</span>
                                        @endif
                                    </div>
                                    @if($cc->email)
                                        <div class="small text-muted mb-1">
                                            <i class="fa-solid fa-envelope text-emerald me-1"></i> {{ $cc->email }}
                                        </div>
                                    @endif
                                    @if($cc->operating_hours)
                                        <div class="small text-muted">
                                            <i class="fa-solid fa-clock text-primary me-1"></i> {{ $cc->operating_hours }}
                                        </div>
                                    @endif
                                </div>
                                <a href="{{ $cc->whatsapp_url }}" target="_blank" rel="noopener" class="btn btn-success rounded-pill px-4 fw-bold shadow-sm align-self-center">
                                    <i class="fa-brands fa-whatsapp fa-lg me-1"></i> Chat WhatsApp
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="feature-card p-4 text-center text-muted">
                            <i class="fa-solid fa-headset fa-2x mb-2 text-emerald"></i>
                            <p class="mb-0">Kontaktu Atendimentu Kliente seidauk disponivel.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Right: Client Care Message / Complaint Form -->
            <div class="col-lg-6">
                <div class="feature-card p-4 p-lg-5 h-100">
                    <div style="position: absolute; top: 0; left: 0; right: 0; height: 4px; background: linear-gradient(90deg, #0d9488, #2563eb);"></div>
                    <h5 class="fw-bold text-dark mb-1">
                        <i class="fa-solid fa-paper-plane text-emerald me-2"></i> Haruka Mensajen ba Client Care
                    </h5>
                    <p class="text-muted small mb-3">Iha pergunta, sujestaun, ka reklamasaun? Prenxe formuláriu ida-ne'e no ami-nia ekipa sei kontaktu fali ita-boot.</p>

                    @if(session('client_care_success'))
                        <div class="alert alert-success rounded-3 small">
                            <i class="fa-solid fa-circle-check me-1"></i> {{ session('client_care_success') }}
                        </div>
                    @endif

                    <form action="{{ route('frontend.client_care.store') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Naran Kompletu <span class="text-danger">*</span></label>
                                <input type="text" name="full_name" class="form-control" value="{{ old('full_name') }}" placeholder="Ita-boot nia naran" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Telefone / WhatsApp <span class="text-danger">*</span></label>
                                <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="+670 77xxxxxx" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Email (Opsionál)</label>
                                <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="email@ezemplu.tl">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Servisu / Departamentu</label>
                                <select name="client_care_id" class="form-select">
                                    <option value="">-- Atendimentu Jerál --</option>
                                    @foreach($clientCares as $cc)
                                        <option value="{{ $cc->id }}" {{ (string) old('client_care_id') === (string) $cc->id ? 'selected' : '' }}>
                                            {{ $cc->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold">Asuntu <span class="text-danger">*</span></label>
                                <input type="text" name="subject" class="form-control" value="{{ old('subject') }}" placeholder="Ex: Pergunta kona-ba kréditu / reklamasaun konta" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold">Mensajen <span class="text-danger">*</span></label>
                                <textarea name="message" class="form-control" rows="3" placeholder="Hakerek detallu pergunta ka reklamasaun..." required>{{ old('message') }}</textarea>
                            </div>
                            <div class="col-12 text-end">
                                <button type="submit" class="btn btn-emerald rounded-pill px-4 fw-bold shadow-sm">
                                    <i class="fa-solid fa-paper-plane me-1"></i> Haruka Mensajen
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
// Timor-Leste Regions Cascade Data
const baseUrl = "{{ url('/') }}";

function initFrontendRegions() {
    const muniSelect = document.getElementById('reg-muni');
    if (!muniSelect) return;

    fetch(`${baseUrl}/api/regions/municipalities`)
        .then(res => res.json())
        .then(data => {
            muniSelect.innerHTML = '<option value="">-- Hili Munisípiu --</option>';
            data.forEach(m => {
                const opt = document.createElement('option');
                opt.value = m.name;
                opt.setAttribute('data-id', m.id);
                opt.textContent = `${m.name} (${m.code})`;
                muniSelect.appendChild(opt);
            });
        });
}

function onMuniChange() {
    const muniSelect = document.getElementById('reg-muni');
    const selectedOpt = muniSelect.options[muniSelect.selectedIndex];
    const munId = selectedOpt ? selectedOpt.getAttribute('data-id') : null;

    const postSelect = document.getElementById('reg-post');
    const sucoSelect = document.getElementById('reg-suco');
    const aldeiaSelect = document.getElementById('reg-aldeia');

    postSelect.innerHTML = '<option value="">-- Hili Postu --</option>';
    sucoSelect.innerHTML = '<option value="">-- Hili Suku --</option>';
    aldeiaSelect.innerHTML = '<option value="">-- Hili Aldeia --</option>';

    postSelect.disabled = true;
    sucoSelect.disabled = true;
    aldeiaSelect.disabled = true;

    if (!munId) return;

    fetch(`${baseUrl}/api/regions/posts/${munId}`)
        .then(res => res.json())
        .then(data => {
            data.forEach(p => {
                const opt = document.createElement('option');
                opt.value = p.name;
                opt.setAttribute('data-id', p.id);
                opt.textContent = p.name;
                postSelect.appendChild(opt);
            });
            postSelect.disabled = false;
        });
}

function onPostChange() {
    const postSelect = document.getElementById('reg-post');
    const selectedOpt = postSelect.options[postSelect.selectedIndex];
    const postId = selectedOpt ? selectedOpt.getAttribute('data-id') : null;

    const sucoSelect = document.getElementById('reg-suco');
    const aldeiaSelect = document.getElementById('reg-aldeia');

    sucoSelect.innerHTML = '<option value="">-- Hili Suku --</option>';
    aldeiaSelect.innerHTML = '<option value="">-- Hili Aldeia --</option>';

    sucoSelect.disabled = true;
    aldeiaSelect.disabled = true;

    if (!postId) return;

    fetch(`${baseUrl}/api/regions/sucos/${postId}`)
        .then(res => res.json())
        .then(data => {
            data.forEach(s => {
                const opt = document.createElement('option');
                opt.value = s.name;
                opt.setAttribute('data-id', s.id);
                opt.textContent = s.name;
                sucoSelect.appendChild(opt);
            });
            sucoSelect.disabled = false;
        });
}

function onSucoChange() {
    const sucoSelect = document.getElementById('reg-suco');
    const selectedOpt = sucoSelect.options[sucoSelect.selectedIndex];
    const sucoId = selectedOpt ? selectedOpt.getAttribute('data-id') : null;

    const aldeiaSelect = document.getElementById('reg-aldeia');
    aldeiaSelect.innerHTML = '<option value="">-- Hili Aldeia --</option>';
    aldeiaSelect.disabled = true;

    if (!sucoId) return;

    fetch(`${baseUrl}/api/regions/aldeias/${sucoId}`)
        .then(res => res.json())
        .then(data => {
            if (data.length > 0) {
                data.forEach(a => {
                    const opt = document.createElement('option');
                    opt.value = a.name;
                    opt.textContent = a.name;
                    aldeiaSelect.appendChild(opt);
                });
            } else {
                const opt = document.createElement('option');
                opt.value = "Aldeia 01";
                opt.textContent = "Aldeia 01 (Default)";
                aldeiaSelect.appendChild(opt);
            }
            aldeiaSelect.disabled = false;
        });
}

// Interactive Loan Simulator Logic (Pure JavaScript)
function onProductChange() {
    const sel = document.getElementById('sim-product');
    const selected = sel.options[sel.selectedIndex];

    const minAmount = parseFloat(selected.getAttribute('data-min'));
    const maxAmount = parseFloat(selected.getAttribute('data-max'));
    const minTenor = parseInt(selected.getAttribute('data-mintenor'));
    const maxTenor = parseInt(selected.getAttribute('data-maxtenor'));
    const rate = selected.getAttribute('data-rate');
    const method = selected.getAttribute('data-method');
    const admin = selected.getAttribute('data-admin');

    const amountInput = document.getElementById('sim-amount');
    amountInput.min = minAmount;
    amountInput.max = maxAmount;
    if (parseFloat(amountInput.value) < minAmount || parseFloat(amountInput.value) > maxAmount) {
        amountInput.value = minAmount;
    }

    const tenorInput = document.getElementById('sim-tenor');
    tenorInput.min = minTenor;
    tenorInput.max = maxTenor;
    if (parseInt(tenorInput.value) < minTenor || parseInt(tenorInput.value) > maxTenor) {
        tenorInput.value = minTenor;
    }

    document.getElementById('sim-method').value = method;
    document.getElementById('display-rate').innerText = rate + '%';
    document.getElementById('display-admin').innerText = admin + '%';

    runSimulation();
}

function runSimulation() {
    const sel = document.getElementById('sim-product');
    const selected = sel.options[sel.selectedIndex];
    const rateMonthlyPercent = parseFloat(selected.getAttribute('data-rate'));

    const principal = parseFloat(document.getElementById('sim-amount').value || 1000);
    const tenor = parseInt(document.getElementById('sim-tenor').value || 6);
    const method = document.getElementById('sim-method').value;

    document.getElementById('amount-val-display').innerText = '$' + principal.toLocaleString('en-US', {minimumFractionDigits: 2});
    document.getElementById('tenor-val-display').innerText = tenor + ' Fulan';

    const r = rateMonthlyPercent / 100.0;
    let schedule = [];

    if (method === 'flat') {
        const basePrincipal = Math.round((principal / tenor) * 100) / 100;
        const interestMonthly = Math.round(principal * r * 100) / 100;
        let accum = 0;

        for (let k = 1; k <= tenor; k++) {
            let pDue = (k === tenor) ? Math.round((principal - accum) * 100) / 100 : basePrincipal;
            accum += pDue;
            let remaining = Math.max(0, Math.round((principal - accum) * 100) / 100);
            schedule.push({
                month: k,
                principal_due: pDue,
                interest_due: interestMonthly,
                total_due: Math.round((pDue + interestMonthly) * 100) / 100,
                remaining: remaining
            });
        }
    } else if (method === 'effective') {
        const basePrincipal = Math.round((principal / tenor) * 100) / 100;
        let rem = principal;
        let accum = 0;

        for (let k = 1; k <= tenor; k++) {
            let intDue = Math.round(rem * r * 100) / 100;
            let pDue = (k === tenor) ? Math.round((principal - accum) * 100) / 100 : basePrincipal;
            accum += pDue;
            rem = Math.max(0, Math.round((principal - accum) * 100) / 100);
            schedule.push({
                month: k,
                principal_due: pDue,
                interest_due: intDue,
                total_due: Math.round((pDue + intDue) * 100) / 100,
                remaining: rem
            });
        }
    } else { // annuity
        let monthlyAnnuity = 0;
        if (r > 0) {
            const pow = Math.pow(1.0 + r, tenor);
            monthlyAnnuity = Math.round((principal * ((r * pow) / (pow - 1.0))) * 100) / 100;
        } else {
            monthlyAnnuity = Math.round((principal / tenor) * 100) / 100;
        }

        let rem = principal;
        for (let k = 1; k <= tenor; k++) {
            let intDue = Math.round(rem * r * 100) / 100;
            let pDue = (k === tenor) ? rem : Math.round((monthlyAnnuity - intDue) * 100) / 100;
            rem = Math.max(0, Math.round((rem - pDue) * 100) / 100);
            schedule.push({
                month: k,
                principal_due: pDue,
                interest_due: intDue,
                total_due: Math.round((pDue + intDue) * 100) / 100,
                remaining: rem
            });
        }
    }

    // Render results
    let sumInterest = 0;
    let sumTotal = 0;
    let tableHtml = '';

    schedule.forEach(s => {
        sumInterest += s.interest_due;
        sumTotal += s.total_due;
        tableHtml += `
            <tr>
                <td class="fw-bold">Fulan #${s.month}</td>
                <td class="text-end">$${s.principal_due.toFixed(2)}</td>
                <td class="text-end text-primary">$${s.interest_due.toFixed(2)}</td>
                <td class="text-end font-weight-bold text-success">$${s.total_due.toFixed(2)}</td>
                <td class="text-end text-muted">$${s.remaining.toFixed(2)}</td>
            </tr>
        `;
    });

    document.getElementById('res-monthly').innerText = '$' + (schedule[0] ? schedule[0].total_due.toFixed(2) : '0.00');
    document.getElementById('res-interest').innerText = '$' + sumInterest.toFixed(2);
    document.getElementById('res-total').innerText = '$' + sumTotal.toFixed(2);
    document.getElementById('sim-schedule-body').innerHTML = tableHtml;
}

// Leaflet.js Branch Map Initialization
let frontendMap = null;
const branchMarkers = {};

function initLeafletMap() {
    const mapContainer = document.getElementById('branch-map');
    if (!mapContainer) return;

    // Center map on Timor-Leste
    frontendMap = L.map('branch-map').setView([-8.75, 125.75], 8);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors | KSP Timor-Leste'
    }).addTo(frontendMap);

    const branchesData = @json($branchesData);

    branchesData.forEach(b => {
        const cleanPhone = b.phone.replace(/[^0-9]/g, '');
        const waUrl = `https://wa.me/${cleanPhone}?text=Olá%20KSP%20Timor-Leste%20${encodeURIComponent(b.name)}`;

        const popupContent = `
            <div style="font-family: sans-serif; min-width: 200px;">
                <span style="background-color: #047857; color: white; padding: 2px 6px; border-radius: 4px; font-size: 10px; font-weight: bold;">${b.code}</span>
                <h6 style="margin: 6px 0 3px 0; font-weight: bold; color: #047857;">${b.name}</h6>
                <p style="font-size: 12px; color: #666; margin: 0 0 5px 0;">${b.address}</p>
                <div style="font-size: 11px; margin-bottom: 8px;">Gerente: <b>${b.manager}</b></div>
                <a href="${waUrl}" target="_blank" style="display: block; text-align: center; background: #25d366; color: white; text-decoration: none; padding: 5px 10px; border-radius: 15px; font-size: 12px; font-weight: bold;">
                    <i class="fa-brands fa-whatsapp"></i> Chat WhatsApp
                </a>
            </div>
        `;

        const marker = L.marker([b.lat, b.lng]).addTo(frontendMap);
        marker.bindPopup(popupContent);
        branchMarkers[b.code] = { marker, lat: b.lat, lng: b.lng };
        if (b.isHead) {
            marker.openPopup();
        }
    });
}

function focusBranchOnMap(code) {
    const item = branchMarkers[code];
    if (frontendMap && item) {
        frontendMap.flyTo([item.lat, item.lng], 12, { duration: 0.8 });
        item.marker.openPopup();
        document.getElementById('branch-map')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
}

function filterFrontendBranches() {
    const q = (document.getElementById('branch-search-input')?.value || '').trim().toLowerCase();
    document.querySelectorAll('.branch-card-col').forEach(col => {
        const hay = col.getAttribute('data-search') || '';
        col.style.display = (!q || hay.includes(q)) ? '' : 'none';
    });
}

function initHeroParticles() {
    if (typeof particlesJS === 'function' && document.getElementById('hero-particles')) {
        particlesJS('hero-particles', {
            particles: {
                number: { value: 55, density: { enable: true, value_area: 900 } },
                color: { value: ['#ffffff', '#fde047', '#a7f3d0'] },
                shape: { type: 'circle' },
                opacity: { value: 0.4, random: true },
                size: { value: 3, random: true },
                line_linked: { enable: true, distance: 140, color: '#a7f3d0', opacity: 0.25, width: 1 },
                move: { enable: true, speed: 1.5, direction: 'none', out_mode: 'out' }
            },
            interactivity: {
                detect_on: 'canvas',
                events: { onhover: { enable: false }, onclick: { enable: false }, resize: true }
            },
            retina_detect: true
        });
    }
}

document.addEventListener('DOMContentLoaded', function() {
    initHeroParticles();
    initFrontendRegions();
    onProductChange();
    initLeafletMap();
});
</script>
@endpush
