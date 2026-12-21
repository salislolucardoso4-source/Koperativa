@extends('layouts.admin')

@section('title', 'Hadia CDA - ' . $cda->name)
@section('page-title', 'Hadia Dadus CDA')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.cdas.index') }}">CDA & Re-investimentu</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.cdas.show', $cda->id) }}">{{ $cda->code }}</a></li>
    <li class="breadcrumb-item active">Hadia</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card card-outline card-warning shadow-sm">
            <div class="card-header">
                <h3 class="card-title font-weight-bold">
                    <i class="fas fa-edit mr-1 text-warning"></i> Hadia CDA: {{ $cda->name }} ({{ $cda->code }})
                </h3>
            </div>
            <form action="{{ route('admin.cdas.update', $cda->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label class="font-weight-bold">Kódigu CDA <span class="text-danger">*</span></label>
                            <input type="text" name="code" class="form-control @error('code') is-invalid @enderror" value="{{ old('code', $cda->code) }}" required>
                            @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-5 mb-3">
                            <label class="font-weight-bold">Naran CDA <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $cda->name) }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="font-weight-bold">Tinan <span class="text-danger">*</span></label>
                            <input type="number" name="year" class="form-control" value="{{ old('year', $cda->year) }}" min="2000" max="2100" required>
                        </div>
                        <div class="col-md-2 mb-3 d-flex align-items-center">
                            <div class="custom-control custom-switch mt-3">
                                <input type="checkbox" name="is_active" class="custom-control-input" id="isActiveSwitch" value="1" {{ old('is_active', $cda->is_active) ? 'checked' : '' }}>
                                <label class="custom-control-label font-weight-bold" for="isActiveSwitch">Ativu</label>
                            </div>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="font-weight-bold">Liga ba Sukursál</label>
                            <select name="branch_id" class="form-control">
                                <option value="">-- Hili Sukursál --</option>
                                @foreach($branches as $b)
                                    <option value="{{ $b->id }}" {{ (string) old('branch_id', $cda->branch_id) === (string) $b->id ? 'selected' : '' }}>
                                        {{ $b->name }} ({{ $b->code }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="font-weight-bold">Munisípiu <span class="text-danger">*</span></label>
                            <input type="text" name="municipality" class="form-control" value="{{ old('municipality', $cda->municipality) }}" required>
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="font-weight-bold">Postu Adm. <span class="text-danger">*</span></label>
                            <input type="text" name="administrative_post" class="form-control" value="{{ old('administrative_post', $cda->administrative_post) }}" required>
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="font-weight-bold">Suku <span class="text-danger">*</span></label>
                            <input type="text" name="suco" class="form-control" value="{{ old('suco', $cda->suco) }}" required>
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="font-weight-bold">Aldeia</label>
                            <input type="text" name="aldeia" class="form-control" value="{{ old('aldeia', $cda->aldeia) }}">
                        </div>
                    </div>

                    <hr>
                    <h6 class="font-weight-bold text-success mb-3"><i class="fas fa-users mr-1"></i> Membru Núkleu CDA & Fundu Diretu</h6>
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label class="font-weight-bold small">Membru Feto (F)</label>
                            <input type="number" name="members_female" class="form-control" value="{{ old('members_female', $cda->members_female) }}" min="0" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="font-weight-bold small">Membru Mane (M)</label>
                            <input type="number" name="members_male" class="form-control" value="{{ old('members_male', $cda->members_male) }}" min="0" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="font-weight-bold small">Membru Joven</label>
                            <input type="number" name="members_youth" class="form-control" value="{{ old('members_youth', $cda->members_youth) }}" min="0" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="font-weight-bold small">Osan Simu Diretu CDA ($)</label>
                            <input type="number" step="0.01" name="direct_fund_received" class="form-control" value="{{ old('direct_fund_received', $cda->direct_fund_received) }}" min="0" required>
                        </div>
                    </div>

                    <hr>
                    <h6 class="font-weight-bold text-info mb-3"><i class="fas fa-sliders-h mr-1"></i> Regra Re-investimentu & Alokasaun Poupança</h6>
                    <div class="row">
                        <div class="col-md-2 mb-3">
                            <label class="font-weight-bold small">Re-investe (%)</label>
                            <input type="number" step="0.01" name="reinvest_percent" class="form-control" value="{{ old('reinvest_percent', $cda->reinvest_percent) }}" min="0" max="100" required>
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="font-weight-bold small">Ba Membru (%)</label>
                            <input type="number" step="0.01" name="member_share_percent" class="form-control" value="{{ old('member_share_percent', $cda->member_share_percent) }}" min="0" max="100" required>
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="font-weight-bold small">PP Padraun ($)</label>
                            <input type="number" step="0.01" name="pp_amount" class="form-control" value="{{ old('pp_amount', $cda->pp_amount) }}" min="0" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="font-weight-bold small">PO/Mensal Padraun ($)</label>
                            <input type="number" step="0.01" name="po_amount" class="form-control" value="{{ old('po_amount', $cda->po_amount) }}" min="0" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="font-weight-bold small">ADN Padraun ($)</label>
                            <input type="number" step="0.01" name="adn_amount" class="form-control" value="{{ old('adn_amount', $cda->adn_amount) }}" min="0" required>
                        </div>
                        <div class="col-md-12 mb-2">
                            <label class="font-weight-bold small">Nota / Observasaun</label>
                            <textarea name="notes" class="form-control" rows="2">{{ old('notes', $cda->notes) }}</textarea>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-light text-right">
                    <a href="{{ route('admin.cdas.show', $cda->id) }}" class="btn btn-secondary mr-2">Kansela</a>
                    <button type="submit" class="btn btn-warning px-4 font-weight-bold">
                        <i class="fas fa-save mr-1"></i> Salva Modifikasaun
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
