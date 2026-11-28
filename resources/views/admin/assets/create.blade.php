@extends('layouts.admin')

@section('title', 'Rejista Aset Foun')
@section('page-title', 'Rejista Aset Foun')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.assets.index') }}">Aset</a></li>
    <li class="breadcrumb-item active">Rejista Foun</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-9">
            <div class="card card-outline card-success">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold">Formuláriu Rejistu Aset Kooperativa</h3>
                </div>
                <form action="{{ route('admin.assets.store') }}" method="POST">
                    @csrf
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label for="branch_id">Sukursál <span class="text-danger">*</span></label>
                                <select name="branch_id" id="branch_id" class="form-control @error('branch_id') is-invalid @enderror" required>
                                    @foreach($branches as $b)
                                        <option value="{{ $b->id }}" {{ old('branch_id') == $b->id ? 'selected' : '' }}>
                                            {{ $b->name }} ({{ $b->code }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('branch_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            </div>

                            <div class="col-md-6 form-group">
                                <label for="category">Kategoria Aset <span class="text-danger">*</span></label>
                                <select name="category" id="category" class="form-control @error('category') is-invalid @enderror" required>
                                    <option value="Veíkulu (Transporte)">Veíkulu (Transporte)</option>
                                    <option value="Edifísiu / Salaun">Edifísiu / Salaun Reuniaun</option>
                                    <option value="Máquina / Ekipamentu Agrikultura">Máquina / Ekipamentu Agrikultura</option>
                                    <option value="Sound System & Eventu">Sound System & Eventu</option>
                                    <option value="Tenda & Kadeira">Tenda & Kadeira</option>
                                    <option value="Seluk">Seluk</option>
                                </select>
                                @error('category')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            </div>

                            <div class="col-md-12 form-group">
                                <label for="name">Naran Kompletu Aset <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Ezemplu: Karreta Pick-Up Hilux, Trator Kubota, Salaun Serbaguna" required>
                                @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            </div>

                            <div class="col-md-4 form-group">
                                <label for="purchase_date">Data Sosa / Akizisaun</label>
                                <input type="date" name="purchase_date" id="purchase_date" class="form-control" value="{{ old('purchase_date', date('Y-m-d')) }}">
                            </div>

                            <div class="col-md-4 form-group">
                                <label for="purchase_cost">Presu Sosa ($ USD) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" name="purchase_cost" id="purchase_cost" class="form-control @error('purchase_cost') is-invalid @enderror" value="{{ old('purchase_cost', '0.00') }}" required>
                                @error('purchase_cost')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            </div>

                            <div class="col-md-4 form-group">
                                <label for="condition">Kondisaun Fisiku <span class="text-danger">*</span></label>
                                <select name="condition" id="condition" class="form-control" required>
                                    <option value="Di'ak Tebes (Kondisi Baru)">Di'ak Tebes (Kondisi Baru)</option>
                                    <option value="Di'ak (Normal)">Di'ak (Normal)</option>
                                    <option value="Razoavel (Layak Pakai)">Razoavel (Layak Pakai)</option>
                                    <option value="Presiza Hadi'a">Presiza Hadi'a</option>
                                </select>
                            </div>

                            <div class="col-md-6 form-group">
                                <label for="rental_rate_daily">Tarifa Aluga ba Loron ($ USD) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" name="rental_rate_daily" id="rental_rate_daily" class="form-control @error('rental_rate_daily') is-invalid @enderror" value="{{ old('rental_rate_daily', '25.00') }}" required>
                                @error('rental_rate_daily')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            </div>

                            <div class="col-md-6 form-group">
                                <label for="rental_rate_hourly">Tarifa Aluga ba Oras ($ USD)</label>
                                <input type="number" step="0.01" name="rental_rate_hourly" id="rental_rate_hourly" class="form-control" value="{{ old('rental_rate_hourly', '5.00') }}">
                            </div>

                            <div class="col-md-12 form-group">
                                <label for="description">Deskrisaun & Spesifikasaun</label>
                                <textarea name="description" id="description" rows="3" class="form-control" placeholder="Numeru plat, serial number, fasilidade, dll.">{{ old('description') }}</textarea>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <a href="{{ route('admin.assets.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left mr-1"></i> Fila
                        </a>
                        <button type="submit" class="btn btn-emerald">
                            <i class="fas fa-save mr-1"></i> Rai Dadus Aset
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
