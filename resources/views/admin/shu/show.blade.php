@extends('layouts.admin')

@section('title', 'Alokasaun SHU - ' . $distribution->fiscal_year)
@section('page-title', 'Detallu & Alokasaun SHU Tinan ' . $distribution->fiscal_year)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.shu.index') }}">SHU</a></li>
    <li class="breadcrumb-item active">{{ $distribution->fiscal_year }}</li>
@endsection

@section('content')
<!-- Distribution Overview -->
<div class="card card-outline card-success shadow-sm mb-4">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <div>
                <span class="text-muted small">Tinan Fiskál:</span>
                <h2 class="font-weight-bold text-success mb-1">{{ $distribution->fiscal_year }}</h2>
                <span class="badge badge-light border mr-2"><i class="fas fa-building mr-1"></i> {{ $distribution->branch->name ?? 'Sukursál Hotu (Konsolidadu)' }}</span>
                @if($distribution->status === 'distributed')
                    <span class="badge badge-success p-2"><i class="fas fa-check-circle mr-1"></i> Distribui Ona</span>
                @else
                    <span class="badge badge-warning text-dark p-2"><i class="fas fa-clock mr-1"></i> Esboso (Draft)</span>
                @endif
            </div>

            <div class="mt-2 mt-md-0">
                @if($distribution->status === 'draft')
                    <form action="{{ route('admin.shu.finalize', $distribution->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-emerald btn-lg font-weight-bold" onclick="return confirm('Tebes atu finaliza SHU ne\'e? Montante SHU ba kada membru sei transfere automátiku ba sira-nia konta Poupança Voluntária (Sukarela)!')">
                            <i class="fas fa-paper-plane mr-1"></i> Finaliza & Transfere ba Konta Membru
                        </button>
                    </form>
                @else
                    <div class="alert alert-success m-0 p-2 text-center">
                        <i class="fas fa-check-circle mr-1"></i> SHU ne'e transfere ona ba membru sira iha {{ $distribution->distributed_at->format('d/m/Y H:i') }}.
                    </div>
                @endif
            </div>
        </div>

        <hr>

        <div class="row text-center">
            <div class="col-md-3 border-right">
                <span class="text-muted small">Total Lukru Líkidu (Net Profit)</span>
                <h4 class="font-weight-bold text-dark mt-1">${{ number_format((float)$distribution->total_net_profit, 2) }}</h4>
            </div>
            <div class="col-md-3 border-right">
                <span class="text-muted small">Pool Poupança ({{ $distribution->member_saving_pool_percent }}%)</span>
                <h4 class="font-weight-bold text-success mt-1">
                    ${{ number_format((float)$distribution->total_net_profit * ((float)$distribution->member_saving_pool_percent / 100), 2) }}
                </h4>
            </div>
            <div class="col-md-3 border-right">
                <span class="text-muted small">Pool Kréditu ({{ $distribution->member_loan_pool_percent }}%)</span>
                <h4 class="font-weight-bold text-primary mt-1">
                    ${{ number_format((float)$distribution->total_net_profit * ((float)$distribution->member_loan_pool_percent / 100), 2) }}
                </h4>
            </div>
            <div class="col-md-3">
                <span class="text-muted small">Fundu Rezerva ({{ $distribution->reserve_fund_percent }}%)</span>
                <h4 class="font-weight-bold text-secondary mt-1">
                    ${{ number_format((float)$distribution->total_net_profit * ((float)$distribution->reserve_fund_percent / 100), 2) }}
                </h4>
            </div>
        </div>
    </div>
</div>

<!-- Allocations Table -->
<div class="card card-outline card-primary shadow-sm">
    <div class="card-header">
        <h3 class="card-title font-weight-bold">
            <i class="fas fa-users mr-1 text-primary"></i> Tabela Alokasaun SHU ba Kada Membru
        </h3>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover m-0">
                <thead class="bg-light">
                    <tr>
                        <th>CIF</th>
                        <th>Naran Membru</th>
                        <th>Sukursál</th>
                        <th class="text-right">Saldu Poupança</th>
                        <th class="text-right">SHU Poupança ($)</th>
                        <th class="text-right">Funan Kréditu Selu</th>
                        <th class="text-right">SHU Kréditu ($)</th>
                        <th class="text-right">Total SHU ($ USD)</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $sumTotalShu = 0;
                        $sumSavingShu = 0;
                        $sumLoanShu = 0;
                    @endphp
                    @forelse($distribution->allocations as $al)
                        @php
                            $sumTotalShu += (float)$al->total_shu;
                            $sumSavingShu += (float)$al->saving_shu_amount;
                            $sumLoanShu += (float)$al->loan_shu_amount;
                        @endphp
                        <tr>
                            <td><code>{{ $al->member->cif_number }}</code></td>
                            <td>
                                <strong>{{ $al->member->full_name }}</strong>
                            </td>
                            <td><span class="badge badge-light border">{{ $al->member->branch->name ?? '-' }}</span></td>
                            <td class="text-right">${{ number_format((float)$al->saving_average_balance, 2) }}</td>
                            <td class="text-right text-success font-weight-bold">+${{ number_format((float)$al->saving_shu_amount, 2) }}</td>
                            <td class="text-right">${{ number_format((float)$al->loan_interest_paid, 2) }}</td>
                            <td class="text-right text-primary font-weight-bold">+${{ number_format((float)$al->loan_shu_amount, 2) }}</td>
                            <td class="text-right font-weight-bold h6 mb-0 text-success">
                                ${{ number_format((float)$al->total_shu, 2) }}
                            </td>
                            <td>
                                @if($al->is_paid)
                                    <span class="badge badge-success"><i class="fas fa-check mr-1"></i> Transfere Ona</span>
                                @else
                                    <span class="badge badge-secondary">Pendente</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-4 text-muted">La iha dadus alokasaun.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot class="bg-light font-weight-bold h6">
                    <tr>
                        <td colspan="4" class="text-right">TOTAL ALOKASAUN MEMBRU:</td>
                        <td class="text-right text-success">${{ number_format($sumSavingShu, 2) }}</td>
                        <td></td>
                        <td class="text-right text-primary">${{ number_format($sumLoanShu, 2) }}</td>
                        <td class="text-right text-success h5 mb-0 font-weight-bold">${{ number_format($sumTotalShu, 2) }}</td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection
