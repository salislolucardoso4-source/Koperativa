@extends('layouts.admin')

@section('title', 'Detallu Kréditu - ' . $loan->loan_number)
@section('page-title', 'Detallu Kréditu & Jadwál Prestasaun')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.loans.index') }}">Kréditu</a></li>
    <li class="breadcrumb-item active">{{ $loan->loan_number }}</li>
@endsection

@section('content')
<!-- Workflow Status & Actions Header -->
<div class="card card-outline card-primary shadow-sm mb-4">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <div>
                <span class="text-muted small">Númeru Kréditu:</span>
                <h3 class="font-weight-bold text-primary mb-1">{{ $loan->loan_number }}</h3>
                <span class="{{ $loan->status->badgeClass() }} mr-1 p-2">
                    <i class="fas fa-tag mr-1"></i> {{ $loan->status->label() }}
                </span>
                <span class="{{ $loan->collectibility->badgeClass() }} p-2">
                    <i class="fas fa-chart-line mr-1"></i> {{ $loan->collectibility->label() }}
                </span>
            </div>

            <!-- Workflow Action Buttons -->
            <div class="mt-2 mt-md-0 d-flex flex-wrap gap-2">
                @if($loan->status->value === 'submitted')
                    <form action="{{ route('admin.loans.survey', $loan->id) }}" method="POST" class="mr-2 mb-1">
                        @csrf
                        <button type="submit" class="btn btn-info font-weight-bold" onclick="return confirm('Marka kréditu ne\'e hanesan analizadu / surveyed?')">
                            <i class="fas fa-clipboard-check mr-1"></i> Konfirma Survey
                        </button>
                    </form>
                @endif

                @if($loan->status->value === 'surveyed' || $loan->status->value === 'submitted')
                    <form action="{{ route('admin.loans.approve', $loan->id) }}" method="POST" class="mr-2 mb-1">
                        @csrf
                        <button type="submit" class="btn btn-success font-weight-bold" onclick="return confirm('Aprova proposta kréditu ne\'e?')">
                            <i class="fas fa-check-circle mr-1"></i> Aprova Kréditu
                        </button>
                    </form>

                    <form action="{{ route('admin.loans.reject', $loan->id) }}" method="POST" class="mb-1">
                        @csrf
                        <button type="submit" class="btn btn-danger font-weight-bold" onclick="return confirm('Rejeita proposta kréditu ne\'e?')">
                            <i class="fas fa-times-circle mr-1"></i> Rejeita
                        </button>
                    </form>
                @endif

                @if($loan->status->value === 'approved')
                    <form action="{{ route('admin.loans.disburse', $loan->id) }}" method="POST" class="mb-1">
                        @csrf
                        <button type="submit" class="btn btn-success btn-lg font-weight-bold" onclick="return confirm('Dezemborsa osan kréditu ba membru agora? Sei jera jadwál prestasaun no jurnál kontabilidade.')">
                            <i class="fas fa-money-check-alt mr-1"></i> Dezemborsa Osan ($ {{ number_format((float)$loan->principal_amount, 2) }})
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Main Details Row -->
<div class="row">
    <!-- Left: Loan Summary -->
    <div class="col-md-5">
        <div class="card card-outline card-success shadow-sm mb-4">
            <div class="card-header">
                <h3 class="card-title font-weight-bold">
                    <i class="fas fa-info-circle mr-1 text-success"></i> Sumáriu Finanseiru
                </h3>
            </div>
            <div class="card-body p-0">
                <table class="table table-striped table-sm m-0">
                    <tr>
                        <td class="text-muted pl-3">Membru:</td>
                        <td class="font-weight-bold">
                            <a href="{{ route('admin.members.show', $loan->member->id) }}">
                                {{ $loan->member->full_name }}
                            </a>
                            <br><small class="text-muted">CIF: {{ $loan->member->cif_number }}</small>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted pl-3">Sukursál:</td>
                        <td class="font-weight-bold">{{ $loan->branch->name }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted pl-3">Produtu Kréditu:</td>
                        <td class="font-weight-bold">{{ $loan->loanProduct->name }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted pl-3">Métodu Funan:</td>
                        <td class="font-weight-bold">
                            <span class="badge badge-info">{{ strtoupper($loan->interest_method->value) }}</span>
                            ({{ $loan->interest_rate }}%/fulan)
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted pl-3">Prazu (Tenor):</td>
                        <td class="font-weight-bold">{{ $loan->tenor_months }} Fulan</td>
                    </tr>
                    <tr class="table-success">
                        <td class="font-weight-bold pl-3">Montante Prinsipál:</td>
                        <td class="font-weight-bold h5 mb-0 text-success">${{ number_format((float)$loan->principal_amount, 2) }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted pl-3">Taxa Administrasaun:</td>
                        <td class="font-weight-bold">${{ number_format((float)$loan->admin_fee_amount, 2) }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted pl-3">Total Funan (Estimativa):</td>
                        <td class="font-weight-bold">${{ number_format((float)$loan->total_interest, 2) }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted pl-3">Total Selu (Prinsipál + Funan):</td>
                        <td class="font-weight-bold">${{ number_format((float)$loan->total_payable, 2) }}</td>
                    </tr>
                    <tr class="table-danger">
                        <td class="font-weight-bold pl-3 text-danger">Prinsipál Restante:</td>
                        <td class="font-weight-bold h5 mb-0 text-danger">${{ number_format((float)$loan->remaining_principal, 2) }}</td>
                    </tr>
                    @if($loan->disbursed_at)
                        <tr>
                            <td class="text-muted pl-3">Data Dezemborsu:</td>
                            <td class="font-weight-bold">{{ $loan->disbursed_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    @endif
                </table>
            </div>
            <div class="card-footer bg-light">
                <span class="text-muted small d-block font-weight-bold">Objetivu Kréditu:</span>
                <p class="mb-0 small text-dark">{{ $loan->purpose }}</p>
            </div>
        </div>

        <!-- Collaterals Card -->
        <div class="card card-outline card-secondary shadow-sm mb-4">
            <div class="card-header">
                <h3 class="card-title font-weight-bold">
                    <i class="fas fa-shield-alt mr-1 text-secondary"></i> Garantia Kréditu (Collateral)
                </h3>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm table-striped m-0">
                        <thead>
                            <tr>
                                <th>Tipu</th>
                                <th>Naran Nain</th>
                                <th class="text-right">Valór Estimadu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($loan->collaterals as $col)
                                <tr>
                                    <td>
                                        <span class="badge badge-light border">{{ strtoupper(str_replace('_', ' ', $col->type)) }}</span>
                                        <br><small class="text-muted">{{ $col->description }}</small>
                                    </td>
                                    <td>{{ $col->owner_name }}</td>
                                    <td class="text-right font-weight-bold">${{ number_format((float)$col->estimated_value, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-3 text-muted">La iha garantia rejistadu.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Right: Amortization Installment Schedule -->
    <div class="col-md-7">
        <div class="card card-outline card-info shadow-sm">
            <div class="card-header">
                <h3 class="card-title font-weight-bold">
                    <i class="fas fa-calendar-alt mr-1 text-info"></i> Jadwál Prestasaun (Amortizasaun)
                </h3>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover m-0">
                        <thead class="bg-light">
                            <tr>
                                <th>#</th>
                                <th>Data Vensimentu</th>
                                <th class="text-right">Prinsipál</th>
                                <th class="text-right">Funan</th>
                                <th class="text-right">Total Selu</th>
                                <th class="text-right">Multa</th>
                                <th>Status</th>
                                <th class="text-center">Asaun</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($loan->installments as $inst)
                                <tr class="{{ $inst->status === 'paid' ? 'table-success' : ($inst->status === 'overdue' ? 'table-danger' : '') }}">
                                    <td class="font-weight-bold">{{ $inst->installment_number }}</td>
                                    <td>
                                        {{ $inst->due_date->format('d/m/Y') }}
                                        @if($inst->due_date->isPast() && $inst->status !== 'paid')
                                            <br><small class="text-danger font-weight-bold"><i class="fas fa-exclamation"></i> Atrasadu</small>
                                        @endif
                                    </td>
                                    <td class="text-right">${{ number_format((float)$inst->principal_due, 2) }}</td>
                                    <td class="text-right">${{ number_format((float)$inst->interest_due, 2) }}</td>
                                    <td class="text-right font-weight-bold">${{ number_format((float)$inst->total_due, 2) }}</td>
                                    <td class="text-right {{ (float)$inst->penalty_amount > 0 ? 'text-danger font-weight-bold' : 'text-muted' }}">
                                        ${{ number_format((float)$inst->penalty_amount, 2) }}
                                    </td>
                                    <td>
                                        @if($inst->status === 'paid')
                                            <span class="badge badge-success"><i class="fas fa-check"></i> Selu Ona</span>
                                        @elseif($inst->status === 'partial')
                                            <span class="badge badge-warning text-dark">Parsial (${{ number_format((float)$inst->paid_amount, 2) }})</span>
                                        @else
                                            <span class="badge badge-secondary">Pendente</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if($inst->status !== 'paid' && $loan->status->value === 'disbursed')
                                            <button type="button" class="btn btn-success btn-xs"
                                                onclick="openPaymentModal({{ $inst->id }}, {{ $inst->installment_number }}, {{ $inst->total_due }}, {{ $inst->penalty_amount }}, {{ $inst->paid_amount }})">
                                                <i class="fas fa-cash-register mr-1"></i> Selu
                                            </button>
                                        @elseif($inst->status === 'paid')
                                            <a href="{{ route('admin.loans.receipt', $inst->id) }}" target="_blank" class="btn btn-outline-info btn-xs" title="Resibu">
                                                <i class="fas fa-print"></i> Resibu
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4 text-muted">
                                        Jadwál prestasaun sei jera automátiku bainhira kréditu hetan dezemborsamentu.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Payment Modal -->
<div class="modal fade" id="paymentModal" tabindex="-1" role="dialog" aria-labelledby="paymentModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="{{ route('admin.loans.pay_installment') }}" method="POST">
            @csrf
            <input type="hidden" name="installment_id" id="modal-installment-id">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title font-weight-bold" id="paymentModalLabel">
                        <i class="fas fa-cash-register mr-1"></i> Pagamentu Prestasaun Kréditu
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p class="text-muted">
                        Pagamentu prestasaun ba Fulan ba-<b id="modal-installment-num"></b>.
                    </p>

                    <div class="form-group">
                        <label class="font-weight-bold">Total Prestasaun Fulan Ne'e:</label>
                        <div class="h4 font-weight-bold text-dark" id="modal-total-due">$0.00</div>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold text-danger">Multa Atrasu (Denda):</label>
                        <div class="h5 font-weight-bold text-danger" id="modal-penalty">$0.00</div>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Montante Selu ($ USD) <span class="text-danger">*</span></label>
                        <div class="input-group input-group-lg">
                            <div class="input-group-prepend"><span class="input-group-text bg-success text-white font-weight-bold">$</span></div>
                            <input type="number" step="0.01" min="0.01" name="amount" id="modal-pay-amount" class="form-control font-weight-bold text-success" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-success px-4 font-weight-bold">
                        <i class="fas fa-check mr-1"></i> Konfirma Pagamentu
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openPaymentModal(id, num, totalDue, penalty, paidAmount) {
    document.getElementById('modal-installment-id').value = id;
    document.getElementById('modal-installment-num').innerText = num;
    document.getElementById('modal-total-due').innerText = '$' + Number(totalDue).toLocaleString('en-US', {minimumFractionDigits: 2});
    document.getElementById('modal-penalty').innerText = '$' + Number(penalty).toLocaleString('en-US', {minimumFractionDigits: 2});

    const netToPay = Math.max(0, (totalDue + penalty - paidAmount));
    document.getElementById('modal-pay-amount').value = netToPay.toFixed(2);

    $('#paymentModal').modal('show');
}
</script>
@endpush
