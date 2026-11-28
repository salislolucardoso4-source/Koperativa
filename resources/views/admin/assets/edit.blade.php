@extends('layouts.admin')

@section('title', 'Edita Aset Kooperativa')
@section('page-title', 'Edita Aset Kooperativa')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.assets.index') }}">Aset</a></li>
    <li class="breadcrumb-item active">Edita {{ $asset->asset_code }}</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-9">
            <div class="card card-outline card-success">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold">Edita Dadus Aset: {{ $asset->name }} ({{ $asset->asset_code }})</h3>
                </div>
                <form action="{{ route('admin.assets.update', $asset->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label for="category">Kategoria Aset <span class="text-danger">*</span></label>
                                <select name="category" id="category" class="form-control" required>
                                    @foreach(['Veíkulu (Transporte)', 'Edifísiu / Salaun', 'Máquina / Ekipamentu Agrikultura', 'Sound System & Eventu', 'Tenda & Kadeira', 'Seluk'] as $cat)
                                        <option value="{{ $cat }}" {{ old('category', $asset->category) == $cat ? 'selected' : '' }}>
                                            {{ $cat }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 form-group">
                                <label for="status">Status Aset <span class="text-danger">*</span></label>
                                <select name="status" id="status" class="form-control" required>
                                    <option value="available" {{ old('status', $asset->status) == 'available' ? 'selected' : '' }}>Disponivel</option>
                                    <option value="rented" {{ old('status', $asset->status) == 'rented' ? 'selected' : '' }}>Alugadu (Rented)</option>
                                    <option value="maintenance" {{ old('status', $asset->status) == 'maintenance' ? 'selected' : '' }}>Manutensaun</option>
                                    <option value="damaged" {{ old('status', $asset->status) == 'damaged' ? 'selected' : '' }}>Aat / Rusak</option>
                                    <option value="disposed" {{ old('status', $asset->status) == 'disposed' ? 'selected' : '' }}>Taka / Disposed</option>
                                </select>
                            </div>

                            <div class="col-md-12 form-group">
                                <label for="name">Naran Kompletu Aset <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $asset->name) }}" required>
                            </div>

                            <div class="col-md-4 form-group">
                                <label for="purchase_date">Data Sosa</label>
                                <input type="date" name="purchase_date" id="purchase_date" class="form-control" value="{{ old('purchase_date', $asset->purchase_date?->format('Y-m-d')) }}">
                            </div>

                            <div class="col-md-4 form-group">
                                <label for="purchase_cost">Presu Sosa ($ USD) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" name="purchase_cost" id="purchase_cost" class="form-control" value="{{ old('purchase_cost', $asset->purchase_cost) }}" required>
                            </div>

                            <div class="col-md-4 form-group">
                                <label for="condition">Kondisaun Fisiku <span class="text-danger">*</span></label>
                                <input type="text" name="condition" id="condition" class="form-control" value="{{ old('condition', $asset->condition) }}" required>
                            </div>

                            <div class="col-md-6 form-group">
                                <label for="rental_rate_daily">Tarifa Aluga ba Loron ($ USD) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" name="rental_rate_daily" id="rental_rate_daily" class="form-control" value="{{ old('rental_rate_daily', $asset->rental_rate_daily) }}" required>
                            </div>

                            <div class="col-md-6 form-group">
                                <label for="rental_rate_hourly">Tarifa Aluga ba Oras ($ USD)</label>
                                <input type="number" step="0.01" name="rental_rate_hourly" id="rental_rate_hourly" class="form-control" value="{{ old('rental_rate_hourly', $asset->rental_rate_hourly) }}">
                            </div>

                            <div class="col-md-12 form-group">
                                <label for="description">Deskrisaun & Spesifikasaun</label>
                                <textarea name="description" id="description" rows="3" class="form-control">{{ old('description', $asset->description) }}</textarea>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <a href="{{ route('admin.assets.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left mr-1"></i> Fila
                        </a>
                        <button type="submit" class="btn btn-emerald">
                            <i class="fas fa-save mr-1"></i> Atualiza Dadus
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
