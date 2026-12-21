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

    @include('partials.pwa-head')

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
            --ksp-emerald-dark: #022c22;
            --ksp-emerald-deep: #064e3b;
            --ksp-emerald: #047857;
            --ksp-emerald-hover: #065f46;
            --ksp-light-emerald: #ecfdf5;
            --ksp-accent: #10b981;
            --ksp-teal: #0d9488;
            --ksp-gold: #f59e0b;
            --ksp-gold-light: #fde047;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #ffffff;
            color: #0f172a;
            scroll-behavior: smooth;
            overflow-x: hidden;
        }
        .text-emerald { color: var(--ksp-emerald) !important; }
        .bg-emerald { background-color: var(--ksp-emerald) !important; color: #ffffff; }
        .bg-emerald-light { background-color: var(--ksp-light-emerald) !important; }
        .tabular-nums { font-variant-numeric: tabular-nums; }

        /* Buttons */
        .btn-emerald {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            border: none;
            color: #ffffff;
            font-weight: 700;
            transition: all 0.22s ease;
        }
        .btn-emerald:hover {
            background: linear-gradient(135deg, #047857 0%, #065f46 100%);
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 10px 22px -6px rgba(4, 120, 87, 0.45);
        }
        .btn-outline-emerald {
            border: 1.5px solid var(--ksp-emerald);
            color: var(--ksp-emerald);
            font-weight: 700;
            transition: all 0.22s ease;
        }
        .btn-outline-emerald:hover {
            background-color: var(--ksp-emerald);
            color: #ffffff;
            transform: translateY(-1px);
        }
        .btn-gold {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            border: none;
            color: #0f172a;
            font-weight: 800;
            transition: all 0.22s ease;
        }
        .btn-gold:hover {
            background: linear-gradient(135deg, #fcd34d 0%, #f59e0b 100%);
            color: #0f172a;
            transform: translateY(-2px);
            box-shadow: 0 12px 26px -6px rgba(245, 158, 11, 0.55);
        }

        /* Glass Navbar */
        .navbar-frontend {
            background-color: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(15, 23, 42, 0.06);
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
            padding: 0.7rem 0;
        }
        .navbar-frontend .nav-link {
            color: #334155;
            font-weight: 600;
            font-size: 0.9rem;
            padding: 0.45rem 0.72rem !important;
            border-radius: 999px;
            white-space: nowrap;
            transition: all 0.2s ease;
        }
        .navbar-frontend .nav-link:hover {
            color: var(--ksp-emerald);
            background-color: var(--ksp-light-emerald);
        }

        /* Hero Section */
        .hero-section {
            background: radial-gradient(circle at 85% 20%, rgba(16, 185, 129, 0.32) 0%, transparent 45%),
                        radial-gradient(circle at 12% 80%, rgba(253, 224, 71, 0.14) 0%, transparent 40%),
                        linear-gradient(135deg, #022c22 0%, #064e3b 45%, #047857 82%, #0d9488 100%);
            color: #ffffff;
            position: relative;
            overflow: hidden;
            padding: 92px 0 110px 0;
        }
        #hero-particles {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
            pointer-events: none;
        }
        .hero-content {
            position: relative;
            z-index: 2;
        }
        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(253, 224, 71, 0.45);
            backdrop-filter: blur(8px);
            color: #fef08a;
            padding: 0.45rem 1.1rem;
            border-radius: 999px;
            font-size: 0.82rem;
            font-weight: 700;
            letter-spacing: 0.01em;
        }
        .hero-title {
            font-size: clamp(2.15rem, 4.2vw, 3.35rem);
            font-weight: 800;
            line-height: 1.14;
            letter-spacing: -0.025em;
        }
        .hero-wave {
            position: absolute;
            bottom: -1px;
            left: 0;
            width: 100%;
            z-index: 2;
            line-height: 0;
        }
        .stat-card {
            background: rgba(255, 255, 255, 0.11);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, 0.22);
            border-radius: 18px;
            padding: 20px 22px;
            color: #ffffff;
            transition: transform 0.28s ease, background 0.28s ease, box-shadow 0.28s ease;
            box-shadow: 0 12px 30px -10px rgba(0, 0, 0, 0.25);
        }
        .stat-card:hover {
            transform: translateY(-4px) scale(1.01);
            background: rgba(255, 255, 255, 0.17);
            box-shadow: 0 20px 38px -12px rgba(0, 0, 0, 0.32);
        }
        .stat-icon-circle {
            width: 58px;
            height: 58px;
            border-radius: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 10px 20px -6px rgba(0, 0, 0, 0.3);
        }
        .hero-trust-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            font-size: 0.82rem;
            color: rgba(236, 253, 245, 0.9);
            font-weight: 600;
        }

        /* Section Titles */
        .section-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            background: #ecfdf5;
            color: #047857;
            border: 1px solid rgba(16, 185, 129, 0.25);
            padding: 0.38rem 1rem;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }
        .section-title {
            position: relative;
            margin-bottom: 36px;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: #0f172a;
        }
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -12px;
            left: 50%;
            transform: translateX(-50%);
            width: 68px;
            height: 4px;
            background: linear-gradient(90deg, #10b981, #047857);
            border-radius: 999px;
        }

        /* Modern Cards */
        .feature-card {
            border: 1px solid rgba(15, 23, 42, 0.07);
            border-radius: 20px;
            background: #ffffff;
            box-shadow: 0 10px 30px -10px rgba(15, 23, 42, 0.07);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            overflow: hidden;
            position: relative;
        }
        .feature-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 40px -12px rgba(15, 23, 42, 0.12);
        }
        .calculator-card {
            border: 1px solid rgba(15, 23, 42, 0.07);
            border-radius: 22px;
            box-shadow: 0 18px 42px -14px rgba(15, 23, 42, 0.09);
            background: #ffffff;
        }
        .section-soft-bg {
            background: linear-gradient(180deg, #f8fafc 0%, #ecfdf5 100%);
        }
        .step-badge {
            width: 30px;
            height: 30px;
            border-radius: 10px;
            background: linear-gradient(135deg, #10b981, #047857);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            font-weight: 800;
            margin-right: 0.6rem;
        }
        .form-control:focus, .form-select:focus {
            border-color: #10b981;
            box-shadow: 0 0 0 0.2rem rgba(16, 185, 129, 0.18);
        }
        .form-range::-webkit-slider-thumb {
            background: #047857;
        }
        .branch-card {
            border: 1px solid rgba(15, 23, 42, 0.07);
            border-radius: 16px;
            background: #ffffff;
            transition: all 0.22s ease;
            cursor: pointer;
        }
        .branch-card:hover {
            transform: translateY(-4px);
            border-color: rgba(16, 185, 129, 0.45);
            box-shadow: 0 16px 32px -10px rgba(4, 120, 87, 0.16) !important;
        }
        .news-card img {
            transition: transform 0.4s ease;
        }
        .news-card:hover img {
            transform: scale(1.06);
        }
        #branch-map {
            height: 480px;
            border-radius: 20px;
            box-shadow: 0 18px 36px -12px rgba(15, 23, 42, 0.14);
            border: 3px solid #ffffff;
            z-index: 1;
        }
        .footer-modern {
            background: linear-gradient(135deg, #022c22 0%, #0f172a 100%);
            color: #ffffff;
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
                <img src="{{ app_logo_url() }}" alt="Logo" class="rounded-circle me-2 bg-white p-1 shadow-sm border" style="width: 46px; height: 46px; object-fit: contain;">
            @else
                <div class="bg-emerald p-2 rounded-circle me-2 d-flex align-items-center justify-content-center shadow-sm" style="width: 44px; height: 44px;">
                    <i class="fa-solid fa-hand-holding-dollar text-warning"></i>
                </div>
            @endif
            <div>
                <span class="fw-extrabold tracking-tight text-emerald h5 mb-0 d-block" style="font-weight: 800;">{{ \App\Models\AppSetting::get('coop_name', 'KSP TIMOR-LESTE') }}</span>
                <small class="text-muted" style="font-size: 11px;">Poupança & Kréditu Multi-Sektroral</small>
            </div>
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#frontendNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="frontendNav">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-1">
                <li class="nav-item"><a class="nav-link" href="#hero">Inísiu</a></li>
                <li class="nav-item"><a class="nav-link" href="#about">Kona-ba Ami</a></li>
                <li class="nav-item"><a class="nav-link" href="#cda">CDA &amp; Grupu</a></li>
                <li class="nav-item"><a class="nav-link" href="#simulator">Simulador</a></li>
                <li class="nav-item"><a class="nav-link" href="#register">Rejistu Online</a></li>
                <li class="nav-item"><a class="nav-link" href="#map">Sukursál & Mapa</a></li>
                <li class="nav-item"><a class="nav-link" href="#client-care">Client Care</a></li>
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
<footer class="footer-modern pt-5 pb-4">
    <div class="container">
        <div class="row g-4 mb-4">
            <div class="col-lg-4">
                <div class="d-flex align-items-center mb-3">
                    @if(app_logo_url())
                        <img src="{{ app_logo_url() }}" alt="Logo" class="rounded-circle me-2 bg-white p-1" style="width: 40px; height: 40px; object-fit: contain;">
                    @endif
                    <h5 class="fw-bold text-white mb-0">
                        {{ \App\Models\AppSetting::get('coop_name', 'KSP Timor-Leste') }}
                    </h5>
                </div>
                <p class="text-white-50 small mb-3">
                    Kooperativa Poupança no Kréditu Multi-Sukursál ne'ebé harii hodi haforsa sustentabilidade ekonómiku no kbiit finanseiru povu Timor-Leste ho moeda ofisiál Dólar Amerikanu ($ USD).
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <span class="badge rounded-pill px-3 py-2" style="background: rgba(16, 185, 129, 0.18); color: #a7f3d0;"><i class="fa-solid fa-shield-halved me-1"></i> Seguru</span>
                    <span class="badge rounded-pill px-3 py-2" style="background: rgba(16, 185, 129, 0.18); color: #a7f3d0;"><i class="fa-solid fa-building-columns me-1"></i> 14 Munisípiu</span>
                    <span class="badge rounded-pill px-3 py-2" style="background: rgba(245, 158, 11, 0.2); color: #fde68a;"><i class="fa-solid fa-handshake me-1"></i> SHU Justu</span>
                </div>
            </div>

            <div class="col-lg-4">
                <h6 class="fw-bold text-uppercase mb-3" style="letter-spacing: 0.05em; color: #a7f3d0;">Rede Sukursál Timor-Leste</h6>
                <ul class="list-unstyled text-white-50 small mb-0">
                    <li class="mb-2">
                        <i class="fa-solid fa-map-pin text-warning me-2"></i>
                        <b class="text-white">Sede Dili:</b> Av. Nicolau Lobato, Comoro, Dili (+670 77234567)
                    </li>
                    <li class="mb-2">
                        <i class="fa-solid fa-map-pin text-warning me-2"></i>
                        <b class="text-white">Sukursál Rejionál:</b> Baucau, Ermera, Bobonaro, Lautém, Liquiçá, Manufahi, Manatuto, Ainaro, Aileu, Covalima, Viqueque, RAEOA & Atauro.
                    </li>
                </ul>
            </div>

            @php
                $footerClientCares = collect();
                $primaryClientCare = null;
                try {
                    if (\Illuminate\Support\Facades\Schema::hasTable('client_cares')) {
                        $footerClientCares = \App\Models\ClientCare::where('is_active', true)
                            ->orderByDesc('is_primary')
                            ->orderBy('sort_order')
                            ->orderBy('id')
                            ->get();
                        $primaryClientCare = $footerClientCares->firstWhere('is_primary', true) ?? $footerClientCares->first();
                    }
                } catch (\Throwable $e) {
                    $footerClientCares = collect();
                }
            @endphp

            <div class="col-lg-4">
                <h6 class="fw-bold text-uppercase mb-3" style="letter-spacing: 0.05em; color: #a7f3d0;">Kontaktu &amp; Client Care</h6>
                <p class="text-white-50 small mb-2">
                    <i class="fa-solid fa-envelope text-success me-2"></i>
                    <a href="mailto:{{ $primaryClientCare?->email ?? \App\Models\AppSetting::get('coop_email', 'info@koperativa.tl') }}" class="text-white-50 text-decoration-none">
                        {{ $primaryClientCare?->email ?? \App\Models\AppSetting::get('coop_email', 'info@koperativa.tl') }}
                    </a>
                </p>
                <p class="text-white-50 small mb-2">
                    @if($primaryClientCare)
                        <a href="{{ $primaryClientCare->whatsapp_url }}" target="_blank" rel="noopener" class="text-white text-decoration-none fw-semibold">
                            <i class="fa-brands fa-whatsapp text-success me-2 fa-lg"></i> {{ $primaryClientCare->whatsapp_number }} ({{ $primaryClientCare->name }})
                        </a>
                    @else
                        <a href="https://wa.me/67077234567" target="_blank" rel="noopener" class="text-white text-decoration-none fw-semibold">
                            <i class="fa-brands fa-whatsapp text-success me-2 fa-lg"></i> +670 77234567 (Atendimentu Kliente)
                        </a>
                    @endif
                </p>
                <p class="text-white-50 small mb-0">
                    <i class="fa-solid fa-clock text-success me-2"></i> {{ $primaryClientCare?->operating_hours ?? 'Segunda - Sexta: 08:00 - 17:00 OTL' }}
                </p>
            </div>
        </div>

        <hr style="border-color: rgba(255,255,255,0.12);">

        <div class="row align-items-center small text-white-50">
            <div class="col-md-6 text-center text-md-start">
                Direitu Rezervadu &copy; {{ date('Y') }} <b class="text-white">KSP Timor-Leste</b>.
            </div>
            <div class="col-md-6 text-center text-md-end mt-2 mt-md-0">
                Moeda Padraun: <b class="text-white">USD ($)</b> | Sistema Koperativa Desenhu husi: <b class="text-warning">GATD</b>
            </div>
        </div>
    </div>
</footer>

<!-- Bootstrap 5.3 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Leaflet.js JS for Interactive Map -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<!-- Particles.js for Hero Background -->
<script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>

@stack('scripts')
@if(isset($footerClientCares) && $footerClientCares->isNotEmpty())
<!-- Floating Client Care / WhatsApp Widget -->
<div id="client-care-widget" style="position: fixed; bottom: 20px; right: 20px; z-index: 9998;">
    <div id="client-care-panel" style="display: none; width: 320px; max-width: calc(100vw - 32px); background: #ffffff; border-radius: 18px; box-shadow: 0 20px 50px rgba(2, 44, 34, 0.28); border: 1px solid rgba(4, 120, 87, 0.16); overflow: hidden; margin-bottom: 12px;">
        <div style="background: linear-gradient(135deg, #064e3b, #047857); color: #fff; padding: 14px 16px; display: flex; align-items: center; justify-content: space-between;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <div style="width: 36px; height: 36px; border-radius: 50%; background: rgba(255,255,255,0.18); display: flex; align-items: center; justify-content: center;">
                    <i class="fa-solid fa-headset"></i>
                </div>
                <div>
                    <div style="font-weight: 800; font-size: 14px; line-height: 1.2;">Client Care KSP-TL</div>
                    <div style="font-size: 11px; color: #d1fae5;">Atendimentu Kliente WhatsApp</div>
                </div>
            </div>
            <button type="button" onclick="toggleClientCarePanel()" aria-label="Taka" style="background: transparent; border: none; color: #fff; font-size: 20px; line-height: 1; cursor: pointer;">&times;</button>
        </div>
        <div style="padding: 12px; max-height: 300px; overflow-y: auto;">
            @foreach($footerClientCares as $cc)
                <a href="{{ $cc->whatsapp_url }}" target="_blank" rel="noopener" style="display: flex; align-items: center; gap: 10px; padding: 10px; border-radius: 12px; text-decoration: none; color: #0f172a; border: 1px solid #e2e8f0; margin-bottom: 8px; transition: background 0.15s;" onmouseover="this.style.background='#ecfdf5'" onmouseout="this.style.background='#ffffff'">
                    <div style="width: 36px; height: 36px; border-radius: 50%; background: #22c55e; color: #fff; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <i class="fa-brands fa-whatsapp fa-lg"></i>
                    </div>
                    <div style="min-width: 0; flex: 1;">
                        <div style="font-weight: 700; font-size: 13px; line-height: 1.2;">{{ $cc->name }}</div>
                        <div style="font-size: 11px; color: #64748b;">{{ $cc->whatsapp_number }}</div>
                    </div>
                    <i class="fa-solid fa-chevron-right" style="color: #94a3b8; font-size: 11px;"></i>
                </a>
            @endforeach
            <a href="{{ route('home') }}#client-care" onclick="toggleClientCarePanel()" style="display: block; text-align: center; font-size: 12px; font-weight: 700; color: #047857; padding: 6px; text-decoration: none;">
                <i class="fa-solid fa-paper-plane me-1"></i> Haruka Mensajen / Reklamasaun
            </a>
        </div>
    </div>

    <button type="button" onclick="toggleClientCarePanel()" class="btn rounded-pill shadow-lg d-flex align-items-center gap-2 ms-auto" style="background: linear-gradient(135deg, #22c55e, #047857); color: #ffffff; font-weight: 800; padding: 12px 18px; border: 2px solid #ffffff;">
        <i class="fa-brands fa-whatsapp fa-lg"></i>
        <span>Client Care</span>
    </button>
</div>
<script>
function toggleClientCarePanel() {
    const p = document.getElementById('client-care-panel');
    if (!p) return;
    p.style.display = (p.style.display === 'none' || !p.style.display) ? 'block' : 'none';
}
</script>
@endif
@include('partials.pwa-scripts')
</body>
</html>
