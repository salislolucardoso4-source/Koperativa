@php
    $isMember = Auth::user() && method_exists(Auth::user(), 'hasRole') && Auth::user()->hasRole('member');
    $layout = $isMember ? 'layouts.member' : 'layouts.admin';
    $initials = collect(explode(' ', trim($user->name ?? 'U')))
        ->filter()
        ->take(2)
        ->map(fn ($p) => strtoupper(substr($p, 0, 1)))
        ->implode('');
    $roles = method_exists($user, 'getRoleNames') ? $user->getRoleNames() : collect();
@endphp

@extends($layout)

@section('title', 'Perfil Uzuariu')
@section('page-title', 'Perfil & Seguransa Konta')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Perfil</li>
@endsection

@push('styles')
<style>
    .profile-hero {
        position: relative;
        overflow: hidden;
        border-radius: 18px;
        background: linear-gradient(135deg, #022c22 0%, #064e3b 48%, #047857 82%, #0d9488 100%);
        color: #ffffff;
        padding: 1.75rem 2rem;
        box-shadow: 0 14px 32px -12px rgba(4, 120, 87, 0.45);
        margin-bottom: 1.5rem;
    }
    .profile-hero::before {
        content: "";
        position: absolute;
        top: -65px;
        right: -45px;
        width: 240px;
        height: 240px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(253, 224, 71, 0.22) 0%, rgba(253, 224, 71, 0) 70%);
        pointer-events: none;
    }
    .profile-avatar {
        width: 78px;
        height: 78px;
        border-radius: 50%;
        background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
        color: #064e3b;
        font-size: 1.75rem;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 3px solid rgba(255, 255, 255, 0.65);
        box-shadow: 0 10px 24px rgba(0, 0, 0, 0.22);
        flex-shrink: 0;
    }
    .profile-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.24);
        padding: 0.28rem 0.8rem;
        border-radius: 999px;
        font-size: 0.78rem;
        font-weight: 600;
        color: #ecfdf5;
    }
    .profile-card {
        border: 1px solid rgba(15, 23, 42, 0.07);
        border-radius: 16px;
        background: #ffffff;
        box-shadow: 0 6px 24px -6px rgba(15, 23, 42, 0.08);
        overflow: hidden;
        margin-bottom: 1.5rem;
    }
    .profile-card-header {
        background: #ffffff;
        border-bottom: 1px solid #f1f5f9;
        padding: 1.15rem 1.4rem;
        position: relative;
    }
    .profile-card-accent {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
    }
    .profile-card-title {
        font-size: 1.05rem;
        font-weight: 700;
        color: #0f172a;
        margin: 0 0 0.2rem 0;
    }
    .profile-card-sub {
        font-size: 0.83rem;
        color: #64748b;
        margin: 0;
    }
    .profile-label {
        font-size: 0.85rem;
        font-weight: 700;
        color: #334155;
        margin-bottom: 0.35rem;
        display: block;
    }
    .profile-input {
        border-radius: 10px !important;
        border: 1px solid #cbd5e1 !important;
        padding: 0.55rem 0.85rem !important;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }
    .profile-input:focus {
        border-color: #10b981 !important;
        box-shadow: 0 0 0 0.2rem rgba(16, 185, 129, 0.16) !important;
    }
    .profile-meta-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.7rem 0;
        border-bottom: 1px solid #f1f5f9;
        font-size: 0.88rem;
    }
    .profile-meta-row:last-child {
        border-bottom: 0;
    }
</style>
@endpush

@section('content')
<div class="{{ $isMember ? 'container py-4' : '' }}">
    <!-- Emerald Profile Hero Banner -->
    <div class="profile-hero">
        <div class="d-flex flex-wrap align-items-center justify-content-between" style="gap: 1.25rem; position: relative; z-index: 2;">
            <div class="d-flex align-items-center" style="gap: 1.15rem;">
                <div style="position: relative; display: inline-block; flex-shrink: 0;">
                    @if($user->profile_photo_url)
                        <img id="hero-profile-img" src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}" class="profile-avatar" style="object-fit: cover; padding: 0; background: #fff;">
                    @else
                        <div id="hero-profile-initials" class="profile-avatar">{{ $initials ?: 'U' }}</div>
                        <img id="hero-profile-img" src="#" alt="{{ $user->name }}" class="profile-avatar d-none" style="object-fit: cover; padding: 0; background: #fff;">
                    @endif
                    <label for="photo" title="Troka Foto Perfil" style="position: absolute; right: -2px; bottom: -2px; width: 28px; height: 28px; border-radius: 50%; background: #ffffff; color: #047857; display: flex; align-items: center; justify-content: center; cursor: pointer; box-shadow: 0 2px 8px rgba(0,0,0,0.25); margin: 0;">
                        <i class="fas fa-camera" style="font-size: 0.78rem;"></i>
                    </label>
                </div>
                <div>
                    <h3 class="font-weight-bold mb-1" style="font-size: 1.45rem; letter-spacing: -0.015em; color: #ffffff;">
                        {{ $user->name }}
                    </h3>
                    <div class="mb-2" style="color: rgba(236, 253, 245, 0.88); font-size: 0.92rem;">
                        <i class="fas fa-envelope mr-1"></i> {{ $user->email }}
                    </div>
                    <div class="d-flex flex-wrap" style="gap: 0.45rem;">
                        @forelse($roles as $role)
                            <span class="profile-pill">
                                <i class="fas fa-shield-alt text-warning"></i> {{ ucwords(str_replace('_', ' ', $role)) }}
                            </span>
                        @empty
                            <span class="profile-pill">
                                <i class="fas fa-user text-warning"></i> Uzuariu
                            </span>
                        @endforelse
                        @if($user->branch)
                            <span class="profile-pill">
                                <i class="fas fa-building text-warning"></i> {{ $user->branch->name }}
                            </span>
                        @endif
                    </div>
                </div>
            </div>
            <div>
                <a href="{{ route('dashboard') }}" class="btn btn-light btn-sm font-weight-bold px-3 py-2" style="border-radius: 10px; color: #065f46;">
                    <i class="fas fa-arrow-left mr-1"></i> Fila ba Dashboard
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Left Column: Profile Info + Password Update -->
        <div class="col-lg-7">
            <!-- Update Profile Information -->
            <div class="profile-card">
                <div class="profile-card-header">
                    <div class="profile-card-accent" style="background: linear-gradient(90deg, #10b981, #047857);"></div>
                    <h5 class="profile-card-title">
                        <i class="fas fa-user-edit mr-2 text-success"></i> Informasaun Perfil
                    </h5>
                    <p class="profile-card-sub">Atualiza ita-boot nia naran kompletu no enderesu email login.</p>
                </div>
                <div class="p-4">
                    @if (session('status') === 'profile-updated')
                        <div class="alert alert-success alert-dismissible fade show" style="border-radius: 10px;">
                            <i class="fas fa-check-circle mr-1"></i> Informasaun perfil atualiza ho susesu!
                        </div>
                    @endif

                    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
                        @csrf
                    </form>

                    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                        @csrf
                        @method('patch')

                        <div class="form-group mb-3">
                            <label for="photo" class="profile-label">Foto Perfil (Membru / Uzuariu)</label>
                            <div class="d-flex align-items-center flex-wrap" style="gap: 12px;">
                                @if($user->profile_photo_url)
                                    <img id="form-photo-preview" src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}" class="rounded-circle border shadow-sm" style="width: 58px; height: 58px; object-fit: cover;">
                                @else
                                    <img id="form-photo-preview" src="#" alt="Preview" class="rounded-circle border shadow-sm d-none" style="width: 58px; height: 58px; object-fit: cover;">
                                @endif
                                <div class="flex-grow-1">
                                    <input id="photo" name="photo" type="file" accept="image/*" class="form-control-file border rounded p-2 w-100 @error('photo') is-invalid @enderror" onchange="previewProfilePhoto(this)">
                                    <small class="text-muted d-block mt-1">Formatu: JPG, PNG, WEBP. Mázimu 2MB. Foto sei atualiza mós iha Kartaun Membru.</small>
                                    @error('photo')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <label for="name" class="profile-label">Naran Kompletu</label>
                            <input id="name" name="name" type="text" class="form-control profile-input @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="email" class="profile-label">Email Login</label>
                            <input id="email" name="email" type="email" class="form-control profile-input @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required autocomplete="username">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                                <div class="alert alert-warning mt-2 small mb-0" style="border-radius: 10px;">
                                    Ita-boot nia email seidauk verifikadu.
                                    <button form="send-verification" class="btn btn-link btn-sm p-0 font-weight-bold text-dark">
                                        Klike iha ne'e atu haruka fali email verifikasaun.
                                    </button>
                                </div>
                                @if (session('status') === 'verification-link-sent')
                                    <div class="alert alert-success mt-2 small mb-0" style="border-radius: 10px;">
                                        Link verifikasaun foun haruka ona ba ita-boot nia email.
                                    </div>
                                @endif
                            @endif
                        </div>

                        <div class="text-right pt-2">
                            <button type="submit" class="btn btn-emerald px-4 py-2 font-weight-bold" style="border-radius: 10px;">
                                <i class="fas fa-save mr-1"></i> Grava Perfil
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Update Password -->
            <div class="profile-card">
                <div class="profile-card-header">
                    <div class="profile-card-accent" style="background: linear-gradient(90deg, #06b6d4, #0284c7);"></div>
                    <h5 class="profile-card-title">
                        <i class="fas fa-key mr-2 text-info"></i> Troka Password
                    </h5>
                    <p class="profile-card-sub">Uza password ne'ebé forte no seguru hodi proteje ita-boot nia konta.</p>
                </div>
                <div class="p-4">
                    @if (session('status') === 'password-updated')
                        <div class="alert alert-success alert-dismissible fade show" style="border-radius: 10px;">
                            <i class="fas fa-check-circle mr-1"></i> Password atualiza ho susesu!
                        </div>
                    @endif

                    <form method="post" action="{{ route('password.update') }}">
                        @csrf
                        @method('put')

                        <div class="form-group mb-3">
                            <label for="update_password_current_password" class="profile-label">Password Atuál</label>
                            <input id="update_password_current_password" name="current_password" type="password" class="form-control profile-input {{ $errors->updatePassword->has('current_password') ? 'is-invalid' : '' }}" autocomplete="current-password" required>
                            @if($errors->updatePassword->has('current_password'))
                                <div class="invalid-feedback">{{ $errors->updatePassword->first('current_password') }}</div>
                            @endif
                        </div>

                        <div class="row">
                            <div class="col-md-6 form-group mb-3">
                                <label for="update_password_password" class="profile-label">Password Foun</label>
                                <input id="update_password_password" name="password" type="password" class="form-control profile-input {{ $errors->updatePassword->has('password') ? 'is-invalid' : '' }}" autocomplete="new-password" required>
                                @if($errors->updatePassword->has('password'))
                                    <div class="invalid-feedback">{{ $errors->updatePassword->first('password') }}</div>
                                @endif
                            </div>

                            <div class="col-md-6 form-group mb-3">
                                <label for="update_password_password_confirmation" class="profile-label">Konfirma Password Foun</label>
                                <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="form-control profile-input {{ $errors->updatePassword->has('password_confirmation') ? 'is-invalid' : '' }}" autocomplete="new-password" required>
                                @if($errors->updatePassword->has('password_confirmation'))
                                    <div class="invalid-feedback">{{ $errors->updatePassword->first('password_confirmation') }}</div>
                                @endif
                            </div>
                        </div>

                        <div class="text-right pt-2">
                            <button type="submit" class="btn btn-info px-4 py-2 font-weight-bold text-white" style="border-radius: 10px;">
                                <i class="fas fa-lock mr-1"></i> Atualiza Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Right Column: Account Summary + Danger Zone -->
        <div class="col-lg-5">
            <!-- Account Summary -->
            <div class="profile-card">
                <div class="profile-card-header">
                    <div class="profile-card-accent" style="background: linear-gradient(90deg, #3b82f6, #4f46e5);"></div>
                    <h5 class="profile-card-title">
                        <i class="fas fa-id-card mr-2 text-primary"></i> Rezumu Konta
                    </h5>
                    <p class="profile-card-sub">Detallu asesu no seguransa konta KSP Timor-Leste.</p>
                </div>
                <div class="p-4">
                    <div class="profile-meta-row">
                        <span class="text-muted">Status Konta</span>
                        <span class="badge badge-success px-3 py-1" style="border-radius: 999px; background-color: #10b981; color: #fff;">Ativu</span>
                    </div>
                    <div class="profile-meta-row">
                        <span class="text-muted">Kargu / Role</span>
                        <strong class="text-dark">{{ $roles->isNotEmpty() ? ucwords(str_replace('_', ' ', $roles->implode(', '))) : 'Uzuariu' }}</strong>
                    </div>
                    <div class="profile-meta-row">
                        <span class="text-muted">Sukursál</span>
                        <strong class="text-dark">{{ $user->branch->name ?? 'Konsolidadu (Hotu)' }}</strong>
                    </div>
                    <div class="profile-meta-row">
                        <span class="text-muted">Telefone</span>
                        <strong class="text-dark">{{ $user->phone ?? '-' }}</strong>
                    </div>
                    <div class="profile-meta-row">
                        <span class="text-muted">Data Kria Konta</span>
                        <strong class="text-dark">{{ $user->created_at ? $user->created_at->format('d M Y') : '-' }}</strong>
                    </div>
                </div>
            </div>

            <!-- Danger Zone: Delete Account -->
            <div class="profile-card">
                <div class="profile-card-header">
                    <div class="profile-card-accent" style="background: linear-gradient(90deg, #f43f5e, #be123c);"></div>
                    <h5 class="profile-card-title text-danger">
                        <i class="fas fa-exclamation-triangle mr-2"></i> Hamoos Konta
                    </h5>
                    <p class="profile-card-sub">Bainhira hamoos konta, dadus asesu hotu sei lakon permanente.</p>
                </div>
                <div class="p-4">
                    <form method="post" action="{{ route('profile.destroy') }}" onsubmit="return confirm('Tebes atu hamoos ita-boot nia konta permanente? Asaun ne\'e la bele fila fali.');">
                        @csrf
                        @method('delete')

                        <div class="form-group mb-3">
                            <label for="delete_account_password" class="profile-label">Konfirma ho Password Atuál</label>
                            <input id="delete_account_password" name="password" type="password" class="form-control profile-input {{ $errors->userDeletion->has('password') ? 'is-invalid' : '' }}" placeholder="Prenxe password atu konfirma" required>
                            @if($errors->userDeletion->has('password'))
                                <div class="invalid-feedback">{{ $errors->userDeletion->first('password') }}</div>
                            @endif
                        </div>

                        <button type="submit" class="btn btn-danger btn-block font-weight-bold py-2" style="border-radius: 10px;">
                            <i class="fas fa-trash-alt mr-1"></i> Hamoos Konta Permanente
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function previewProfilePhoto(input) {
    if (!input.files || !input.files[0]) return;
    const reader = new FileReader();
    reader.onload = function (e) {
        const formPreview = document.getElementById('form-photo-preview');
        if (formPreview) {
            formPreview.src = e.target.result;
            formPreview.classList.remove('d-none');
        }
        const heroImg = document.getElementById('hero-profile-img');
        const heroInitials = document.getElementById('hero-profile-initials');
        if (heroImg) {
            heroImg.src = e.target.result;
            heroImg.classList.remove('d-none');
        }
        if (heroInitials) {
            heroInitials.classList.add('d-none');
        }
    };
    reader.readAsDataURL(input.files[0]);
}
</script>
@endpush
