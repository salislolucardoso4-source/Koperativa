@extends('layouts.admin')

@section('title', 'Hadia Grupu - ' . $group->name)
@section('page-title', 'Hadia Dadus Naran Grupu')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.groups.index') }}">Naran Grupu</a></li>
    <li class="breadcrumb-item active">{{ $group->code }}</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card card-outline card-warning shadow-sm">
            <div class="card-header">
                <h3 class="card-title font-weight-bold">
                    <i class="fas fa-edit mr-1 text-warning"></i> Hadia Grupu: {{ $group->name }} ({{ $group->code }})
                </h3>
            </div>
            <form action="{{ route('admin.groups.update', $group->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="font-weight-bold">Kódigu Grupu <span class="text-danger">*</span></label>
                            <input type="text" name="code" class="form-control @error('code') is-invalid @enderror" value="{{ old('code', $group->code) }}" required>
                            @error('code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-8 mb-3">
                            <label class="font-weight-bold">Naran Grupu <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $group->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-8 mb-3">
                            <label class="font-weight-bold">Koordenadór / Xefe Grupu</label>
                            <input type="text" name="leader_name" class="form-control @error('leader_name') is-invalid @enderror" value="{{ old('leader_name', $group->leader_name) }}">
                            @error('leader_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3 d-flex align-items-center">
                            <div class="custom-control custom-switch mt-3">
                                <input type="checkbox" name="is_active" class="custom-control-input" id="isActiveSwitch" value="1" {{ old('is_active', $group->is_active) ? 'checked' : '' }}>
                                <label class="custom-control-label font-weight-bold" for="isActiveSwitch">Ativu</label>
                            </div>
                        </div>
                        <div class="col-md-12 mb-2">
                            <label class="font-weight-bold">Deskrisaun</label>
                            <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="3">{{ old('description', $group->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-light text-right">
                    <a href="{{ route('admin.groups.index') }}" class="btn btn-secondary mr-2">Kansela</a>
                    <button type="submit" class="btn btn-warning px-4 font-weight-bold">
                        <i class="fas fa-save mr-1"></i> Salva Modifikasaun
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
