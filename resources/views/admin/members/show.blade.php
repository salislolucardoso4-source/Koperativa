@extends('layouts.admin')

@section('title', 'Detallu Membru - ' . $member->full_name)
@section('page-title', 'Perfil & Konta Membru')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.members.index') }}">Membru Sira</a></li>
    <li class="breadcrumb-item active">{{ $member->cif_number }}</li>
@endsection

@section('content')
<div class="row">
    <!-- Left Column: Member Profile Card -->
    <div class="col-md-4">
        <div class="card card-outline card-success shadow-sm">
            <div class="card-body box-profile text-center">
                @if($member->photo_path)
                    <img class="profile-user-img img-fluid img-circle elevation-2" src="{{ asset('storage/' . $member->photo_path) }}" alt="{{ $member->full_name }}" style="width: 120px; height: 120px; object-fit: cover;">
                @else
                    <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center border shadow-sm mb-2" style="width: 110px; height: 110px;">
                        <i class="fas fa-user-circle fa-5x text-secondary"></i>
                    </div>
                @endif

                <h4 class="profile-username font-weight-bold mt-2">{{ $member->full_name }}</h4>
                <p class="text-muted mb-1">{{ $member->occupation }}</p>
                <div class="mb-2">
                    <span class="{{ $member->status->badgeClass() }} p-2">
                        {{ $member->status->label() }}
                    </span>
                </div>
                <p class="font-weight-bold text-success h5">CIF: {{ $member->cif_number }}</p>

                <!-- Actions -->
                <div class="d-flex justify-content-center mt-3 flex-wrap">
                    @if($member->status->value === 'pending')
                        <form action="{{ route('admin.members.approve', $member->id) }}" method="POST" class="mr-2 mb-2">
                            @csrf
                            <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Tebes atu aprova membru ne\'e no loke konta poupança inisiál?')">
                                <i class="fas fa-check mr-1"></i> Aprova Membru
                            </button>
                        </form>
                    @endif
                    <a href="{{ route('admin.members.card', $member->id) }}" target="_blank" class="btn btn-info btn-sm mr-2 mb-2">
                        <i class="fas fa-id-card mr-1"></i> Kartaun Membru
                    </a>
                    <a href="{{ route('admin.members.edit', $member->id) }}" class="btn btn-warning btn-sm mr-2 mb-2">
                        <i class="fas fa-edit mr-1"></i> Hadia
                    </a>
                    @if(Auth::user() && method_exists(Auth::user(), 'hasRole') && Auth::user()->hasRole('super_admin'))
                        <button type="button" class="btn btn-danger btn-sm mb-2" data-toggle="modal" data-target="#resetMemberPasswordModal">
                            <i class="fas fa-key mr-1"></i> Reset Password
                        </button>
                    @endif
                </div>
            </div>
            <!-- /.card-body -->
            <div class="card-footer p-0">
                <ul class="nav flex-column">
                    <li class="nav-item p-3 border-bottom d-flex justify-content-between">
                        <span class="text-muted"><i class="fas fa-building mr-1"></i> Sukursál:</span>
                        <span class="font-weight-bold">{{ $member->branch->name ?? '-' }}</span>
                    </li>
                    <li class="nav-item p-3 border-bottom d-flex justify-content-between">
                        <span class="text-muted"><i class="fas fa-layer-group mr-1"></i> Naran Grupu:</span>
                        <span class="font-weight-bold">{{ $member->group_name ?? '-' }}</span>
                    </li>
                    <li class="nav-item p-3 border-bottom d-flex justify-content-between">
                        <span class="text-muted"><i class="fas fa-user-lock mr-1"></i> Username Login:</span>
                        <span class="font-weight-bold text-primary">{{ $member->user->email ?? 'Seidauk iha login' }}</span>
                    </li>
                    <li class="nav-item p-3 border-bottom d-flex justify-content-between">
                        <span class="text-muted"><i class="fas fa-id-card mr-1"></i> {{ $member->id_card_type }}:</span>
                        <span class="font-weight-bold">{{ $member->id_card_number }}</span>
                    </li>
                    <li class="nav-item p-3 border-bottom d-flex justify-content-between">
                        <span class="text-muted"><i class="fas fa-phone mr-1"></i> Telefone:</span>
                        <span class="font-weight-bold">{{ $member->phone }}</span>
                    </li>
                    <li class="nav-item p-3 border-bottom d-flex justify-content-between">
                        <span class="text-muted"><i class="fas fa-money-bill-wave mr-1"></i> Rendimentu:</span>
                        <span class="font-weight-bold text-success">${{ number_format((float)$member->monthly_income, 2) }} / fulan</span>
                    </li>
                    <li class="nav-item p-3 border-bottom d-flex justify-content-between">
                        <span class="text-muted"><i class="fas fa-calendar-alt mr-1"></i> Data Rejistu:</span>
                        <span class="font-weight-bold">{{ $member->joined_at ? $member->joined_at->format('d/m/Y') : '-' }}</span>
                    </li>
                    <li class="nav-item p-3">
                        <span class="text-muted d-block mb-1"><i class="fas fa-map-marker-alt mr-1"></i> Enderesu:</span>
                        <p class="mb-0 text-dark small font-weight-bold">
                            Aldeia {{ $member->aldeia }}, Suku {{ $member->suco }}, Postu {{ $member->administrative_post }}, Munisípiu {{ $member->municipality }}.
                            <br><span class="text-muted font-weight-normal">{{ $member->address_detail }}</span>
                        </p>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Right Column: Savings & Loans -->
    <div class="col-md-8">
        <!-- Savings Accounts Card -->
        <div class="card card-outline card-success shadow-sm mb-4">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h3 class="card-title font-weight-bold">
                        <i class="fas fa-wallet mr-1 text-success"></i> Konta Poupança Membru (Total: ${{ number_format((float)$member->total_savings_balance, 2) }})
                    </h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.savings.deposit') }}" class="btn btn-success btn-xs mr-1">
                            <i class="fas fa-plus"></i> Depózitu
                        </a>
                        <a href="{{ route('admin.savings.withdrawal') }}" class="btn btn-danger btn-xs">
                            <i class="fas fa-minus"></i> Levantamentu
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover m-0">
                        <thead class="bg-light">
                            <tr>
                                <th>Tipu Poupança</th>
                                <th>Núm. Konta</th>
                                <th class="text-right">Saldu ($ USD)</th>
                                <th>Status</th>
                                <th class="text-center">Asaun</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($member->savings as $sv)
                                <tr>
                                    <td>
                                        <strong>{{ $sv->savingType->name ?? '-' }}</strong>
                                        @if($sv->savingType->code->value === 'BERJANGKA' && $sv->maturity_date)
                                            <br><small class="text-muted">Maturidade: {{ $sv->maturity_date->format('d/m/Y') }}</small>
                                        @endif
                                    </td>
                                    <td><code>{{ $sv->account_number }}</code></td>
                                    <td class="text-right font-weight-bold text-success h6 mb-0">
                                        ${{ number_format((float)$sv->balance, 2) }}
                                    </td>
                                    <td>
                                        <span class="badge {{ $sv->status === 'active' ? 'badge-success' : 'badge-secondary' }}">
                                            {{ ucfirst($sv->status) }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('admin.savings.show', $sv->id) }}" class="btn btn-info btn-xs" title="Haree Mutasaun">
                                            <i class="fas fa-list mr-1"></i> Mutasaun
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-3 text-muted">
                                        Membru ne'e seidauk iha konta poupança ativa.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Loans Card -->
        <div class="card card-outline card-primary shadow-sm">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h3 class="card-title font-weight-bold">
                        <i class="fas fa-hand-holding-usd mr-1 text-primary"></i> Istóriku Kréditu Membru
                    </h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.loans.create') }}" class="btn btn-primary btn-xs">
                            <i class="fas fa-plus mr-1"></i> Proposta Foun
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover m-0">
                        <thead class="bg-light">
                            <tr>
                                <th>Núm. Kréditu</th>
                                <th>Produtu</th>
                                <th class="text-right">Montante</th>
                                <th class="text-right">Restante</th>
                                <th>Status</th>
                                <th class="text-center">Asaun</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($member->loans as $ln)
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.loans.show', $ln->id) }}" class="font-weight-bold text-primary">
                                            {{ $ln->loan_number }}
                                        </a>
                                        <br><small class="text-muted">{{ $ln->created_at->format('d/m/Y') }}</small>
                                    </td>
                                    <td>{{ $ln->loanProduct->name ?? '-' }}</td>
                                    <td class="text-right font-weight-bold">${{ number_format((float)$ln->principal_amount, 2) }}</td>
                                    <td class="text-right font-weight-bold text-danger">${{ number_format((float)$ln->remaining_principal, 2) }}</td>
                                    <td>
                                        <span class="{{ $ln->status->badgeClass() }}">{{ $ln->status->label() }}</span>
                                        <br>
                                        <small class="{{ $ln->collectibility->badgeClass() }} mt-1">{{ $ln->collectibility->label() }}</small>
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('admin.loans.show', $ln->id) }}" class="btn btn-info btn-xs">
                                            <i class="fas fa-eye mr-1"></i> Detallu
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-3 text-muted">
                                        Membru ne'e seidauk iha istóriku kréditu.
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

@if(Auth::user() && method_exists(Auth::user(), 'hasRole') && Auth::user()->hasRole('super_admin'))
<!-- Modal: Reset Password Individual Member (Super Admin Only) -->
<div class="modal fade" id="resetMemberPasswordModal" tabindex="-1" role="dialog" aria-labelledby="resetMemberPasswordModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title font-weight-bold" id="resetMemberPasswordModalLabel">
                    <i class="fas fa-key mr-2"></i> Reset Password Membru
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('admin.members.reset_password', $member->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <p class="mb-2">
                        Membru: <strong>{{ $member->full_name }}</strong> (<code>{{ $member->cif_number }}</code>)
                    </p>
                    @if($member->user)
                        <div class="form-group">
                            <label class="font-weight-bold"><i class="fas fa-user-lock text-info mr-1"></i> Username / Email Login</label>
                            <div class="input-group">
                                <input type="text" id="member-login-username" class="form-control bg-light font-weight-bold text-primary" value="{{ $member->user->email }}" readonly>
                                <div class="input-group-append">
                                    <button type="button" class="btn btn-outline-secondary" onclick="navigator.clipboard?.writeText(document.getElementById('member-login-username').value); this.innerHTML='<i class=\'fas fa-check text-success\'></i> Copied';">
                                        <i class="fas fa-copy"></i> Copy
                                    </button>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="alert alert-warning small">
                            <i class="fas fa-info-circle mr-1"></i> Membru ne'e seidauk iha konta login portal. Prenxe email no password foun atu kria konta login.
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold">Email Login Membru <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" placeholder="membru@koperativa.tl" required>
                        </div>
                    @endif
                    <div class="form-group">
                        <label class="font-weight-bold">Password Foun <span class="text-danger">*</span></label>
                        <input type="password" name="new_password" class="form-control" minlength="6" placeholder="Mínimu karákter 6" required>
                    </div>
                    <div class="form-group mb-0">
                        <label class="font-weight-bold">Konfirma Password Foun <span class="text-danger">*</span></label>
                        <input type="password" name="new_password_confirmation" class="form-control" minlength="6" placeholder="Repete password foun" required>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-danger font-weight-bold">
                        <i class="fas fa-sync-alt mr-1"></i> Grava Password Foun
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection
