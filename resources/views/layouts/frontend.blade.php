<!DOCTYPE html>
<html lang="tet">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', \App\Models\AppSetting::get('coop_name', 'KSP Timor-Leste')) - Kooperativa Poupança no Kréditu Multi-Sukursál</title>

    @if(app_favicon_url())
        <link rel="icon" href="{{ app_favicon_url() }}">
    @else
        <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    @endif

    <!-- Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Google Font: Plus Jakarta Sans -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Leaflet.js CSS for Interactive Map -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <style>
        :root {
            --ksp-emerald: #047857;
            --ksp-emerald-hover: #065f46;
            --ksp-light-emerald: #ecfdf5;
            --ksp-accent: #10B981;
            --ksp-gold: #f59e0b;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #ffffff;
            color: #1e293b;
            scroll-behavior: smooth;
        }
        .text-emerald {
            color: var(--ksp-emerald) !important;
        }
        .bg-emerald {
            background-color: var(--ksp-emerald) !important;
            color: #ffffff;
        }
        .bg-emerald-light {
            background-color: var(--ksp-light-emerald) !important;
        }
        .btn-emerald {
            background-color: var(--ksp-emerald);
            border-color: var(--ksp-emerald);
            color: #ffffff;
            font-weight: 600;
        }
        .btn-emerald:hover {
            background-color: var(--ksp-emerald-hover);
            border-color: var(--ksp-emerald-hover);
            color: #ffffff;
        }
        .btn-outline-emerald {
            border-color: var(--ksp-emerald);
            color: var(--ksp-emerald);
            font-weight: 600;
        }
        .btn-outline-emerald:hover {
            background-color: var(--ksp-emerald);
            color: #ffffff;
        }
        .navbar-frontend {
            background-color: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(8px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        .hero-section {
            background: linear-gradient(135deg, #064e3b 0%, #047857 60%, #10b981 100%);
            color: #ffffff;
            position: relative;
            overflow: hidden;
            padding: 90px 0 70px 0;
        }
        .stat-card {
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 16px;
            padding: 24px;
            color: #ffffff;
            transition: transform 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.18);
        }
        #branch-map {
            height: 480px;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.08);
            z-index: 1;
        }
        .section-title {
            position: relative;
            margin-bottom: 40px;
        }
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -12px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 4px;
            background-color: var(--ksp-accent);
            border-radius: 2px;
        }
        .section-title-left::after {
            left: 0;
            transform: none;
        }
        .calculator-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.06);
            background: #ffffff;
        }
    </style>
    @stack('styles')
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light navbar-frontend sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
            @if(app_logo_url())
                <img src="{{ app_logo_url() }}" alt="Logo" class="rounded-circle me-2 bg-white p-1 shadow-sm border" style="width: 44px; height: 44px; object-fit: contain;">
            @else
                <div class="bg-emerald p-2 rounded-circle me-2 d-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
                    <i class="fa-solid fa-hand-holding-dollar text-warning"></i>
                </div>
            @endif
            <div>
                <span class="fw-bold tracking-tight text-emerald h5 mb-0 d-block">{{ \App\Models\AppSetting::get('coop_name', 'KSP TIMOR-LESTE') }}</span>
                <small class="text-muted" style="font-size: 11px;">Poupança & Kréditu Multi-Sukursál</small>
            </div>
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#frontendNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="frontendNav">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0 fw-medium">
                <li class="nav-item"><a class="nav-link" href="#hero">Inísiu</a></li>
                <li class="nav-item"><a class="nav-link" href="#about">Kona-ba Ami</a></li>
                <li class="nav-item"><a class="nav-link" href="#simulator">Simulador Kréditu</a></li>
                <li class="nav-item"><a class="nav-link" href="#register">Rejistu Online</a></li>
                <li class="nav-item"><a class="nav-link" href="#map">Sukursál & Mapa</a></li>
                <li class="nav-item"><a class="nav-link" href="#news">Notísia</a></li>
            </ul>

            <div class="d-flex align-items-center gap-2">
                @auth
                    @if(Auth::user()->hasRole('member'))
                        <a href="{{ route('member.dashboard') }}" class="btn btn-emerald rounded-pill px-4">
                            <i class="fa-solid fa-user-circle me-1"></i> Portal Membru
                        </a>
                    @else
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-emerald rounded-pill px-4">
                            <i class="fa-solid fa-gauge-high me-1"></i> Painel Staff
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-emerald rounded-pill px-4">
                        <i class="fa-solid fa-right-to-bracket me-1"></i> Login
                    </a>
                    <a href="#register" class="btn btn-emerald rounded-pill px-4 shadow-sm">
                        <i class="fa-solid fa-user-plus me-1"></i> Sai Membru
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>

@yield('content')

<!-- Footer -->
<footer class="bg-dark text-white pt-5 pb-3">
    <div class="container">
        <div class="row g-4 mb-4">
            <div class="col-lg-4">
                <h5 class="fw-bold text-success mb-3">
                    <i class="fa-solid fa-hand-holding-dollar me-2"></i> KSP Timor-Leste
                </h5>
                <p class="text-white-50 small">
                    Kooperativa Poupança no Kréditu Multi-Sukursál ne'ebé harii hodi haforsa sustentabilidade ekonómiku no kbiit finanseiru povu Timor-Leste ho moeda ofisiál Dólar Amerikanu ($ USD).
                </p>
                <div class="d-flex gap-2 text-white-50">
                    <span class="badge bg-secondary p-2"><i class="fa-solid fa-shield-halved me-1"></i> Seguru</span>
                    <span class="badge bg-secondary p-2"><i class="fa-solid fa-building-columns me-1"></i> Multi-Sukursál</span>
                    <span class="badge bg-secondary p-2"><i class="fa-solid fa-handshake me-1"></i> SHU Justu</span>
                </div>
            </div>

            <div class="col-lg-4">
                <h5 class="fw-bold mb-3">Sukursál Sira iha Timor-Leste</h5>
                <ul class="list-unstyled text-white-50 small mb-0">
                    <li class="mb-2">
                        <i class="fa-solid fa-map-pin text-warning me-2"></i>
                        <b>Sede Dili:</b> Av. Nicolau Lobato, Comoro, Dili (+670 77234567)
                    </li>
                    <li class="mb-2">
                        <i class="fa-solid fa-map-pin text-warning me-2"></i>
                        <b>Sukursál Baucau:</b> Rúa Vila Nova, Baucau Kota (+670 77345678)
                    </li>
                    <li class="mb-2">
                        <i class="fa-solid fa-map-pin text-warning me-2"></i>
                        <b>Sukursál Ermera:</b> Gleno Vila, Ermera (+670 77456789)
                    </li>
                </ul>
            </div>

            <div class="col-lg-4">
                <h5 class="fw-bold mb-3">Kontaktu & Informasaun</h5>
                <p class="text-white-50 small mb-2">
                    <i class="fa-solid fa-envelope text-success me-2"></i> info@koperativa.tl
                </p>
                <p class="text-white-50 small mb-2">
                    <i class="fa-brands fa-whatsapp text-success me-2"></i> +670 77234567 (Atendimentu Kliente)
                </p>
                <p class="text-white-50 small mb-0">
                    <i class="fa-solid fa-clock text-success me-2"></i> Segunda - Sexta: 08:00 - 17:00 OTL
                </p>
            </div>
        </div>

        <hr class="border-secondary">

        <div class="row align-items-center small text-white-50">
            <div class="col-md-6 text-center text-md-start">
                &copy; {{ date('Y') }} <b>KSP Timor-Leste</b>. Direitu hotu protejidu.
            </div>
            <div class="col-md-6 text-center text-md-end mt-2 mt-md-0">
                Moeda Padraun: <b>USD ($)</b> | Laravel 12 & AdminLTE Architecture
            </div>
        </div>
    </div>
</footer>

<!-- Bootstrap 5.3 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Leaflet.js JS for Interactive Map -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

@stack('scripts')
</body>
</html>
