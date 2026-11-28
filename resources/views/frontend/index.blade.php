@extends('layouts.frontend')

@section('title', 'KSP Timor-Leste - Kooperativa Poupança no Kréditu Multi-Sukursál')

@section('content')
<!-- Hero Section & Real-Time Stats -->
<section class="hero-section" id="hero">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold mb-3 shadow-sm">
                    <i class="fa-solid fa-star me-1"></i> Kooperativa Multi-Sukursál Líder iha Timor-Leste
                </span>
                <h1 class="display-4 fw-extrabold mb-3">
                    {{ $hero->title ?? 'Kooperativa Poupança no Kréditu Multi-Sukursál Timor-Leste' }}
                </h1>
                <p class="lead text-white-50 mb-4">
                    {{ $hero->excerpt ?? 'Hamutuk Harii Futuru Ekonómiku Família no Negósiu ho Fiar, Transparénsia, no Moeda Dólar Amerikanu ($ USD).' }}
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="#simulator" class="btn btn-warning btn-lg rounded-pill fw-bold text-dark px-4 shadow">
                        <i class="fa-solid fa-calculator me-1"></i> Simulador Kréditu
                    </a>
                    <a href="#register" class="btn btn-outline-light btn-lg rounded-pill px-4">
                        <i class="fa-solid fa-user-plus me-1"></i> Rejistu Sai Membru
                    </a>
                </div>
            </div>

            <div class="col-lg-5">
                <!-- Real-Time Stats Cards -->
                <div class="d-flex flex-column gap-3">
                    <!-- Stat 1: Total Active Members -->
                    <div class="stat-card">
                        <div class="d-flex align-items-center">
                            <div class="p-3 bg-success rounded-circle me-3">
                                <i class="fa-solid fa-users fa-2x text-white"></i>
                            </div>
                            <div>
                                <span class="text-white-50 small fw-bold text-uppercase">Membru Ativu Rejistadu</span>
                                <h2 class="fw-bold mb-0 text-white">{{ number_format($totalMembers) }}+</h2>
                                <small class="text-warning"><i class="fa-solid fa-circle-check"></i> Dadus real-time husi base de dadus</small>
                            </div>
                        </div>
                    </div>

                    <!-- Stat 2: Total Savings Portfolio -->
                    <div class="stat-card">
                        <div class="d-flex align-items-center">
                            <div class="p-3 bg-warning rounded-circle me-3 text-dark">
                                <i class="fa-solid fa-piggy-bank fa-2x"></i>
                            </div>
                            <div>
                                <span class="text-white-50 small fw-bold text-uppercase">Total Poupança Membru ($ USD)</span>
                                <h2 class="fw-bold mb-0 text-white">${{ number_format((float)$totalSavings, 2) }}</h2>
                                <small class="text-warning"><i class="fa-solid fa-vault"></i> Protejidu & jera funan atrativu</small>
                            </div>
                        </div>
                    </div>

                    <!-- Stat 3: Operational Branches -->
                    <div class="stat-card">
                        <div class="d-flex align-items-center">
                            <div class="p-3 bg-info rounded-circle me-3 text-white">
                                <i class="fa-solid fa-building-columns fa-2x"></i>
                            </div>
                            <div>
                                <span class="text-white-50 small fw-bold text-uppercase">Sukursál Operasionál</span>
                                <h2 class="fw-bold mb-0 text-white">{{ $totalBranches }} Sukursál</h2>
                                <small class="text-warning"><i class="fa-solid fa-map-location-dot"></i> Sede Dili, Baucau & Ermera</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About & Vision Section -->
<section class="py-5" id="about">
    <div class="container py-4">
        <div class="text-center mb-5">
            <span class="badge bg-emerald-light text-emerald px-3 py-2 rounded-pill fw-bold mb-2">Kona-ba KSP</span>
            <h2 class="fw-bold section-title">Prinsípiu & Vizaun Kooperativa</h2>
        </div>

        <div class="row g-4 align-items-center">
            <div class="col-lg-6">
                <div class="p-4 rounded-4 bg-light h-100 border-start border-success border-4">
                    <h4 class="fw-bold text-emerald mb-3">
                        <i class="fa-solid fa-handshake me-2"></i> {{ $about->title ?? 'Kona-ba KSP Timor-Leste' }}
                    </h4>
                    <p class="text-muted leading-relaxed mb-3">
                        {{ $about->body ?? 'KSP Timor-Leste harii ho vizaun atu hametin sustentabilidade ekonómiku lokál iha Timor-Leste. Ami serví membru sira iha Sede Prinsipál Dili, Sukursál Baucau, no Sukursál Ermera ho jestaun profisionál no governansa di\'ak.' }}
                    </p>
                    <div class="row g-3 mt-2">
                        <div class="col-6">
                            <div class="p-2 border rounded bg-white">
                                <b class="text-emerald d-block"><i class="fa-solid fa-check-circle me-1"></i> Moeda $ USD</b>
                                <small class="text-muted">Estabilidade finanseiru</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-2 border rounded bg-white">
                                <b class="text-emerald d-block"><i class="fa-solid fa-check-circle me-1"></i> Fahe SHU</b>
                                <small class="text-muted">Justu ba kada membru</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="p-4 rounded-4 bg-light h-100 border-start border-primary border-4">
                    <h4 class="fw-bold text-primary mb-3">
                        <i class="fa-solid fa-compass me-2"></i> {{ $visionMission->title ?? 'Vizaun & Misaun Kooperativa' }}
                    </h4>
                    <p class="text-muted leading-relaxed mb-0" style="white-space: pre-line;">
                        {{ $visionMission->body ?? 'Sai Kooperativa Finanseira ne\'ebé sustentável, fiar-metin, no inovativu ba dezenvolvimentu sosio-ekonómiku povu Timor-Leste.' }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Interactive Credit Simulator Section -->
<section class="py-5 bg-light" id="simulator">
    <div class="container py-4">
        <div class="text-center mb-5">
            <span class="badge bg-emerald-light text-emerald px-3 py-2 rounded-pill fw-bold mb-2">Kalkuladór Interativu</span>
            <h2 class="fw-bold section-title">Simulador Kréditu & Jadwál Prestasaun</h2>
            <p class="text-muted">Hili produtu, montante, prazu, no métodu funan atu haree kedas estimativa prestasaun fulan-fulan.</p>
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
<section class="py-5 bg-light" id="map">
    <div class="container py-4">
        <div class="text-center mb-5">
            <span class="badge bg-emerald-light text-emerald px-3 py-2 rounded-pill fw-bold mb-2">Rede Servisu</span>
            <h2 class="fw-bold section-title">Sukursál Sira & Mapa Interativu</h2>
            <p class="text-muted">Vizita ami-nia Sede Prinsipál iha Dili ka sukursál sira iha Baucau no Ermera ho kontaktu WhatsApp direta.</p>
        </div>

        <div class="row g-4 mb-4">
            @foreach($branches as $branch)
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-emerald px-3 py-1 rounded-pill">{{ $branch->code }}</span>
                            <span class="text-muted small"><i class="fa-solid fa-city me-1"></i> {{ $branch->municipality }}</span>
                        </div>
                        <h5 class="fw-bold text-dark mb-2">{{ $branch->name }}</h5>
                        <p class="text-muted small mb-3">
                            <i class="fa-solid fa-location-dot text-danger me-1"></i> {{ $branch->address }}
                        </p>
                        <p class="text-muted small mb-3">
                            <i class="fa-solid fa-user-tie text-primary me-1"></i> Gerente: <b>{{ $branch->manager_name ?? '-' }}</b>
                        </p>

                        @php
                            $cleanPhone = preg_replace('/[^0-9]/', '', $branch->phone);
                            $waMessage = urlencode("Olá KSP Timor-Leste {$branch->name}, ha'u hakarak husu informasaun kona-ba poupança no kréditu.");
                        @endphp
                        <div class="mt-auto pt-2">
                            <a href="https://wa.me/{{ $cleanPhone }}?text={{ $waMessage }}" target="_blank" class="btn btn-success rounded-pill w-100 fw-bold">
                                <i class="fa-brands fa-whatsapp fa-lg me-1"></i> Kontaktu WhatsApp
                            </a>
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
            <span class="badge bg-emerald-light text-emerald px-3 py-2 rounded-pill fw-bold mb-2">Notísia & Artiklu</span>
            <h2 class="fw-bold section-title">Notísia & Edukasaun Kooperativa</h2>
            <p class="text-muted">Aprende lójika finanseiru, jestaun poupança, no akompanha dezenvolvimentu KSP Timor-Leste.</p>
        </div>

        <div class="row g-4">
            @forelse($news as $art)
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100 bg-white overflow-hidden">
                        <div class="bg-emerald p-4 text-white text-center">
                            <i class="fa-solid fa-newspaper fa-3x opacity-75"></i>
                        </div>
                        <div class="card-body p-4 d-flex flex-column">
                            <small class="text-muted mb-2"><i class="fa-solid fa-calendar-day me-1"></i> {{ $art->created_at->format('d M Y') }}</small>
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
@endsection

@push('scripts')
<script>
// Timor-Leste Regions Cascade Data
function initFrontendRegions() {
    const muniSelect = document.getElementById('reg-muni');
    if (!muniSelect) return;

    fetch('/api/regions/municipalities')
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

    fetch(`/api/regions/posts/${munId}`)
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

    fetch(`/api/regions/sucos/${postId}`)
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

    fetch(`/api/regions/aldeias/${sucoId}`)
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
function initLeafletMap() {
    const mapContainer = document.getElementById('branch-map');
    if (!mapContainer) return;

    // Center map on Timor-Leste
    const map = L.map('branch-map').setView([-8.65, 125.80], 9);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors | KSP Timor-Leste'
    }).addTo(map);

    const branchesData = [
        {
            name: "Sede Prinsipál Dili",
            code: "DIL-01",
            address: "Av. Nicolau Lobato, Comoro, Dili",
            phone: "+670 77234567",
            manager: "Mario da Costa Gusmão",
            lat: -8.5568600,
            lng: 125.5603100,
            isHead: true
        },
        {
            name: "Sukursál Baucau",
            code: "BAU-01",
            address: "Rúa Vila Nova, Baucau Kota",
            phone: "+670 77345678",
            manager: "Maria de Fátima dos Santos",
            lat: -8.4632000,
            lng: 126.4526000,
            isHead: false
        },
        {
            name: "Sukursál Ermera",
            code: "ERM-01",
            address: "Gleno Vila, Ermera",
            phone: "+670 77456789",
            manager: "Antonio Pereira Soares",
            lat: -8.7231000,
            lng: 125.4332000,
            isHead: false
        }
    ];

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

        const marker = L.marker([b.lat, b.lng]).addTo(map);
        marker.bindPopup(popupContent);
        if (b.isHead) {
            marker.openPopup();
        }
    });
}

document.addEventListener('DOMContentLoaded', function() {
    initFrontendRegions();
    onProductChange();
    initLeafletMap();
});
</script>
@endpush
