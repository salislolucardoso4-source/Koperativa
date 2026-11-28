@extends('layouts.admin')

@section('title', 'Proposta Kréditu Foun')
@section('page-title', 'Formuláriu Aplikasaun Kréditu Foun')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.loans.index') }}">Kréditu</a></li>
    <li class="breadcrumb-item active">Proposta Foun</li>
@endsection

@section('content')
<div class="card card-outline card-primary shadow-sm">
    <div class="card-header">
        <h3 class="card-title font-weight-bold">
            <i class="fas fa-plus-circle mr-1 text-primary"></i> Submete Proposta Kréditu Membru
        </h3>
    </div>
    <form action="{{ route('admin.loans.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="card-body">
            <!-- Part 1: Member & Product -->
            <h5 class="text-primary font-weight-bold border-bottom pb-2 mb-3">
                <i class="fas fa-user-check mr-1"></i> 1. Hili Membru & Produtu Kréditu
            </h5>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label font-weight-bold">Membru Rejistadu (Ativu) <span class="text-danger">*</span></label>
                    <select name="member_id" class="form-control" required>
                        <option value="">-- Hili Membru --</option>
                        @foreach($members as $m)
                            <option value="{{ $m->id }}" {{ old('member_id') == $m->id ? 'selected' : '' }}>
                                {{ $m->cif_number }} - {{ $m->full_name }} ({{ $m->branch->name ?? '-' }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label font-weight-bold">Produtu Kréditu <span class="text-danger">*</span></label>
                    <select name="loan_product_id" class="form-control" required id="product-select" onchange="updateProductInfo()">
                        <option value="">-- Hili Produtu --</option>
                        @foreach($products as $p)
                            <option value="{{ $p->id }}"
                                data-min="{{ $p->min_amount }}"
                                data-max="{{ $p->max_amount }}"
                                data-mintenor="{{ $p->min_tenor_months }}"
                                data-maxtenor="{{ $p->max_tenor_months }}"
                                data-rate="{{ $p->interest_rate_monthly }}"
                                data-method="{{ strtoupper($p->interest_method->value) }}"
                                data-admin="{{ $p->admin_fee_percent }}"
                                {{ old('loan_product_id') == $p->id ? 'selected' : '' }}>
                                {{ $p->name }} ({{ strtoupper($p->interest_method->value) }} - {{ $p->interest_rate_monthly }}%/fulan)
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Product info banner -->
            <div id="product-info-box" class="callout callout-info d-none mb-3">
                <h6 class="font-weight-bold mb-1"><i class="fas fa-info-circle mr-1"></i> Parámetru Produtu:</h6>
                <div class="row small text-muted">
                    <div class="col-md-3">Montante: <b id="prod-amount-range" class="text-dark"></b></div>
                    <div class="col-md-3">Prazu: <b id="prod-tenor-range" class="text-dark"></b></div>
                    <div class="col-md-3">Taxa Funan: <b id="prod-rate" class="text-dark"></b></div>
                    <div class="col-md-3">Taxa Admin: <b id="prod-admin" class="text-dark"></b></div>
                </div>
            </div>

            <!-- Part 2: Amount, Tenor & Purpose -->
            <h5 class="text-primary font-weight-bold border-bottom pb-2 mb-3 mt-4">
                <i class="fas fa-money-check-alt mr-1"></i> 2. Detallu Emprestimu
            </h5>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label font-weight-bold">Montante Kréditu ($ USD) <span class="text-danger">*</span></label>
                    <div class="input-group input-group-lg">
                        <div class="input-group-prepend"><span class="input-group-text bg-primary text-white font-weight-bold">$</span></div>
                        <input type="number" step="0.01" name="principal_amount" class="form-control font-weight-bold text-primary" value="{{ old('principal_amount', '1000.00') }}" required>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label font-weight-bold">Prazu Kréditu (Fulan) <span class="text-danger">*</span></label>
                    <input type="number" name="tenor_months" class="form-control form-control-lg" value="{{ old('tenor_months', '6') }}" min="1" max="120" required>
                </div>
                <div class="col-md-12 mb-3">
                    <label class="form-label font-weight-bold">Objetivu / Planu Uzu Kréditu <span class="text-danger">*</span></label>
                    <textarea name="purpose" class="form-control" rows="3" placeholder="Esplika razaun no planu negosiu ka nesesidade ba emprestimu ne'e..." required>{{ old('purpose') }}</textarea>
                </div>
            </div>

            <!-- Part 3: Collaterals / Garantia -->
            <h5 class="text-primary font-weight-bold border-bottom pb-2 mb-3 mt-4">
                <i class="fas fa-shield-alt mr-1"></i> 3. Garantia Kréditu (Collateral)
            </h5>
            <div id="collateral-container">
                <div class="border rounded p-3 mb-3 collateral-row bg-light">
                    <div class="row">
                        <div class="col-md-3 mb-2">
                            <label class="font-weight-bold small">Tipu Garantia <span class="text-danger">*</span></label>
                            <select name="collaterals[0][type]" class="form-control form-control-sm" required>
                                <option value="sertifikadu_rai">Sertifikadu Rai / Uma</option>
                                <option value="bpkb_veikulu">Dokumentu Kareta / Motor</option>
                                <option value="konsignasaun_salariu">Konsignasaun Saláriu</option>
                                <option value="avalista">Avalista / Fiador</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-2">
                            <label class="font-weight-bold small">Naran Nain ba Garantia <span class="text-danger">*</span></label>
                            <input type="text" name="collaterals[0][owner_name]" class="form-control form-control-sm" placeholder="Naran tuir dokumentu" required>
                        </div>
                        <div class="col-md-3 mb-2">
                            <label class="font-weight-bold small">Valór Estimadu ($ USD) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="collaterals[0][estimated_value]" class="form-control form-control-sm" placeholder="Ex: 2000.00" required>
                        </div>
                        <div class="col-md-3 mb-2">
                            <label class="font-weight-bold small">Upload Scan Dokumentu</label>
                            <input type="file" name="collaterals[0][document]" class="form-control-file border bg-white p-1" accept="image/*,.pdf">
                        </div>
                        <div class="col-md-12 mb-1">
                            <label class="font-weight-bold small">Deskrisaun Garantia</label>
                            <input type="text" name="collaterals[0][description]" class="form-control form-control-sm" placeholder="Ex: Motor Honda Beat chapa matricula D-1234, sertifikadu rai luan 500m2...">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer bg-light text-right">
            <a href="{{ route('admin.loans.index') }}" class="btn btn-secondary mr-2">Kansela</a>
            <button type="submit" class="btn btn-primary px-4 font-weight-bold">
                <i class="fas fa-paper-plane mr-1"></i> Submete Proposta Kréditu
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
function updateProductInfo() {
    const sel = document.getElementById('product-select');
    const selected = sel.options[sel.selectedIndex];
    const box = document.getElementById('product-info-box');

    if (selected && selected.value) {
        document.getElementById('prod-amount-range').innerText = '$' + Number(selected.getAttribute('data-min')).toLocaleString() + ' - $' + Number(selected.getAttribute('data-max')).toLocaleString();
        document.getElementById('prod-tenor-range').innerText = selected.getAttribute('data-mintenor') + ' - ' + selected.getAttribute('data-maxtenor') + ' fulan';
        document.getElementById('prod-rate').innerText = selected.getAttribute('data-rate') + '%/fulan (' + selected.getAttribute('data-method') + ')';
        document.getElementById('prod-admin').innerText = selected.getAttribute('data-admin') + '%';
        box.classList.remove('d-none');
    } else {
        box.classList.add('d-none');
    }
}
document.addEventListener('DOMContentLoaded', updateProductInfo);
</script>
@endpush
