@extends('layouts.admin')

@section('title', 'Mutasaun Konta - ' . $saving->account_number)
@section('page-title', 'Buku Mutasaun Konta Poupança')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.savings.index') }}">Poupança</a></li>
    <li class="breadcrumb-item active">{{ $saving->account_number }}</li>
@endsection

@section('content')
<div class="row">
    <!-- Account Info Card -->
    <div class="col-md-4">
        <div class="card card-outline card-success shadow-sm">
            <div class="card-header">
                <h3 class="card-title font-weight-bold">
                    <i class="fas fa-wallet mr-1 text-success"></i> Informasaun Konta
                </h3>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <span class="text-muted small d-block">Saldu Atuál</span>
                    <h2 class="font-weight-bold text-success mb-0">${{ number_format((float)$saving->balance, 2) }}</h2>
                    <span class="badge {{ $saving->status === 'active' ? 'badge-success' : 'badge-secondary' }} mt-1">
                        {{ strtoupper($saving->status) }}
                    </span>
                </div>

                <table class="table table-sm table-striped">
                    <tr>
                        <td class="text-muted">Núm. Konta:</td>
                        <td class="font-weight-bold"><code>{{ $saving->account_number }}</code></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Tipu Poupança:</td>
                        <td class="font-weight-bold">{{ $saving->savingType->name }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Naran Membru:</td>
                        <td class="font-weight-bold">
                            <a href="{{ route('admin.members.show', $saving->member->id) }}">
                                {{ $saving->member->full_name }}
                            </a>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted">CIF Membru:</td>
                        <td class="font-weight-bold">{{ $saving->member->cif_number }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Sukursál:</td>
                        <td class="font-weight-bold">{{ $saving->branch->name }}</td>
                    </tr>
                    @if($saving->maturity_date)
                        <tr>
                            <td class="text-muted">Data Maturidade:</td>
                            <td class="font-weight-bold text-danger">{{ $saving->maturity_date->format('d/m/Y') }}</td>
                        </tr>
                    @endif
                </table>

                <div class="mt-3 d-flex">
                    <a href="{{ route('admin.savings.deposit', ['saving_id' => $saving->id]) }}" class="btn btn-success btn-block mr-1">
                        <i class="fas fa-plus"></i> Depózitu
                    </a>
                    @if($saving->savingType->is_withdrawable)
                        <a href="{{ route('admin.savings.withdrawal', ['saving_id' => $saving->id]) }}" class="btn btn-danger btn-block mt-0 ml-1">
                            <i class="fas fa-minus"></i> Foti
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Mutations History -->
    <div class="col-md-8">
        <div class="card card-outline card-info shadow-sm">
            <div class="card-header">
                <h3 class="card-title font-weight-bold">
                    <i class="fas fa-history mr-1 text-info"></i> Istóriku Tranzasaun & Mutasaun
                </h3>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover m-0">
                        <thead class="bg-light">
                            <tr>
                                <th>Data / Tempu</th>
                                <th>Kódigu Trx</th>
                                <th>Tipu</th>
                                <th class="text-right">Montante</th>
                                <th class="text-right">Saldu Hafoin</th>
                                <th>Resibu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transactions as $t)
                                <tr>
                                    <td><small>{{ $t->transaction_date->format('d/m/Y H:i') }}</small></td>
                                    <td><code>{{ $t->transaction_code }}</code></td>
                                    <td>
                                        @if($t->type === 'deposit')
                                            <span class="badge badge-success"><i class="fas fa-arrow-down mr-1"></i> Depózitu</span>
                                        @elseif($t->type === 'withdrawal')
                                            <span class="badge badge-danger"><i class="fas fa-arrow-up mr-1"></i> Levantamentu</span>
                                        @else
                                            <span class="badge badge-secondary">{{ ucfirst($t->type) }}</span>
                                        @endif
                                    </td>
                                    <td class="text-right font-weight-bold {{ $t->type === 'deposit' ? 'text-success' : 'text-danger' }}">
                                        {{ $t->type === 'deposit' ? '+' : '-' }}${{ number_format((float)$t->amount, 2) }}
                                    </td>
                                    <td class="text-right font-weight-bold">${{ number_format((float)$t->balance_after, 2) }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('admin.savings.receipt', $t->id) }}" target="_blank" class="btn btn-xs btn-outline-info">
                                            <i class="fas fa-print"></i> Resibu
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">Seidauk iha tranzasaun iha konta ne'e.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-light">
                {{ $transactions->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
