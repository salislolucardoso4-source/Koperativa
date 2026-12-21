@extends('layouts.admin')

@section('title', 'Hadia Atendimentu Kliente - ' . $clientCare->name)
@section('page-title', 'Hadia Kontaktu Atendimentu Kliente')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.client_cares.index') }}">Atendimentu Kliente</a></li>
    <li class="breadcrumb-item active">Hadia</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card card-outline card-warning shadow-sm">
            <div class="card-header">
                <h3 class="card-title font-weight-bold">
                    <i class="fas fa-edit mr-1 text-warning"></i> Hadia: {{ $clientCare->name }}
                </h3>
            </div>
            <form action="{{ route('admin.client_cares.update', $clientCare->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-7 mb-3">
                            <label class="font-weight-bold">Naran Servisu / Ofisiál <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $clientCare->name) }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-5 mb-3">
                            <label class="font-weight-bold">Departamentu / Kategoria</label>
                            <input type="text" name="department" class="form-control" value="{{ old('department', $clientCare->department) }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="font-weight-bold">Númeru WhatsApp (+670) <span class="text-danger">*</span></label>
                            <input type="text" name="whatsapp_number" class="form-control @error('whatsapp_number') is-invalid @enderror" value="{{ old('whatsapp_number', $clientCare->whatsapp_number) }}" required>
                            @error('whatsapp_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="font-weight-bold">Email (Opsionál)</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $clientCare->email) }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="font-weight-bold">Sukursál (Opsionál)</label>
                            <select name="branch_id" class="form-control">
                                <option value="">-- Sukursál Hotu (Jerál) --</option>
                                @foreach($branches as $b)
                                    <option value="{{ $b->id }}" {{ (string) old('branch_id', $clientCare->branch_id) === (string) $b->id ? 'selected' : '' }}>
                                        {{ $b->name }} ({{ $b->code }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="font-weight-bold">Oras Atendimentu</label>
                            <input type="text" name="operating_hours" class="form-control" value="{{ old('operating_hours', $clientCare->operating_hours) }}">
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="font-weight-bold">Ordem</label>
                            <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $clientCare->sort_order) }}" min="0">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="font-weight-bold">Mensajen Automátiku WhatsApp</label>
                            <textarea name="default_message" class="form-control" rows="2">{{ old('default_message', $clientCare->default_message) }}</textarea>
                            <small class="text-muted">Link preview: <a href="{{ $clientCare->whatsapp_url }}" target="_blank" class="text-success">{{ $clientCare->whatsapp_url }}</a></small>
                        </div>
                        <div class="col-md-6">
                            <div class="custom-control custom-switch">
                                <input type="checkbox" name="is_primary" class="custom-control-input" id="isPrimarySwitch" value="1" {{ old('is_primary', $clientCare->is_primary) ? 'checked' : '' }}>
                                <label class="custom-control-label font-weight-bold" for="isPrimarySwitch">Kontaktu Utama (mosu iha Footer)</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="custom-control custom-switch">
                                <input type="checkbox" name="is_active" class="custom-control-input" id="isActiveSwitch" value="1" {{ old('is_active', $clientCare->is_active) ? 'checked' : '' }}>
                                <label class="custom-control-label font-weight-bold" for="isActiveSwitch">Ativu (mosu iha Frontpage)</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-light text-right">
                    <a href="{{ route('admin.client_cares.index') }}" class="btn btn-secondary mr-2">Kansela</a>
                    <button type="submit" class="btn btn-warning px-4 font-weight-bold">
                        <i class="fas fa-save mr-1"></i> Salva Modifikasaun
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
