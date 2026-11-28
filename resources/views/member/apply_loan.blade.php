@extends('layouts.member')

@section('title', 'Husu Kréditu Foun')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex align-items-center mb-3">
            <a href="{{ route('member.loans') }}" class="btn btn-sm btn-outline-secondary rounded-pill me-2">
                <i class="fa-solid fa-arrow-left me-1"></i> Fila
            </a>
            <h3 class="fw-bold text-dark mb-0">Formuláriu Proposta Kréditu Foun</h3>
        </div>

        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
            <form action="{{ route('member.apply_loan.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="alert alert-info border-0 rounded-3 mb-4">
                    <i class="fa-solid fa-circle-info me-1"></i>
                    Favor prenxe proposta kréditu tuir nesesidade loloos. Ekipa kooperativa husi sukursál <b>{{ $member->branch->name }}</b> sei analiza no halo survey antes aprova.
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Produtu Kréditu <span class="text-danger">*</span></label>
                    <select name="loan_product_id" class="form-select form-select-lg" required id="product-select" onchange="updateProductSpecs()">
                        <option value="">-- Hili Produtu Kréditu --</option>
                        @foreach($products as $p)
                            <option value="{{ $p->id }}"
                                data-min="{{ $p->min_amount }}"
                                data-max="{{ $p->max_amount }}"
                                data-mintenor="{{ $p->min_tenor_months }}"
                                data-maxtenor="{{ $p->max_tenor_months }}"
                                data-rate="{{ $p->interest_rate_monthly }}"
                                data-method="{{ strtoupper($p->interest_method->value) }}"
                                {{ old('loan_product_id') == $p->id ? 'selected' : '' }}>
                                {{ $p->name }} ({{ strtoupper($p->interest_method->value) }} - {{ $p->interest_rate_monthly }}%/fulan)
                            </option>
                        @endforeach
                    </select>
                </div>

                <div id="specs-box" class="p-3 bg-light rounded-3 mb-3 d-none">
                    <div class="row small text-muted">
                        <div class="col-6 mb-1">Montante: <b class="text-dark" id="spec-amount"></b></div>
                        <div class="col-6 mb-1 text-end">Prazu: <b class="text-dark" id="spec-tenor"></b></div>
                        <div class="col-6">Taxa Funan: <b class="text-dark" id="spec-rate"></b></div>
                        <div class="col-6 text-end">Métodu: <b class="text-dark" id="spec-method"></b></div>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Montante Kréditu ($ USD) <span class="text-danger">*</span></label>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-light fw-bold">$</span>
                            <input type="number" step="0.01" name="principal_amount" class="form-control fw-bold" value="{{ old('principal_amount', '500.00') }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Prazu Emprestimu (Fulan) <span class="text-danger">*</span></label>
                        <input type="number" name="tenor_months" class="form-control form-control-lg" value="{{ old('tenor_months', '6') }}" min="1" max="120" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Objetivu / Planu Uzu Kréditu <span class="text-danger">*</span></label>
                    <textarea name="purpose" class="form-control" rows="3" placeholder="Esplika razaun no planu negosiu ka nesesidade ba emprestimu ne'e..." required>{{ old('purpose') }}</textarea>
                </div>

                <h5 class="fw-bold text-dark border-bottom pb-2 mt-4 mb-3">
                    <i class="fa-solid fa-shield-halved text-emerald me-1"></i> Garantia Kréditu (Collateral)
                </h5>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Tipu Garantia <span class="text-danger">*</span></label>
                        <select name="collateral_type" class="form-select" required>
                            <option value="sertifikadu_rai">Sertifikadu Rai / Uma</option>
                            <option value="bpkb_veikulu">Dokumentu Kareta / Motor</option>
                            <option value="konsignasaun_salariu">Konsignasaun Saláriu</option>
                            <option value="avalista">Avalista / Fiador</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Naran Nain ba Garantia <span class="text-danger">*</span></label>
                        <input type="text" name="collateral_owner" class="form-control" value="{{ old('collateral_owner', $member->full_name) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Valór Estimadu ($ USD) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" name="collateral_value" class="form-control" value="{{ old('collateral_value', '1000.00') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Upload Scan Dokumentu Garantia</label>
                        <input type="file" name="collateral_document" class="form-control" accept="image/*,.pdf">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold">Deskrisaun Garantia</label>
                        <input type="text" name="collateral_description" class="form-control" placeholder="Detallu garantia..." value="{{ old('collateral_description') }}">
                    </div>
                </div>

                <div class="mt-4 text-end">
                    <a href="{{ route('member.loans') }}" class="btn btn-light rounded-pill px-4 me-2">Kansela</a>
                    <button type="submit" class="btn btn-emerald rounded-pill px-5 py-2 fw-bold shadow">
                        <i class="fa-solid fa-paper-plane me-1"></i> Submete Proposta Agora
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function updateProductSpecs() {
    const sel = document.getElementById('product-select');
    const selected = sel.options[sel.selectedIndex];
    const box = document.getElementById('specs-box');

    if (selected && selected.value) {
        document.getElementById('spec-amount').innerText = '$' + Number(selected.getAttribute('data-min')).toLocaleString() + ' - $' + Number(selected.getAttribute('data-max')).toLocaleString();
        document.getElementById('spec-tenor').innerText = selected.getAttribute('data-mintenor') + ' - ' + selected.getAttribute('data-maxtenor') + ' fulan';
        document.getElementById('spec-rate').innerText = selected.getAttribute('data-rate') + '%/fulan';
        document.getElementById('spec-method').innerText = selected.getAttribute('data-method');
        box.classList.remove('d-none');
    } else {
        box.classList.add('d-none');
    }
}
document.addEventListener('DOMContentLoaded', updateProductSpecs);
</script>
@endpush
