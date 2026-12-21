<!DOCTYPE html>
<html lang="tet">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Portal Membru') - {{ \App\Models\AppSetting::get('coop_name', 'KSP Timor-Leste') }}</title>

    @if(app_favicon_url())
        <link rel="icon" href="{{ app_favicon_url() }}">
    @else
        <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    @endif

    @include('partials.pwa-head')

    <!-- Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Google Font: Plus Jakarta Sans -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --ksp-emerald: #047857;
            --ksp-emerald-hover: #065f46;
            --ksp-light-emerald: #ecfdf5;
            --ksp-accent: #10b981;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
        }
        .navbar-ksp {
            background-color: #064e3b;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        .text-emerald {
            color: var(--ksp-emerald) !important;
        }
        .bg-emerald {
            background-color: var(--ksp-emerald) !important;
            color: #ffffff;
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
        .card-saving {
            border: none;
            border-radius: 12px;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .card-saving:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.06);
        }
    </style>
    @stack('styles')
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-ksp sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="{{ route('member.dashboard') }}">
            @if(app_logo_url())
                <img src="{{ app_logo_url() }}" alt="Logo" class="rounded-circle me-2 bg-white p-1" style="width: 38px; height: 38px; object-fit: contain;">
            @else
                <i class="fa-solid fa-hand-holding-dollar fa-xl text-warning me-2"></i>
            @endif
            <span class="fw-bold tracking-wide">{{ \App\Models\AppSetting::get('coop_name', 'KSP TIMOR-LESTE') }}</span>
            <span class="badge bg-success ms-2 small">Portal Membru</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#memberNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="memberNavbar">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-3">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('member.dashboard') ? 'active fw-bold text-warning' : '' }}" href="{{ route('member.dashboard') }}">
                        <i class="fa-solid fa-gauge-high me-1"></i> Painel Prinsipál
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('member.loans*') ? 'active fw-bold text-warning' : '' }}" href="{{ route('member.loans') }}">
                        <i class="fa-solid fa-file-invoice-dollar me-1"></i> Kréditu Ha'u-nian
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('member.apply_loan') ? 'active fw-bold text-warning' : '' }}" href="{{ route('member.apply_loan') }}">
                        <i class="fa-solid fa-hand-holding-hand me-1"></i> Husu Kréditu Foun
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('member.shu') ? 'active fw-bold text-warning' : '' }}" href="{{ route('member.shu') }}">
                        <i class="fa-solid fa-gift me-1"></i> Alokasaun SHU
                    </a>
                </li>
            </ul>

            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item me-3 text-white-50 small d-none d-lg-block">
                    <i class="fa-solid fa-user-check text-success me-1"></i> {{ Auth::user()->name }}
                </li>
                <li class="nav-item">
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-light rounded-pill px-3">
                            <i class="fa-solid fa-arrow-right-from-bracket me-1"></i> Sai (Logout)
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Main Container -->
<main class="py-4">
    <div class="container">
        <!-- Flash Messages -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                <i class="fa-solid fa-triangle-exclamation me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('content')
    </div>
</main>

<!-- Footer -->
<footer class="bg-white border-top py-3 mt-5">
    <div class="container text-center text-muted small">
        <p class="mb-0">&copy; {{ date('Y') }} <b>KSP Timor-Leste</b>. Portal Self-Service Membru Kooperativa. Moeda: USD ($).</p>
    </div>
</footer>

<!-- Bootstrap 5.3 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
@include('partials.pwa-scripts')
</body>
</html>
