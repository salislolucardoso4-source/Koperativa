@extends('layouts.admin')

@section('title', 'Lista Membru Sira')
@section('page-title', 'Jestaun Membru Kooperativa')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Membru Sira</li>
@endsection

@section('content')
<div class="card card-outline card-success shadow-sm">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <h3 class="card-title font-weight-bold">
                <i class="fas fa-users mr-1 text-success"></i> Lista Membru Sira
            </h3>
            <div class="d-flex align-items-center flex-wrap" style="gap: 0.5rem;">
                @if(Auth::user() && method_exists(Auth::user(), 'hasRole') && Auth::user()->hasRole('super_admin'))
                    <button type="button" class="btn btn-danger btn-sm font-weight-bold" data-toggle="modal" data-target="#resetAllPasswordsModal">
                        <i class="fas fa-key mr-1"></i> Reset Password Membru Hotu
                    </button>
                @endif
                <a href="{{ route('admin.members.create') }}" class="btn btn-emerald btn-sm">
                    <i class="fas fa-user-plus mr-1"></i> Rejista Membru Foun
                </a>
            </div>
        </div>
    </div>
    <div class="card-body">
        <!-- Filter Form -->
        <form method="GET" action="{{ route('admin.members.index') }}" class="mb-4">
            <div class="row">
                <div class="col-md-4 mb-2">
                    <input type="text" name="search" class="form-control" placeholder="Buka CIF, Naran, No. BI, ka Telefone..." value="{{ $filters['search'] ?? '' }}">
                </div>
                <div class="col-md-3 mb-2">
                    <select name="status" class="form-control">
                        <option value="">-- Status Hotu --</option>
                        @foreach(\App\Enums\MemberStatus::cases() as $st)
                            <option value="{{ $st->value }}" {{ ($filters['status'] ?? '') === $st->value ? 'selected' : '' }}>
                                {{ $st->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-2">
                    <select name="branch_id" class="form-control">
                        <option value="">-- Sukursál Hotu --</option>
                        @foreach($branches as $b)
                            <option value="{{ $b->id }}" {{ (string)($filters['branch_id'] ?? '') === (string)$b->id ? 'selected' : '' }}>
                                {{ $b->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 mb-2">
                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="fas fa-filter mr-1"></i> Filtra
                    </button>
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead class="bg-light">
                    <tr>
                        <th>CIF</th>
                        <th>Naran Kompletu</th>
                        <th>Username Login</th>
                        <th>Sukursál</th>
                        <th>Dokumentu Identidade</th>
                        <th>Telefone</th>
                        <th>Status</th>
                        <th>Data Rejistu</th>
                        <th class="text-center">Asaun</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($members as $m)
                        <tr>
                            <td class="font-weight-bold text-success">{{ $m->cif_number }}</td>
                            <td>
                                <strong>{{ $m->full_name }}</strong>
                                <br>
                                <small class="text-muted"><i class="fas fa-briefcase"></i> {{ $m->occupation }}</small>
                            </td>
                            <td>
                                @if($m->user)
                                    <code class="text-primary font-weight-bold"><i class="fas fa-user-lock mr-1 text-info"></i>{{ $m->user->email }}</code>
                                @else
                                    <span class="badge badge-light border text-muted">Seidauk iha login</span>
                                @endif
                            </td>
                            <td><span class="badge badge-light border">{{ $m->branch->name ?? '-' }}</span></td>
                            <td>
                                <small class="badge badge-secondary">{{ $m->id_card_type }}</small>
                                <code>{{ $m->id_card_number }}</code>
                            </td>
                            <td>{{ $m->phone }}</td>
                            <td>
                                <span class="{{ $m->status->badgeClass() }}">
                                    {{ $m->status->label() }}
                                </span>
                            </td>
                            <td><small>{{ $m->created_at->format('d/m/Y') }}</small></td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.members.show', $m->id) }}" class="btn btn-info" title="Haree Detallu">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.members.card', $m->id) }}" class="btn btn-success" target="_blank" title="Kartaun Membru">
                                        <i class="fas fa-id-card"></i>
                                    </a>
                                    <a href="{{ route('admin.members.edit', $m->id) }}" class="btn btn-warning" title="Hadia">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    @if(Auth::user() && method_exists(Auth::user(), 'hasRole') && Auth::user()->hasRole('super_admin'))
                                        <button type="button"
                                            class="btn btn-danger"
                                            title="Reset Password"
                                            onclick="openQuickResetModal({{ $m->id }}, {{ json_encode($m->full_name) }}, {{ json_encode($m->cif_number) }}, {{ json_encode($m->user?->email ?? '') }})">
                                            <i class="fas fa-key"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-4 text-muted">
                                <i class="fas fa-user-slash fa-2x mb-2 d-block"></i>
                                La hetan dadus membru tuir filtru ne'e.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $members->withQueryString()->links() }}
        </div>
    </div>
</div>

@if(Auth::user() && method_exists(Auth::user(), 'hasRole') && Auth::user()->hasRole('super_admin'))
<!-- Modal: Reset Password Semua Member (Super Admin Only) -->
<div class="modal fade" id="resetAllPasswordsModal" tabindex="-1" role="dialog" aria-labelledby="resetAllPasswordsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title font-weight-bold" id="resetAllPasswordsModalLabel">
                    <i class="fas fa-key mr-2"></i> Reset Password Membru Hotu
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('admin.members.reset_all_passwords') }}" method="POST" onsubmit="return confirm('Tebes atu halo reset password ba konta membru hotu ne\'ebé hili?');">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-warning small">
                        <i class="fas fa-exclamation-triangle mr-1"></i>
                        Asaun ida-ne'e sei troka password login portal ba <b>membru hotu</b> ne'ebé iha konta login (konta Super Admin & staff la afeta).
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Kobertura Sukursál</label>
                        <select name="branch_id" id="bulk-reset-branch" class="form-control" onchange="filterBulkResetList()">
                            <option value="">-- Membru Hotu (Sukursál Hotu) --</option>
                            @foreach($branches as $b)
                                <option value="{{ $b->id }}">{{ $b->name }} ({{ $b->code }})</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Preview Daftar Username Login Anggota yang Akan Direset -->
                    <div class="form-group">
                        <label class="font-weight-bold small text-muted mb-1">
                            <i class="fas fa-user-lock mr-1 text-info"></i> Lista Username Login Membru (<span id="bulk-reset-count">{{ $memberLoginAccounts->count() }}</span> konta):
                        </label>
                        <div class="border rounded bg-light p-2" style="max-height: 150px; overflow-y: auto;">
                            @forelse($memberLoginAccounts as $acc)
                                <div class="d-flex justify-content-between align-items-center py-1 border-bottom small bulk-reset-item" data-branch-id="{{ $acc->branch_id }}">
                                    <span><strong>{{ $acc->full_name }}</strong> <span class="text-muted">({{ $acc->branch->code ?? '-' }})</span></span>
                                    <code class="text-primary font-weight-bold">{{ $acc->user->email ?? '-' }}</code>
                                </div>
                            @empty
                                <div class="text-muted small text-center py-2">Seidauk iha konta login membru.</div>
                            @endforelse
                        </div>
                    </div>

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
                        <i class="fas fa-sync-alt mr-1"></i> Konfirma Reset Password
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Quick Reset Password Individual Member from List (Super Admin Only) -->
<div class="modal fade" id="quickResetPasswordModal" tabindex="-1" role="dialog" aria-labelledby="quickResetPasswordModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title font-weight-bold" id="quickResetPasswordModalLabel">
                    <i class="fas fa-key mr-2"></i> Reset Password Membru
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="quick-reset-form" method="POST">
                @csrf
                <div class="modal-body">
                    <p class="mb-2">
                        Membru: <strong id="qr-member-name">-</strong> (<code id="qr-member-cif">-</code>)
                    </p>
                    <div id="qr-existing-user-box" class="form-group d-none">
                        <label class="font-weight-bold"><i class="fas fa-user-lock text-info mr-1"></i> Username / Email Login</label>
                        <div class="input-group">
                            <input type="text" id="qr-username-display" class="form-control bg-light font-weight-bold text-primary" readonly>
                            <div class="input-group-append">
                                <button type="button" class="btn btn-outline-secondary" onclick="copyTextField('qr-username-display', this)">
                                    <i class="fas fa-copy"></i> Copy
                                </button>
                            </div>
                        </div>
                    </div>
                    <div id="qr-new-user-box" class="d-none">
                        <div class="alert alert-warning small">
                            <i class="fas fa-info-circle mr-1"></i> Membru ne'e seidauk iha konta login portal. Prenxe email no password foun atu kria konta login.
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold">Username / Email Login Foun <span class="text-danger">*</span></label>
                            <input type="email" name="email" id="qr-email-input" class="form-control" placeholder="membru@koperativa.tl">
                        </div>
                    </div>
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

@push('scripts')
<script>
function openQuickResetModal(memberId, memberName, memberCif, loginEmail) {
    const form = document.getElementById('quick-reset-form');
    form.action = "{{ url('admin/members') }}/" + memberId + "/reset-password";
    document.getElementById('qr-member-name').innerText = memberName;
    document.getElementById('qr-member-cif').innerText = memberCif;

    const existingBox = document.getElementById('qr-existing-user-box');
    const newBox = document.getElementById('qr-new-user-box');
    const emailInput = document.getElementById('qr-email-input');

    if (loginEmail) {
        document.getElementById('qr-username-display').value = loginEmail;
        existingBox.classList.remove('d-none');
        newBox.classList.add('d-none');
        emailInput.required = false;
        emailInput.value = '';
    } else {
        existingBox.classList.add('d-none');
        newBox.classList.remove('d-none');
        emailInput.required = true;
    }

    $('#quickResetPasswordModal').modal('show');
}

function filterBulkResetList() {
    const branchId = document.getElementById('bulk-reset-branch')?.value || '';
    let visible = 0;
    document.querySelectorAll('.bulk-reset-item').forEach(el => {
        const match = !branchId || String(el.getAttribute('data-branch-id')) === String(branchId);
        el.classList.toggle('d-none', !match);
        el.classList.toggle('d-flex', match);
        if (match) visible++;
    });
    const counter = document.getElementById('bulk-reset-count');
    if (counter) counter.innerText = visible;
}

function copyTextField(inputId, btn) {
    const el = document.getElementById(inputId);
    if (!el) return;
    navigator.clipboard?.writeText(el.value);
    const orig = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-check text-success"></i> Copied';
    setTimeout(() => btn.innerHTML = orig, 1500);
}
</script>
@endpush
