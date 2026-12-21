<!DOCTYPE html>
<html lang="tet">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Painel Prinsipál') - {{ \App\Models\AppSetting::get('coop_name', 'KSP Timor-Leste') }}</title>

    @if(app_favicon_url())
        <link rel="icon" href="{{ app_favicon_url() }}">
    @else
        <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    @endif

    @include('partials.pwa-head')

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- Theme style (AdminLTE v3.2) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap4.min.css">

    <style>
        :root {
            --ksp-emerald: #047857;
            --ksp-emerald-light: #10B981;
        }
        .bg-emerald {
            background-color: var(--ksp-emerald) !important;
            color: #ffffff !important;
        }
        .main-sidebar {
            background-color: #064e3b !important;
        }
        .brand-link {
            border-bottom: 1px solid rgba(255, 255, 255, 0.15) !important;
            background-color: #047857 !important;
        }
        .nav-sidebar .nav-item>.nav-link {
            display: flex;
            align-items: center;
            padding: 0.56rem 0.85rem;
            border-radius: 10px;
            margin-bottom: 2px;
            font-size: 0.89rem;
            line-height: 1.3;
            transition: background-color 0.18s ease, color 0.18s ease;
        }
        .nav-sidebar .nav-item>.nav-link .nav-icon {
            width: 22px;
            min-width: 22px;
            margin-right: 0.65rem !important;
            margin-left: 0 !important;
            text-align: center;
            font-size: 0.95rem;
            flex-shrink: 0;
        }
        .nav-sidebar .nav-item>.nav-link>p {
            flex: 1 1 auto;
            min-width: 0;
            margin: 0;
            padding-right: 1.25rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .nav-sidebar .nav-item>.nav-link .right {
            position: absolute;
            right: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            margin: 0 !important;
        }
        .nav-sidebar .nav-header {
            padding: 0.9rem 0.85rem 0.35rem !important;
            font-size: 0.71rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            color: rgba(167, 243, 208, 0.78) !important;
            text-transform: uppercase;
        }
        .nav-sidebar .nav-treeview .nav-link {
            padding-left: 1.55rem;
            font-size: 0.85rem;
        }
        .nav-sidebar .nav-treeview .nav-link .nav-icon {
            font-size: 0.65rem;
        }
        .nav-sidebar .nav-item>.nav-link.active {
            background-color: var(--ksp-emerald-light) !important;
            color: #ffffff !important;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }
        .btn-emerald {
            background-color: var(--ksp-emerald);
            border-color: var(--ksp-emerald);
            color: #ffffff;
        }
        .btn-emerald:hover {
            background-color: #065f46;
            color: #ffffff;
        }
        .badge-orange {
            background-color: #f97316;
        }
    </style>
    @stack('styles')
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light border-bottom">
        <!-- Left navbar links -->
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
            </li>
            <li class="nav-item d-none d-sm-inline-block">
                <a href="{{ route('home') }}" target="_blank" class="nav-link">
                    <i class="fas fa-globe text-success mr-1"></i> Haree Portal Públiku
                </a>
            </li>
        </ul>

        <!-- Right navbar links -->
        <ul class="navbar-nav ml-auto align-items-center">
            @php
                $user = Auth::user();
                $isSuperAdmin = method_exists($user, 'hasRole') && $user->hasRole('super_admin');
                $branches = \App\Models\Branch::where('is_active', true)->get();
                $activeBranchId = session('active_branch_id');
            @endphp

            <!-- Super Admin Branch Switcher Dropdown -->
            @if($isSuperAdmin)
                <li class="nav-item mr-3">
                    <form action="{{ route('admin.switch_branch') }}" method="POST" class="form-inline">
                        @csrf
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-emerald text-white">
                                    <i class="fas fa-code-branch mr-1"></i> Sukursál:
                                </span>
                            </div>
                            <select name="branch_id" class="form-control form-control-sm" onchange="this.form.submit()">
                                <option value="all" {{ empty($activeBranchId) || $activeBranchId === 'all' ? 'selected' : '' }}>
                                    🌐 Sukursál Hotu (Konsolidadu)
                                </option>
                                @foreach($branches as $b)
                                    <option value="{{ $b->id }}" {{ (string)$activeBranchId === (string)$b->id ? 'selected' : '' }}>
                                        📍 {{ $b->name }} ({{ $b->code }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </form>
                </li>
            @elseif($user->branch)
                <li class="nav-item mr-3 d-none d-sm-block">
                    <span class="badge badge-success p-2">
                        <i class="fas fa-building mr-1"></i> {{ $user->branch->name }}
                    </span>
                </li>
            @endif

            <!-- User Dropdown Menu -->
            <li class="nav-item dropdown user-menu">
                <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
                    <i class="fas fa-user-circle fa-lg text-emerald"></i>
                    <span class="d-none d-md-inline ml-1 font-weight-bold">{{ $user->name }}</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                    <li class="user-header bg-emerald">
                        <i class="fas fa-user-shield fa-3x text-white mb-2"></i>
                        <p class="font-weight-bold">
                            {{ $user->name }}
                            <small class="badge badge-warning text-dark mt-1">
                                {{ strtoupper(str_replace('_', ' ', $user->getRoleNames()->first() ?? 'Staff')) }}
                            </small>
                        </p>
                    </li>
                    <li class="user-footer">
                        <a href="{{ route('profile.edit') }}" class="btn btn-default btn-flat">Perfil</a>
                        <form method="POST" action="{{ route('logout') }}" class="d-inline float-right">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-flat">Sai (Logout)</button>
                        </form>
                    </li>
                </ul>
            </li>
        </ul>
    </nav>
    <!-- /.navbar -->

    <!-- Main Sidebar Container -->
    <aside class="main-sidebar sidebar-dark-success elevation-4">
        <!-- Brand Logo -->
        <a href="{{ route('admin.dashboard') }}" class="brand-link d-flex align-items-center">
            @if(app_logo_url())
                <img src="{{ app_logo_url() }}" alt="Logo" class="brand-image img-circle elevation-3 mr-2" style="max-height: 36px; max-width: 36px; object-fit: contain; background: white; padding: 2px;">
            @else
                <i class="fas fa-hand-holding-usd fa-2x brand-image ml-2 mr-2 text-white"></i>
            @endif
            <span class="brand-text font-weight-bold text-truncate" style="max-width: 170px;">{{ \App\Models\AppSetting::get('coop_name', 'KSP Timor-Leste') }}</span>
        </a>

        <!-- Sidebar -->
        <div class="sidebar">
            <!-- Sidebar Menu -->
            <nav class="mt-3">
                <ul class="nav nav-pills nav-sidebar flex-column nav-child-indent" data-widget="treeview" role="menu" data-accordion="false">
                    <li class="nav-item">
                        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>Painel Prinsipál</p>
                        </a>
                    </li>

                    <li class="nav-header">OPERASIONÁL FINANSEIRU</li>

                    <!-- Members -->
                    <li class="nav-item {{ request()->routeIs('admin.members.*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ request()->routeIs('admin.members.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-users"></i>
                            <p>
                                Jestaun Membru
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('admin.members.index') }}" class="nav-link {{ request()->routeIs('admin.members.index') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Lista Membru Hotu</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.members.create') }}" class="nav-link {{ request()->routeIs('admin.members.create') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Rejista Membru Foun</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Savings -->
                    <li class="nav-item {{ request()->routeIs('admin.savings.*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ request()->routeIs('admin.savings.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-piggy-bank"></i>
                            <p>
                                Poupança (Simpanan)
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('admin.savings.index') }}" class="nav-link {{ request()->routeIs('admin.savings.index') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Konta Poupança Sira</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.savings.deposit') }}" class="nav-link {{ request()->routeIs('admin.savings.deposit') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Depózitu (Setor Tunai)</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.savings.withdrawal') }}" class="nav-link {{ request()->routeIs('admin.savings.withdrawal') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Levantamentu (Tarik Tunai)</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.savings.term_deposit') }}" class="nav-link {{ request()->routeIs('admin.savings.term_deposit') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Loke Depózitu a Prazu</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Loans -->
                    <li class="nav-item {{ request()->routeIs('admin.loans.*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ request()->routeIs('admin.loans.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-hand-holding-usd"></i>
                            <p>
                                Kréditu & Finansiamentu
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('admin.loans.index') }}" class="nav-link {{ request()->routeIs('admin.loans.index') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Lista Proposta & Kréditu</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.loans.create') }}" class="nav-link {{ request()->routeIs('admin.loans.create') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Proposta Kréditu Foun</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Assets & Rentals -->
                    <li class="nav-item {{ request()->routeIs('admin.assets.*') || request()->routeIs('admin.rentals.*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ request()->routeIs('admin.assets.*') || request()->routeIs('admin.rentals.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-boxes"></i>
                            <p>
                                Aset & Aluguer (Rental)
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('admin.assets.index') }}" class="nav-link {{ request()->routeIs('admin.assets.index') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Aset Kooperativa</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.rentals.index') }}" class="nav-link {{ request()->routeIs('admin.rentals.index') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Fatura & Kontratu Aluga</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.rentals.create') }}" class="nav-link {{ request()->routeIs('admin.rentals.create') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Rejista Aluguer Foun</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="nav-header">KONTABILIDADE & ESTATUTU</li>

                    <!-- Accounting -->
                    <li class="nav-item {{ request()->routeIs('admin.accounting.*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ request()->routeIs('admin.accounting.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-book"></i>
                            <p>
                                Kontabilidade (COA)
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('admin.accounting.index') }}" class="nav-link {{ request()->routeIs('admin.accounting.index') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Plano de Kontas (COA)</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.accounting.journals') }}" class="nav-link {{ request()->routeIs('admin.accounting.journals') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Buku Jurnál Jerál</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.accounting.ledger') }}" class="nav-link {{ request()->routeIs('admin.accounting.ledger') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Buku Boot (Ledger)</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Financial & Operational Reports -->
                    <li class="nav-item {{ request()->routeIs('admin.reports.*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-file-invoice-dollar"></i>
                            <p>
                                Relatóriu Finanseiru
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('admin.reports.index') }}" class="nav-link {{ request()->routeIs('admin.reports.index') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Sentru Relatóriu Hotu</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.reports.balance_sheet') }}" class="nav-link {{ request()->routeIs('admin.reports.balance_sheet') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Balansu Jerál (Neraca)</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.reports.income_statement') }}" class="nav-link {{ request()->routeIs('admin.reports.income_statement') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Lukru & Lakon (Laba Rugi)</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.reports.cash_flow') }}" class="nav-link {{ request()->routeIs('admin.reports.cash_flow') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Fluksu Kaixa (Cash Flow)</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.reports.savings_recap') }}" class="nav-link {{ request()->routeIs('admin.reports.savings_recap') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Rekap Poupança</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.reports.loans_recap') }}" class="nav-link {{ request()->routeIs('admin.reports.loans_recap') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Rekap Kréditu</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.reports.npl') }}" class="nav-link {{ request()->routeIs('admin.reports.npl') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Kolektibilidade & NPL</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.reports.asset_rental') }}" class="nav-link {{ request()->routeIs('admin.reports.asset_rental') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Aset & Aluguer</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- SHU Distribution -->
                    <li class="nav-item">
                        <a href="{{ route('admin.shu.index') }}" class="nav-link {{ request()->routeIs('admin.shu.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-percentage"></i>
                            <p>Distribuisaun SHU</p>
                        </a>
                    </li>

                    <!-- Branches -->
                    <li class="nav-item">
                        <a href="{{ route('admin.branches.index') }}" class="nav-link {{ request()->routeIs('admin.branches.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-sitemap"></i>
                            <p>Sukursál Sira</p>
                        </a>
                    </li>

                    <!-- Groups (Naran Grupu) -->
                    <li class="nav-item">
                        <a href="{{ route('admin.groups.index') }}" class="nav-link {{ request()->routeIs('admin.groups.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-layer-group"></i>
                            <p>Naran Grupu</p>
                        </a>
                    </li>

                    <!-- CDA & Re-investimentu Grupu -->
                    <li class="nav-item">
                        <a href="{{ route('admin.cdas.index') }}" class="nav-link {{ request()->routeIs('admin.cdas.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-seedling"></i>
                            <p>CDA & Re-investimentu</p>
                        </a>
                    </li>

                    <!-- Konteúdu Website & Frontpage CMS -->
                    <li class="nav-item">
                        <a href="{{ route('admin.cms.index') }}" class="nav-link {{ request()->routeIs('admin.cms.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-newspaper"></i>
                            <p>Konteúdu Frontpage</p>
                        </a>
                    </li>

                    <!-- Client Care / Atendimentu Kliente -->
                    @php
                        $newCareCount = 0;
                        try {
                            if (\Illuminate\Support\Facades\Schema::hasTable('client_care_messages')) {
                                $newCareCount = \App\Models\ClientCareMessage::where('status', 'new')->count();
                            }
                        } catch (\Throwable $e) {
                            $newCareCount = 0;
                        }
                    @endphp
                    <li class="nav-item">
                        <a href="{{ route('admin.client_cares.index') }}" class="nav-link {{ request()->routeIs('admin.client_cares.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-headset"></i>
                            <p>
                                Atendimentu Kliente
                                @if($newCareCount > 0)
                                    <span class="right badge badge-danger">{{ $newCareCount }}</span>
                                @endif
                            </p>
                        </a>
                    </li>

                    <!-- Administrative Regions (Munisípiu, Postu, Suku, Aldeia) -->
                    <li class="nav-item">
                        <a href="{{ route('admin.regions.index') }}" class="nav-link {{ request()->routeIs('admin.regions.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-map-marked-alt"></i>
                            <p>Munisípiu, Postu & Suku</p>
                        </a>
                    </li>

                    <!-- Settings & Currency -->
                    <li class="nav-item">
                        <a href="{{ route('admin.settings.index') }}" class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-cogs"></i>
                            <p>Konfigurasaun Sistema</p>
                        </a>
                    </li>
                </ul>
            </nav>
            <!-- /.sidebar-menu -->
        </div>
        <!-- /.sidebar -->
    </aside>

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0 font-weight-bold text-dark">@yield('page-title')</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">KSP</a></li>
                            @yield('breadcrumb')
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <!-- /.content-header -->

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <!-- Flash Messages -->
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle mr-2"></i> {{ session('error') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                @if(session('warning'))
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle mr-2"></i> {{ session('warning') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong><i class="fas fa-times-circle mr-2"></i> Iha erru balun:</strong>
                        <ul class="mb-0 mt-1">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                @yield('content')
            </div>
        </section>
        <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->

    <footer class="main-footer">
        <strong>Direitu Rezervadu &copy; {{ date('Y') }} <a href="{{ route('home') }}" class="text-emerald">KSP Timor-Leste</a>.</strong>
        Moeda Padraun: <b>USD ($)</b> | Sistema Koperativa Desenhu husi: GATD
        <div class="float-right d-none d-sm-inline-block">
            <b>Versaun</b> 1.0.0
        </div>
    </footer>
</div>
<!-- ./wrapper -->

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Bootstrap 4 -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<!-- DataTables -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap4.min.js"></script>
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>

@stack('scripts')
@include('partials.pwa-scripts')
</body>
</html>
