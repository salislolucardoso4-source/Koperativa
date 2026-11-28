@extends('layouts.admin')

@section('title', 'Buku Boot (Ledger) - ' . ($account->code ?? ''))
@section('page-title', 'Buku Boot Kontabilidade (General Ledger)')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.accounting.index') }}">Kontabilidade</a></li>
    <li class="breadcrumb-item active">Ledger</li>
@endsection

@section('content')
<div class="card card-outline card-primary shadow-sm">
    <div class="card-header">
        <h3 class="card-title font-weight-bold">
            <i class="fas fa-file-invoice mr-1 text-primary"></i> Buku Boot Konta: <code>{{ $account->code ?? '' }}</code> - {{ $account->name ?? '' }}
        </h3>
    </div>
    <div class="card-body">
        <!-- Filter Form -->
        <form method="GET" action="{{ route('admin.accounting.ledger') }}" class="mb-4">
            <div class="row">
                <div class="col-md-4 mb-2">
                    <label class="small font-weight-bold">Hili Konta (COA):</label>
                    <select name="coa_code" class="form-control" onchange="this.form.submit()">
                        @foreach($accounts as $acc)
                            <option value="{{ $acc->code }}" {{ ($account && $account->code === $acc->code) ? 'selected' : '' }}>
                                {{ $acc->code }} - {{ $acc->name }} ({{ strtoupper($acc->type->value ?? $acc->type) }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-2">
                    <label class="small font-weight-bold">Husi Data:</label>
                    <input type="date" name="start_date" class="form-control" value="{{ $startDate ?? '' }}">
                </div>
                <div class="col-md-3 mb-2">
                    <label class="small font-weight-bold">To'o Data:</label>
                    <input type="date" name="end_date" class="form-control" value="{{ $endDate ?? '' }}">
                </div>
                <div class="col-md-2 mb-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="fas fa-filter mr-1"></i> Filtra
                    </button>
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead class="bg-light">
                    <tr>
                        <th>Data Jurnál</th>
                        <th>Núm. Jurnál</th>
                        <th>Sukursál</th>
                        <th>Deskrisaun</th>
                        <th class="text-right">Debit ($ USD)</th>
                        <th class="text-right">Credit ($ USD)</th>
                        <th class="text-right">Saldu Acumuladu</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $runningBalance = 0.0;
                        $normalDebit = ($account->normal_balance ?? 'debit') === 'debit';
                        $sumDebit = 0.0;
                        $sumCredit = 0.0;
                    @endphp
                    @forelse($entries as $e)
                        @php
                            $debit = (float)$e->debit;
                            $credit = (float)$e->credit;
                            $sumDebit += $debit;
                            $sumCredit += $credit;

                            if ($normalDebit) {
                                $runningBalance += ($debit - $credit);
                            } else {
                                $runningBalance += ($credit - $debit);
                            }
                        @endphp
                        <tr>
                            <td><small>{{ $e->journal->journal_date->format('d/m/Y') }}</small></td>
                            <td><code>{{ $e->journal->journal_number }}</code></td>
                            <td><span class="badge badge-light border">{{ $e->journal->branch->name ?? '-' }}</span></td>
                            <td>{{ $e->journal->description }}</td>
                            <td class="text-right font-weight-bold">
                                {{ $debit > 0 ? '$' . number_format($debit, 2) : '-' }}
                            </td>
                            <td class="text-right font-weight-bold">
                                {{ $credit > 0 ? '$' . number_format($credit, 2) : '-' }}
                            </td>
                            <td class="text-right font-weight-bold text-success">
                                ${{ number_format($runningBalance, 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                Seidauk iha movimentu jurnál ba konta ne'e.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot class="bg-light font-weight-bold h6">
                    <tr>
                        <td colspan="4" class="text-right">TOTAL MOVIMENTU:</td>
                        <td class="text-right text-primary">${{ number_format($sumDebit, 2) }}</td>
                        <td class="text-right text-primary">${{ number_format($sumCredit, 2) }}</td>
                        <td class="text-right text-success">${{ number_format($runningBalance, 2) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection
