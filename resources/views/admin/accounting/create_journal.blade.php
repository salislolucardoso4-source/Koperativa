@extends('layouts.admin')

@section('title', 'Kria Jurnál Manuál')
@section('page-title', 'Kria Jurnál Jerál Manuál')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.accounting.journals') }}">Jurnál</a></li>
    <li class="breadcrumb-item active">Kria Manuál</li>
@endsection

@section('content')
<div class="card card-outline card-info shadow-sm">
    <div class="card-header">
        <h3 class="card-title font-weight-bold">
            <i class="fas fa-edit mr-1 text-info"></i> Formuláriu Jurnál Manuál (Double-Entry Bookkeeping)
        </h3>
    </div>
    <form action="{{ route('admin.accounting.journals.store') }}" method="POST" id="journal-form" onsubmit="return validateBalance()">
        @csrf
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label font-weight-bold">Sukursál <span class="text-danger">*</span></label>
                    <select name="branch_id" class="form-control" required>
                        @foreach($branches as $b)
                            <option value="{{ $b->id }}" {{ old('branch_id') == $b->id ? 'selected' : '' }}>
                                {{ $b->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label font-weight-bold">Data Jurnál <span class="text-danger">*</span></label>
                    <input type="date" name="journal_date" class="form-control" value="{{ old('journal_date', date('Y-m-d')) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label font-weight-bold">Deskrisaun Tranzasaun <span class="text-danger">*</span></label>
                    <input type="text" name="description" class="form-control" value="{{ old('description') }}" placeholder="Ex: Ajustamentu kaixa, selu despeza operasionál..." required>
                </div>
            </div>

            <h5 class="font-weight-bold text-dark border-bottom pb-2 mt-4 mb-3 d-flex justify-content-between align-items-center">
                <span><i class="fas fa-list mr-1"></i> Liña Jurnál (Debit & Credit)</span>
                <button type="button" class="btn btn-outline-success btn-sm" onclick="addRow()">
                    <i class="fas fa-plus mr-1"></i> Aumenta Liña
                </button>
            </h5>

            <div class="table-responsive">
                <table class="table table-bordered" id="journal-table">
                    <thead class="bg-light">
                        <tr>
                            <th style="width: 45%;">Konta Kontabilidade (COA) <span class="text-danger">*</span></th>
                            <th style="width: 25%;" class="text-right">Debit ($ USD)</th>
                            <th style="width: 25%;" class="text-right">Credit ($ USD)</th>
                            <th style="width: 5%;" class="text-center">Asaun</th>
                        </tr>
                    </thead>
                    <tbody id="journal-rows">
                        <!-- Line 1: Debit -->
                        <tr>
                            <td>
                                <select name="entries[0][coa_id]" class="form-control" required>
                                    <option value="">-- Hili Konta COA --</option>
                                    @foreach($accounts as $acc)
                                        <option value="{{ $acc->id }}">{{ $acc->code }} - {{ $acc->name }} ({{ strtoupper($acc->type->value ?? $acc->type) }})</option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <input type="number" step="0.01" min="0" name="entries[0][debit]" class="form-control text-right debit-input" value="0.00" onkeyup="calcTotals()">
                            </td>
                            <td>
                                <input type="number" step="0.01" min="0" name="entries[0][credit]" class="form-control text-right credit-input" value="0.00" onkeyup="calcTotals()">
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-danger btn-xs" onclick="removeRow(this)" disabled><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>
                        <!-- Line 2: Credit -->
                        <tr>
                            <td>
                                <select name="entries[1][coa_id]" class="form-control" required>
                                    <option value="">-- Hili Konta COA --</option>
                                    @foreach($accounts as $acc)
                                        <option value="{{ $acc->id }}">{{ $acc->code }} - {{ $acc->name }} ({{ strtoupper($acc->type->value ?? $acc->type) }})</option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <input type="number" step="0.01" min="0" name="entries[1][debit]" class="form-control text-right debit-input" value="0.00" onkeyup="calcTotals()">
                            </td>
                            <td>
                                <input type="number" step="0.01" min="0" name="entries[1][credit]" class="form-control text-right credit-input" value="0.00" onkeyup="calcTotals()">
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-danger btn-xs" onclick="removeRow(this)" disabled><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>
                    </tbody>
                    <tfoot class="bg-light font-weight-bold">
                        <tr>
                            <td class="text-right">TOTAL:</td>
                            <td class="text-right h5 mb-0 text-success" id="total-debit">$0.00</td>
                            <td class="text-right h5 mb-0 text-success" id="total-credit">$0.00</td>
                            <td></td>
                        </tr>
                        <tr>
                            <td colspan="4" class="text-center" id="balance-status">
                                <span class="badge badge-success px-3 py-2">✓ Equilíbriu (Balanced)</span>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        <div class="card-footer bg-light text-right">
            <a href="{{ route('admin.accounting.journals') }}" class="btn btn-secondary mr-2">Kansela</a>
            <button type="submit" class="btn btn-info px-4 font-weight-bold" id="btn-submit">
                <i class="fas fa-save mr-1"></i> Grava Jurnál
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
let rowIndex = 2;
const accountsList = {!! json_encode($accounts->map(fn($a) => ['id' => $a->id, 'text' => "{$a->code} - {$a->name} (" . strtoupper($a->type->value ?? $a->type) . ")"])) !!};

function addRow() {
    let selectOptions = '<option value="">-- Hili Konta COA --</option>';
    accountsList.forEach(a => {
        selectOptions += `<option value="${a.id}">${a.text}</option>`;
    });

    const tbody = document.getElementById('journal-rows');
    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td>
            <select name="entries[${rowIndex}][coa_id]" class="form-control" required>
                ${selectOptions}
            </select>
        </td>
        <td>
            <input type="number" step="0.01" min="0" name="entries[${rowIndex}][debit]" class="form-control text-right debit-input" value="0.00" onkeyup="calcTotals()">
        </td>
        <td>
            <input type="number" step="0.01" min="0" name="entries[${rowIndex}][credit]" class="form-control text-right credit-input" value="0.00" onkeyup="calcTotals()">
        </td>
        <td class="text-center">
            <button type="button" class="btn btn-danger btn-xs" onclick="removeRow(this)"><i class="fas fa-trash"></i></button>
        </td>
    `;
    tbody.appendChild(tr);
    rowIndex++;
    calcTotals();
}

function removeRow(btn) {
    const row = btn.closest('tr');
    row.remove();
    calcTotals();
}

function calcTotals() {
    let debits = document.querySelectorAll('.debit-input');
    let credits = document.querySelectorAll('.credit-input');

    let totalDebit = 0;
    let totalCredit = 0;

    debits.forEach(el => totalDebit += parseFloat(el.value || 0));
    credits.forEach(el => totalCredit += parseFloat(el.value || 0));

    totalDebit = Math.round(totalDebit * 100) / 100;
    totalCredit = Math.round(totalCredit * 100) / 100;

    document.getElementById('total-debit').innerText = '$' + totalDebit.toFixed(2);
    document.getElementById('total-credit').innerText = '$' + totalCredit.toFixed(2);

    const diff = Math.abs(totalDebit - totalCredit);
    const statusEl = document.getElementById('balance-status');
    const submitBtn = document.getElementById('btn-submit');

    if (totalDebit > 0 && diff < 0.001) {
        statusEl.innerHTML = '<span class="badge badge-success px-3 py-2"><i class="fas fa-check-circle mr-1"></i> Equilíbriu (Balanced: Debit == Credit)</span>';
        submitBtn.disabled = false;
    } else {
        statusEl.innerHTML = `<span class="badge badge-danger px-3 py-2"><i class="fas fa-exclamation-triangle mr-1"></i> La Equilíbriu! Diferensa: $${diff.toFixed(2)}</span>`;
        submitBtn.disabled = true;
    }
}

function validateBalance() {
    let debits = document.querySelectorAll('.debit-input');
    let credits = document.querySelectorAll('.credit-input');
    let totalDebit = 0;
    let totalCredit = 0;

    debits.forEach(el => totalDebit += parseFloat(el.value || 0));
    credits.forEach(el => totalCredit += parseFloat(el.value || 0));

    totalDebit = Math.round(totalDebit * 100) / 100;
    totalCredit = Math.round(totalCredit * 100) / 100;

    if (totalDebit <= 0 || Math.abs(totalDebit - totalCredit) > 0.001) {
        alert("Atensaun: Total Debit tenke hanesan ho Total Credit!");
        return false;
    }
    return true;
}
</script>
@endpush
