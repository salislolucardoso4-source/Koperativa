@extends('layouts.admin')

@section('title', 'Buku Jurnál Jerál')
@section('page-title', 'Buku Jurnál Jerál (General Journal)')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.accounting.index') }}">Kontabilidade</a></li>
    <li class="breadcrumb-item active">Jurnál</li>
@endsection

@section('content')
<div class="card card-outline card-info shadow-sm">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <h3 class="card-title font-weight-bold">
                <i class="fas fa-clipboard-list mr-1 text-info"></i> Registu Jurnál Automátiku & Manuál
            </h3>
            <div class="card-tools">
                <a href="{{ route('admin.accounting.journals.create') }}" class="btn btn-info btn-sm">
                    <i class="fas fa-plus mr-1"></i> Kria Jurnál Manuál
                </a>
            </div>
        </div>
    </div>
    <div class="card-body">
        <!-- Filter Form -->
        <form method="GET" action="{{ route('admin.accounting.journals') }}" class="mb-4">
            <div class="row">
                <div class="col-md-3 mb-2">
                    <input type="text" name="journal_number" class="form-control" placeholder="Núm. Jurnál..." value="{{ $filters['journal_number'] ?? '' }}">
                </div>
                <div class="col-md-3 mb-2">
                    <input type="date" name="start_date" class="form-control" placeholder="Data Húsi" value="{{ $filters['start_date'] ?? '' }}">
                </div>
                <div class="col-md-3 mb-2">
                    <input type="date" name="end_date" class="form-control" placeholder="Data To'o" value="{{ $filters['end_date'] ?? '' }}">
                </div>
                <div class="col-md-3 mb-2">
                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="fas fa-filter mr-1"></i> Filtra Jurnál
                    </button>
                </div>
            </div>
        </form>

        @forelse($journals as $j)
            <div class="card card-outline card-secondary mb-3 shadow-none border">
                <div class="card-header py-2 bg-light d-flex justify-content-between align-items-center flex-wrap">
                    <div>
                        <code class="font-weight-bold text-primary h6 mr-2">{{ $j->journal_number }}</code>
                        <span class="badge badge-secondary mr-2"><i class="fas fa-calendar-alt mr-1"></i> {{ $j->journal_date->format('d/m/Y') }}</span>
                        <span class="badge badge-light border mr-2"><i class="fas fa-building mr-1"></i> {{ $j->branch->name }}</span>
                        @if($j->reference_type)
                            <span class="badge badge-info">{{ $j->reference_type }} #{{ $j->reference_id }}</span>
                        @endif
                    </div>
                    <small class="text-muted">Kria husi: <b>{{ $j->creator->name ?? 'Sistema' }}</b></small>
                </div>
                <div class="card-body p-2">
                    <p class="mb-2 font-weight-bold text-dark small"><i class="fas fa-comment-alt mr-1 text-muted"></i> {{ $j->description }}</p>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered m-0">
                            <thead class="bg-light">
                                <tr>
                                    <th style="width: 140px;">Kódigu COA</th>
                                    <th>Naran Konta</th>
                                    <th class="text-right" style="width: 160px;">Debit ($ USD)</th>
                                    <th class="text-right" style="width: 160px;">Credit ($ USD)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $totalDebit = 0; $totalCredit = 0; @endphp
                                @foreach($j->details as $d)
                                    @php
                                        $totalDebit += (float)$d->debit;
                                        $totalCredit += (float)$d->credit;
                                    @endphp
                                    <tr>
                                        <td><code>{{ $d->chartOfAccount->code ?? '-' }}</code></td>
                                        <td>
                                            @if((float)$d->credit > 0)
                                                <span class="ml-4">&bull; {{ $d->chartOfAccount->name ?? '-' }}</span>
                                            @else
                                                <span class="font-weight-bold">{{ $d->chartOfAccount->name ?? '-' }}</span>
                                            @endif
                                        </td>
                                        <td class="text-right font-weight-bold text-dark">
                                            {{ (float)$d->debit > 0 ? '$' . number_format((float)$d->debit, 2) : '-' }}
                                        </td>
                                        <td class="text-right font-weight-bold text-dark">
                                            {{ (float)$d->credit > 0 ? '$' . number_format((float)$d->credit, 2) : '-' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="bg-light font-weight-bold">
                                <tr>
                                    <td colspan="2" class="text-right">TOTAL:</td>
                                    <td class="text-right text-success">${{ number_format($totalDebit, 2) }}</td>
                                    <td class="text-right text-success">${{ number_format($totalCredit, 2) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-5 text-muted">
                <i class="fas fa-book-open fa-2x mb-2 d-block"></i>
                Seidauk iha rejistu jurnál tuir filtru ne'e.
            </div>
        @endforelse

        <div class="mt-3">
            {{ $journals->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection
