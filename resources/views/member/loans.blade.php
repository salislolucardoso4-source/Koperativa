@extends('layouts.member')

@section('title', 'Kréditu Ha\'u-nian')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
    <div>
        <h3 class="fw-bold text-dark mb-1">Istóriku & Estatutu Kréditu</h3>
        <p class="text-muted mb-0">Monitoriza proposta, saldu restante, no jadwál selu prestasaun.</p>
    </div>
    <a href="{{ route('member.apply_loan') }}" class="btn btn-emerald rounded-pill px-4 shadow-sm">
        <i class="fa-solid fa-plus-circle me-1"></i> Husu Kréditu Foun
    </a>
</div>

<div class="card border-0 shadow-sm rounded-4 bg-white">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Núm. Kréditu</th>
                        <th>Produtu</th>
                        <th class="text-end">Montante</th>
                        <th class="text-end">Restante</th>
                        <th>Prazu</th>
                        <th>Status</th>
                        <th class="text-center pe-4">Asaun</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($loans as $loan)
                        <tr>
                            <td class="ps-4">
                                <a href="{{ route('member.loan_schedule', $loan->id) }}" class="fw-bold text-primary text-decoration-none">
                                    {{ $loan->loan_number }}
                                </a>
                                <div class="text-muted small">{{ $loan->created_at->format('d/m/Y') }}</div>
                            </td>
                            <td>
                                <b>{{ $loan->loanProduct->name }}</b>
                                <div class="small text-muted">{{ strtoupper($loan->interest_method->value) }} ({{ $loan->interest_rate }}%/fulan)</div>
                            </td>
                            <td class="text-end font-weight-bold">${{ number_format((float)$loan->principal_amount, 2) }}</td>
                            <td class="text-end font-weight-bold text-danger">${{ number_format((float)$loan->remaining_principal, 2) }}</td>
                            <td>{{ $loan->tenor_months }} fulan</td>
                            <td>
                                <span class="{{ $loan->status->badgeClass() }}">{{ $loan->status->label() }}</span>
                                <div class="small mt-1 text-muted">{{ $loan->collectibility->label() }}</div>
                            </td>
                            <td class="text-center pe-4">
                                <a href="{{ route('member.loan_schedule', $loan->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                    <i class="fa-solid fa-calendar-days me-1"></i> Jadwál Prestasaun
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="fa-solid fa-file-invoice-dollar fa-3x mb-3 text-secondary d-block"></i>
                                Ita-boot seidauk iha istóriku kréditu.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
