@extends('layouts.member')

@section('title', 'Alokasaun SHU Ha\'u-nian')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
    <div>
        <h3 class="fw-bold text-dark mb-1">Alokasaun & Dividendo SHU</h3>
        <p class="text-muted mb-0">Informasaun Sobra de Resultados (SHU) bazeia ba partisipasaun modal no utilizasaun kréditu.</p>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-emerald text-white">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-white-50 small text-uppercase fw-bold">Totál SHU Simu Ona</div>
                    <div class="display-6 fw-bold mt-1">{{ format_currency($totalShuReceived) }}</div>
                    <div class="small mt-2 text-white-50"><i class="fa-solid fa-check-circle me-1"></i> Transfere ona ba konta Poupança Voluntária</div>
                </div>
                <div class="fs-1 opacity-50">
                    <i class="fa-solid fa-gift"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small text-uppercase fw-bold">Kódigu CIF Membru</div>
                    <div class="h3 fw-bold text-dark mt-1">{{ $member->cif_number }}</div>
                    <div class="small text-muted mt-2"><i class="fa-solid fa-user me-1"></i> {{ $member->full_name }}</div>
                </div>
                <div class="fs-1 text-emerald">
                    <i class="fa-solid fa-id-card"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 bg-white">
    <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
        <h5 class="fw-bold text-dark mb-0">Istóriku Pembagian SHU Kada Tinan Fiskál</h5>
    </div>
    <div class="card-body p-0 mt-3">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Tinan Fiskál</th>
                        <th class="text-end">Saldu Poupança</th>
                        <th class="text-end">SHU Jasa Modal</th>
                        <th class="text-end">Funan Selu</th>
                        <th class="text-end">SHU Jasa Usaha</th>
                        <th class="text-end">Totál SHU ($)</th>
                        <th class="text-center pe-4">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($allocations as $alloc)
                        <tr>
                            <td class="ps-4 fw-bold text-emerald">
                                Tinan {{ $alloc->distribution->fiscal_year }}
                                <div class="small text-muted fw-normal">{{ $alloc->created_at->format('d/m/Y') }}</div>
                            </td>
                            <td class="text-end text-muted">{{ format_currency($alloc->saving_average_balance) }}</td>
                            <td class="text-end fw-bold text-success">{{ format_currency($alloc->saving_shu_amount) }}</td>
                            <td class="text-end text-muted">{{ format_currency($alloc->loan_interest_paid) }}</td>
                            <td class="text-end fw-bold text-primary">{{ format_currency($alloc->loan_shu_amount) }}</td>
                            <td class="text-end fw-bold text-dark h6 mb-0">{{ format_currency($alloc->total_shu) }}</td>
                            <td class="text-center pe-4">
                                @if($alloc->is_paid)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-2">
                                        <i class="fa-solid fa-check-circle me-1"></i> Pagadu
                                    </span>
                                @else
                                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill px-3 py-2">
                                        <i class="fa-solid fa-clock me-1"></i> Prosesu
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="fa-solid fa-receipt fa-2x mb-3 text-secondary d-block"></i>
                                Seidauk iha istóriku alokasaun SHU ba konta membru ida ne'e.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
