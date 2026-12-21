@extends('layouts.admin')

@section('title', 'Aumenta Atendimentu Kliente')
@section('page-title', 'Aumenta Kontaktu Atendimentu Kliente')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.client_cares.index') }}">Atendimentu Kliente</a></li>
    <li class="breadcrumb-item active">Aumenta</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card card-outline card-success shadow-sm">
            <div class="card-header">
                <h3 class="card-title font-weight-bold">
                    <i class="fab fa-whatsapp mr-1 text-success"></i> Kontaktu WhatsApp / Client Care Foun
                </h3>
            </div>
            <form action="{{ route('admin.client_cares.store') }}" method="POST">
                @csrf
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-7 mb-3">
                            <label class="font-weight-bold">Naran Servisu / Ofisiál <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Ex: Atendimentu Kliente Dili" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-5 mb-3">
                            <label class="font-weight-bold">Departamentu / Kategoria</label>
                            <input type="text" name="department" class="form-control" value="{{ old('department', 'Client Care') }}" placeholder="Ex: Kréditu, Poupança, Reklamasaun">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="font-weight-bold">Númeru WhatsApp (+670) <span class="text-danger">*</span></label>
                            <input type="text" name="whatsapp_number" class="form-control @error('whatsapp_number') is-invalid @enderror" value="{{ old('whatsapp_number') }}" placeholder="+670 77234567" required>
                            @error('whatsapp_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="font-weight-bold">Email (Opsionál)</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="info@koperativa.tl">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="font-weight-bold">Sukursál (Opsionál)</label>
                            <select name="branch_id" class="form-control">
                                <option value="">-- Sukursál Hotu (Jerál) --</option>
                                @foreach($branches as $b)
                                    <option value="{{ $b->id }}" {{ (string) old('branch_id') === (string) $b->id ? 'selected' : '' }}>
                                        {{ $b->name }} ({{ $b->code }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="font-weight-bold">Oras Atendimentu</label>
                            <input type="text" name="operating_hours" class="form-control" value="{{ old('operating_hours', 'Segunda - Sexta: 08:00 - 17:00 OTL') }}">
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="font-weight-bold">Ordem</label>
                            <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', 1) }}" min="0">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="font-weight-bold">Mensajen Automátiku WhatsApp</label>
                            <textarea name="default_message" class="form-control" rows="2" placeholder="Ex: Olá Atendimentu Kliente KSP Timor-Leste, ha'u hakarak husu informasaun...">{{ old('default_message') }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <div class="custom-control custom-switch">
                                <input type="checkbox" name="is_primary" class="custom-control-input" id="isPrimarySwitch" value="1" {{ old('is_primary') ? 'checked' : '' }}>
                                <label class="custom-control-label font-weight-bold" for="isPrimarySwitch">Kontaktu Utama (mosu iha Footer)</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="custom-control custom-switch">
                                <input type="checkbox" name="is_active" class="custom-control-input" id="isActiveSwitch" value="1" {{ old('is_active', '1') ? 'checked' : '' }}>
                                <label class="custom-control-label font-weight-bold" for="isActiveSwitch">Ativu (mosu iha Frontpage)</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-light text-right">
                    <a href="{{ route('admin.client_cares.index') }}" class="btn btn-secondary mr-2">Kansela</a>
                    <button type="submit" class="btn btn-emerald px-4 font-weight-bold">
                        <i class="fas fa-save mr-1"></i> Grava Kontaktu
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
