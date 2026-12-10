@extends('layouts.member')

@section('title', 'Orariu Prestasaun - ' . $loan->loan_number)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
    <div>
        <a href="{{ route('member.loans') }}" class="btn btn-sm btn-outline-secondary rounded-pill mb-2">
            <i class="fa-solid fa-arrow-left me-1"></i> Fila ba Lista Kréditu
        </a>
        <h3 class="fw-bold text-dark mb-0">Orariu Prestasaun Kréditu</h3>
    </div>
    <button class="btn btn-emerald rounded-pill px-4 shadow-sm" onclick="window.print()">
        <i class="fa-solid fa-print me-1"></i> Imprime Orariu
    </button>
</div>

<!-- Loan Summary Card -->
<div class="card border-0 shadow-sm rounded-4 mb-4 p-4 bg-white">
    <div class="row g-3 align-items-center">
        <div class="col-md-4">
            <span class="badge bg-primary px-3 py-1 rounded-pill mb-2">{{ $loan->loanProduct->name }}</span>
            <h4 class="fw-bold mb-1">{{ $loan->loan_number }}</h4>
            <p class="text-muted small mb-0">Métodu: <b>{{ strtoupper($loan->interest_method->value) }}</b> | Prazu: <b>{{ $loan->tenor_months }} Fulan</b></p>
        </div>
        <div class="col-md-4 text-center border-start border-end">
            <span class="text-muted small d-block">Montante Prinsipál</span>
            <h3 class="fw-bold text-dark mb-0">${{ number_format((float)$loan->principal_amount, 2) }}</h3>
            <small class="text-muted">Total Selu: ${{ number_format((float)$loan->total_payable, 2) }}</small>
        </div>
        <div class="col-md-4 text-md-end">
            <span class="text-muted small d-block">Prinsipál Restante</span>
            <h3 class="fw-bold text-danger mb-0">${{ number_format((float)$loan->remaining_principal, 2) }}</h3>
            <span class="{{ $loan->status->badgeClass() }} mt-1">{{ $loan->status->label() }}</span>
        </div>
    </div>
</div>

<!-- Installment Table -->
<div class="card border-0 shadow-sm rounded-4 bg-white">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Fulan ba</th>
                        <th>Data Vensimentu</th>
                        <th class="text-end">Prinsipál</th>
                        <th class="text-end">Funan</th>
                        <th class="text-end">Total Selu</th>
                        <th class="text-end">Multa</th>
                        <th>Data Selu</th>
                        <th class="pe-4 text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($loan->installments as $inst)
                        <tr class="{{ $inst->status === 'paid' ? 'table-success' : '' }}">
                            <td class="ps-4 fw-bold">#{{ $inst->installment_number }}</td>
                            <td>{{ $inst->due_date->format('d/m/Y') }}</td>
                            <td class="text-end">${{ number_format((float)$inst->principal_due, 2) }}</td>
                            <td class="text-end">${{ number_format((float)$inst->interest_due, 2) }}</td>
                            <td class="text-end fw-bold">${{ number_format((float)$inst->total_due, 2) }}</td>
                            <td class="text-end {{ (float)$inst->penalty_amount > 0 ? 'text-danger fw-bold' : 'text-muted' }}">
                                ${{ number_format((float)$inst->penalty_amount, 2) }}
                            </td>
                            <td><small>{{ $inst->paid_date ? $inst->paid_date->format('d/m/Y') : '-' }}</small></td>
                            <td class="pe-4 text-center">
                                @if($inst->status === 'paid')
                                    <span class="badge bg-success rounded-pill px-3"><i class="fa-solid fa-check me-1"></i> Selu Ona</span>
                                @elseif($inst->status === 'partial')
                                    <span class="badge bg-warning text-dark rounded-pill px-3">Selu Parsial</span>
                                @else
                                    <span class="badge bg-secondary rounded-pill px-3">Pendente</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">Orariu prestasaun seidauk disponivel.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
