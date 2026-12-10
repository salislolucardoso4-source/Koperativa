@extends('layouts.admin')

@section('title', 'Depózitu Poupança')
@section('page-title', 'Formuláriu Depózitu Poupança (Setor Tunai)')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.savings.index') }}">Poupança</a></li>
    <li class="breadcrumb-item active">Depózitu</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card card-outline card-success shadow-sm">
            <div class="card-header">
                <h3 class="card-title font-weight-bold">
                    <i class="fas fa-plus-circle mr-1 text-success"></i> Transasaun Depózitu Poupança
                </h3>
            </div>
            <form action="{{ route('admin.savings.deposit.store') }}" method="POST">
                @csrf
                <input type="hidden" name="type" value="deposit">
                <div class="card-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle mr-1"></i>
                        Depózitu poupança sei aumenta saldu konta ho presizaun no jera automátiku <b>Jurnál Jerál (Debit 1-101 Kaixa | Credit 2-10x Poupança)</b>.
                    </div>

                    @php
                        $selectedTypeId = old('saving_type_id', $selectedSaving?->saving_type_id);
                    @endphp

                    <div class="form-group mb-3">
                        <label class="form-label font-weight-bold">
                            Tipu Poupança (Tipe Simpanan)
                        </label>
                        <select name="saving_type_id" class="form-control" id="saving-type-filter" onchange="filterSavingsByType()">
                            <option value="">-- Tipu Poupança Hotu (Semua Tipe Simpanan) --</option>
                            @foreach($savingTypes as $st)
                                <option value="{{ $st->id }}"
                                    data-code="{{ $st->code }}"
                                    data-min="{{ $st->min_deposit }}"
                                    data-rate="{{ $st->annual_interest_rate }}"
                                    {{ (string) $selectedTypeId === (string) $st->id ? 'selected' : '' }}>
                                    {{ $st->name }} (Min: ${{ number_format((float) $st->min_deposit, 2) }}{{ (float) $st->annual_interest_rate > 0 ? ' · Funan ' . number_format((float) $st->annual_interest_rate, 2) . '%/tinan' : '' }})
                                </option>
                            @endforeach
                        </select>
                        <small class="form-text text-muted" id="saving-type-count-hint">
                            Hili tipu poupança atu filtra konta membru sira tuir kategoria simpanan.
                        </small>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label font-weight-bold">Hili Konta Poupança Membru <span class="text-danger">*</span></label>
                        <select name="member_saving_id" class="form-control" required id="saving-select" onchange="showSavingDetails()">
                            <option value="">-- Hili Konta Poupança --</option>
                            @foreach($savings as $sv)
                                <option value="{{ $sv->id }}"
                                    data-type-id="{{ $sv->saving_type_id }}"
                                    data-balance="{{ $sv->balance }}"
                                    data-member="{{ $sv->member->full_name }}"
                                    data-cif="{{ $sv->member->cif_number }}"
                                    data-type="{{ $sv->savingType->name }}"
                                    data-min="{{ $sv->savingType->min_deposit }}"
                                    {{ (old('member_saving_id') == $sv->id || ($selectedSaving && $selectedSaving->id == $sv->id)) ? 'selected' : '' }}>
                                    {{ $sv->account_number }} - {{ $sv->member->full_name }} ({{ $sv->savingType->name }}) - Saldu: ${{ number_format((float)$sv->balance, 2) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div id="saving-info-box" class="callout callout-success d-none mb-3">
                        <h6 class="font-weight-bold mb-1" id="info-member-name">Naran Membru</h6>
                        <p class="mb-0 text-muted small">
                            CIF: <span id="info-cif" class="font-weight-bold"></span> |
                            Tipu: <span id="info-type" class="font-weight-bold"></span> |
                            Saldu Atuál: <span id="info-balance" class="font-weight-bold text-success h6 mb-0"></span> |
                            Mínimu Depózitu: <span id="info-min" class="font-weight-bold"></span>
                        </p>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label font-weight-bold">Montante Depózitu ($ USD) <span class="text-danger">*</span></label>
                        <div class="input-group input-group-lg">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-success text-white font-weight-bold">$</span>
                            </div>
                            <input type="number" step="0.01" min="0.01" name="amount" class="form-control font-weight-bold text-success" value="{{ old('amount') }}" placeholder="0.00" required>
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label font-weight-bold">Nota / Referénsia Tranzasaun</label>
                        <input type="text" name="reference_note" class="form-control" value="{{ old('reference_note', 'Depózitu Poupança') }}" placeholder="Ex: Setor tunai ba poupança...">
                    </div>
                </div>
                <div class="card-footer bg-light text-right">
                    <a href="{{ route('admin.savings.index') }}" class="btn btn-secondary mr-2">Kansela</a>
                    <button type="submit" class="btn btn-success px-4 font-weight-bold">
                        <i class="fas fa-check-circle mr-1"></i> Konfirma & Grava Depózitu
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let cachedSavingOptions = [];

function filterSavingsByType(preserveSelection = false) {
    const typeSelect = document.getElementById('saving-type-filter');
    const savingSelect = document.getElementById('saving-select');
    const hint = document.getElementById('saving-type-count-hint');
    const selectedTypeId = typeSelect ? typeSelect.value : '';
    const currentValue = preserveSelection ? savingSelect.value : '';

    savingSelect.innerHTML = '<option value="">-- Hili Konta Poupança --</option>';

    let matchedCount = 0;
    cachedSavingOptions.forEach(optData => {
        if (!selectedTypeId || String(optData.typeId) === String(selectedTypeId)) {
            const opt = document.createElement('option');
            opt.value = optData.value;
            opt.textContent = optData.text;
            opt.setAttribute('data-type-id', optData.typeId);
            opt.setAttribute('data-balance', optData.balance);
            opt.setAttribute('data-member', optData.member);
            opt.setAttribute('data-cif', optData.cif);
            opt.setAttribute('data-type', optData.type);
            opt.setAttribute('data-min', optData.min);
            if (currentValue && String(optData.value) === String(currentValue)) {
                opt.selected = true;
            }
            savingSelect.appendChild(opt);
            matchedCount++;
        }
    });

    if (hint) {
        if (selectedTypeId) {
            hint.innerHTML = `<i class="fas fa-filter text-success mr-1"></i> Hatudu <strong>${matchedCount}</strong> konta poupança ba tipu ne'ebé hili.`;
        } else {
            hint.innerHTML = `Hili tipu poupança atu filtra konta membru sira (${matchedCount} konta ativu hotu).`;
        }
    }

    showSavingDetails();
}

function showSavingDetails() {
    const sel = document.getElementById('saving-select');
    const selected = sel.options[sel.selectedIndex];
    const box = document.getElementById('saving-info-box');
    const amountInput = document.querySelector('input[name="amount"]');

    if (selected && selected.value) {
        document.getElementById('info-member-name').innerText = selected.getAttribute('data-member');
        document.getElementById('info-cif').innerText = selected.getAttribute('data-cif');
        document.getElementById('info-type').innerText = selected.getAttribute('data-type');
        document.getElementById('info-balance').innerText = '$' + Number(selected.getAttribute('data-balance')).toLocaleString('en-US', {minimumFractionDigits: 2});
        const minVal = Number(selected.getAttribute('data-min'));
        document.getElementById('info-min').innerText = '$' + minVal.toLocaleString('en-US', {minimumFractionDigits: 2});
        if (amountInput && minVal > 0) {
            amountInput.placeholder = minVal.toFixed(2);
        }
        box.classList.remove('d-none');
    } else {
        box.classList.add('d-none');
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const savingSelect = document.getElementById('saving-select');
    cachedSavingOptions = Array.from(savingSelect.options)
        .filter(opt => opt.value !== '')
        .map(opt => ({
            value: opt.value,
            text: opt.textContent,
            typeId: opt.getAttribute('data-type-id'),
            balance: opt.getAttribute('data-balance'),
            member: opt.getAttribute('data-member'),
            cif: opt.getAttribute('data-cif'),
            type: opt.getAttribute('data-type'),
            min: opt.getAttribute('data-min'),
        }));

    filterSavingsByType(true);
});
</script>
@endpush
