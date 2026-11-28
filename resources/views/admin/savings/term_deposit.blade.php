@extends('layouts.admin')

@section('title', 'Loke Depózitu a Prazu')
@section('page-title', 'Loke Depózitu a Prazu (Berjangka)')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.savings.index') }}">Poupança</a></li>
    <li class="breadcrumb-item active">Loke Berjangka</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card card-outline card-primary shadow-sm">
            <div class="card-header">
                <h3 class="card-title font-weight-bold">
                    <i class="fas fa-lock mr-1 text-primary"></i> Abertura Konta Depózitu a Prazu (Simpanan Berjangka)
                </h3>
            </div>
            <form action="{{ route('admin.savings.term_deposit.store') }}" method="POST">
                @csrf
                <input type="hidden" name="saving_type_id" value="{{ $termProduct->id }}">
                <div class="card-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle mr-1"></i>
                        Depózitu a Prazu oferese taxa funan <b>{{ $termProduct->annual_interest_rate }}% / tinan</b> ho prazu fixu. Osan la bele foti antes to'o data maturidade. Mínimu depózitu: <b>${{ number_format((float)$termProduct->min_deposit, 2) }}</b>.
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label font-weight-bold">Hili Membru <span class="text-danger">*</span></label>
                        <select name="member_id" class="form-control" required>
                            <option value="">-- Hili Membru Ativu --</option>
                            @foreach($members as $m)
                                <option value="{{ $m->id }}" {{ old('member_id') == $m->id ? 'selected' : '' }}>
                                    {{ $m->cif_number }} - {{ $m->full_name }} ({{ $m->branch->name ?? '-' }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label font-weight-bold">Prazu Depózitu (Fulan) <span class="text-danger">*</span></label>
                        <select name="tenor_months" class="form-control" required>
                            <option value="3" {{ old('tenor_months') == '3' ? 'selected' : '' }}>3 Fulan (Kuartál)</option>
                            <option value="6" {{ old('tenor_months') == '6' ? 'selected' : '' }}>6 Fulan (Semestre)</option>
                            <option value="12" {{ old('tenor_months', '12') == '12' ? 'selected' : '' }}>12 Fulan (Tinan 1)</option>
                            <option value="24" {{ old('tenor_months') == '24' ? 'selected' : '' }}>24 Fulan (Tinan 2)</option>
                            <option value="36" {{ old('tenor_months') == '36' ? 'selected' : '' }}>36 Fulan (Tinan 3)</option>
                        </select>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label font-weight-bold">Montante Depózitu Inisiál ($ USD) <span class="text-danger">*</span></label>
                        <div class="input-group input-group-lg">
                            <div class="input-group-prepend"><span class="input-group-text">$</span></div>
                            <input type="number" step="0.01" min="{{ $termProduct->min_deposit }}" name="initial_deposit" class="form-control font-weight-bold text-primary" value="{{ old('initial_deposit', $termProduct->min_deposit) }}" required>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-light text-right">
                    <a href="{{ route('admin.savings.index') }}" class="btn btn-secondary mr-2">Kansela</a>
                    <button type="submit" class="btn btn-primary px-4 font-weight-bold">
                        <i class="fas fa-check-circle mr-1"></i> Loke Depózitu a Prazu
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
