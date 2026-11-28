@extends('layouts.admin')

@section('title', 'Levantamentu Poupança')
@section('page-title', 'Formuláriu Levantamentu Poupança (Tarik Tunai)')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.savings.index') }}">Poupança</a></li>
    <li class="breadcrumb-item active">Levantamentu</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card card-outline card-danger shadow-sm">
            <div class="card-header">
                <h3 class="card-title font-weight-bold">
                    <i class="fas fa-minus-circle mr-1 text-danger"></i> Transasaun Levantamentu Poupança
                </h3>
            </div>
            <form action="{{ route('admin.savings.withdrawal.store') }}" method="POST">
                @csrf
                <input type="hidden" name="type" value="withdrawal">
                <div class="card-body">
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle mr-1"></i>
                        Levantamentu bele hala'o de'it ba konta ne'ebé iha estatutu <b>withdrawable</b> (ezemplu: Poupança Voluntária / Sukarela) no saldu sufisiente.
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label font-weight-bold">Hili Konta Poupança Membru <span class="text-danger">*</span></label>
                        <select name="member_saving_id" class="form-control form-control-lg" required id="saving-select" onchange="showSavingDetails()">
                            <option value="">-- Hili Konta Poupança --</option>
                            @foreach($savings as $sv)
                                <option value="{{ $sv->id }}"
                                    data-balance="{{ $sv->balance }}"
                                    data-member="{{ $sv->member->full_name }}"
                                    data-cif="{{ $sv->member->cif_number }}"
                                    data-type="{{ $sv->savingType->name }}"
                                    {{ (old('member_saving_id') == $sv->id || ($selectedSaving && $selectedSaving->id == $sv->id)) ? 'selected' : '' }}>
                                    {{ $sv->account_number }} - {{ $sv->member->full_name }} ({{ $sv->savingType->name }}) - Saldu: ${{ number_format((float)$sv->balance, 2) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div id="saving-info-box" class="callout callout-danger d-none mb-3">
                        <h6 class="font-weight-bold mb-1" id="info-member-name">Naran Membru</h6>
                        <p class="mb-0 text-muted small">
                            CIF: <span id="info-cif" class="font-weight-bold"></span> |
                            Tipu: <span id="info-type" class="font-weight-bold"></span> |
                            Saldu Disponivel: <span id="info-balance" class="font-weight-bold text-danger h6 mb-0"></span>
                        </p>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label font-weight-bold">Montante Levantamentu ($ USD) <span class="text-danger">*</span></label>
                        <div class="input-group input-group-lg">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-danger text-white font-weight-bold">$</span>
                            </div>
                            <input type="number" step="0.01" min="0.01" name="amount" class="form-control font-weight-bold text-danger" value="{{ old('amount') }}" placeholder="0.00" required>
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label font-weight-bold">Nota / Referénsia Tranzasaun</label>
                        <input type="text" name="reference_note" class="form-control" value="{{ old('reference_note', 'Levantamentu Poupança') }}" placeholder="Ex: Tarik tunai ba nesesidade...">
                    </div>
                </div>
                <div class="card-footer bg-light text-right">
                    <a href="{{ route('admin.savings.index') }}" class="btn btn-secondary mr-2">Kansela</a>
                    <button type="submit" class="btn btn-danger px-4 font-weight-bold">
                        <i class="fas fa-money-bill-wave mr-1"></i> Konfirma & Foti Osan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function showSavingDetails() {
    const sel = document.getElementById('saving-select');
    const selected = sel.options[sel.selectedIndex];
    const box = document.getElementById('saving-info-box');

    if (selected && selected.value) {
        document.getElementById('info-member-name').innerText = selected.getAttribute('data-member');
        document.getElementById('info-cif').innerText = selected.getAttribute('data-cif');
        document.getElementById('info-type').innerText = selected.getAttribute('data-type');
        document.getElementById('info-balance').innerText = '$' + Number(selected.getAttribute('data-balance')).toLocaleString('en-US', {minimumFractionDigits: 2});
        box.classList.remove('d-none');
    } else {
        box.classList.add('d-none');
    }
}
document.addEventListener('DOMContentLoaded', showSavingDetails);
</script>
@endpush
