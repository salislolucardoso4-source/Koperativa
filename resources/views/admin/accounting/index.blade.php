@extends('layouts.admin')

@section('title', 'Plano de Kontas (COA)')
@section('page-title', 'Plano de Kontas (Chart of Accounts)')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Kontabilidade (COA)</li>
@endsection

@section('content')
<div class="card card-outline card-success shadow-sm">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <h3 class="card-title font-weight-bold">
                <i class="fas fa-book mr-1 text-success"></i> Estrutura Plano de Kontas Padraun KSP
            </h3>
            <div class="card-tools">
                <a href="{{ route('admin.accounting.journals') }}" class="btn btn-info btn-sm mr-1">
                    <i class="fas fa-clipboard-list mr-1"></i> Buku Jurnál
                </a>
                <a href="{{ route('admin.accounting.ledger') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-file-invoice mr-1"></i> Buku Boot (Ledger)
                </a>
            </div>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover m-0">
                <thead class="bg-light">
                    <tr>
                        <th style="width: 120px;">Kódigu</th>
                        <th>Naran Konta</th>
                        <th>Klasifikasaun (Tipu)</th>
                        <th>Saldu Normál</th>
                        <th>Estatutu Sistema</th>
                        <th class="text-center">Asaun</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($accounts as $acc)
                        <tr>
                            <td><code class="font-weight-bold h6 text-success">{{ $acc->code }}</code></td>
                            <td class="font-weight-bold">{{ $acc->name }}</td>
                            <td>
                                @php
                                    $badge = match($acc->type->value ?? $acc->type) {
                                        'asset' => 'badge-primary',
                                        'liability' => 'badge-warning text-dark',
                                        'equity' => 'badge-info',
                                        'revenue' => 'badge-success',
                                        'expense' => 'badge-danger',
                                        default => 'badge-secondary',
                                    };
                                @endphp
                                <span class="badge {{ $badge }} p-2">
                                    {{ $acc->type->label() ?? ucfirst($acc->type) }}
                                </span>
                            </td>
                            <td>
                                <span class="badge {{ $acc->normal_balance === 'debit' ? 'badge-light border-primary' : 'badge-light border-success' }} border font-weight-bold">
                                    {{ strtoupper($acc->normal_balance) }}
                                </span>
                            </td>
                            <td>
                                @if($acc->is_system)
                                    <span class="badge badge-light border"><i class="fas fa-lock text-muted mr-1"></i> Padraun Sistema</span>
                                @else
                                    <span class="badge badge-light border">Personalizadu</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.accounting.ledger', ['coa_code' => $acc->code]) }}" class="btn btn-outline-primary btn-xs">
                                    <i class="fas fa-search mr-1"></i> Ledger
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">La hetan plano de kontas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
