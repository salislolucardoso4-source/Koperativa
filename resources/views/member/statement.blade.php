@extends('layouts.member')

@section('title', 'Mutasaun Konta - ' . $saving->account_number)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
    <div>
        <a href="{{ route('member.dashboard') }}" class="btn btn-sm btn-outline-secondary rounded-pill mb-2">
            <i class="fa-solid fa-arrow-left me-1"></i> Fila ba Painel
        </a>
        <h3 class="fw-bold text-dark mb-0">Buku Mutasaun Konta Poupança</h3>
    </div>
    <button class="btn btn-emerald rounded-pill px-4 shadow-sm" onclick="window.print()">
        <i class="fa-solid fa-print me-1"></i> Imprime / Download PDF
    </button>
</div>

<!-- Account Card -->
<div class="card border-0 shadow-sm rounded-4 mb-4 p-4 bg-white">
    <div class="row align-items-center">
        <div class="col-md-8">
            <span class="badge bg-emerald px-3 py-1 rounded-pill mb-2">{{ $saving->savingType->name }}</span>
            <h4 class="fw-bold mb-1">Númeru Konta: <code>{{ $saving->account_number }}</code></h4>
            <p class="text-muted mb-0">Membru: <b>{{ $member->full_name }}</b> (CIF: {{ $member->cif_number }}) | Sukursál: {{ $saving->member->branch->name }}</p>
        </div>
        <div class="col-md-4 text-md-end mt-3 mt-md-0">
            <span class="text-muted small d-block">Saldu Atuál</span>
            <h2 class="fw-bold text-success mb-0">${{ number_format((float)$saving->balance, 2) }}</h2>
        </div>
    </div>
</div>

<!-- Transactions Table -->
<div class="card border-0 shadow-sm rounded-4 bg-white">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Data / Tempu</th>
                        <th>Kódigu Trx</th>
                        <th>Tipu</th>
                        <th>Deskrisaun / Referénsia</th>
                        <th class="text-end">Montante</th>
                        <th class="text-end pe-4">Saldu Hafoin</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $tx)
                        <tr>
                            <td class="ps-4"><small class="fw-bold">{{ $tx->transaction_date->format('d/m/Y H:i') }}</small></td>
                            <td><code>{{ $tx->transaction_code }}</code></td>
                            <td>
                                @if($tx->type === 'deposit')
                                    <span class="badge bg-success-subtle text-success">Depózitu</span>
                                @elseif($tx->type === 'withdrawal')
                                    <span class="badge bg-danger-subtle text-danger">Levantamentu</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary">{{ ucfirst($tx->type) }}</span>
                                @endif
                            </td>
                            <td>{{ $tx->reference_note ?? '-' }}</td>
                            <td class="text-end font-weight-bold {{ $tx->type === 'deposit' ? 'text-success' : 'text-danger' }}">
                                {{ $tx->type === 'deposit' ? '+' : '-' }}${{ number_format((float)$tx->amount, 2) }}
                            </td>
                            <td class="text-end pe-4 fw-bold">${{ number_format((float)$tx->balance_after, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Seidauk iha rejistu tranzasaun iha konta ne'e.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
