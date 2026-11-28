@extends('layouts.admin')

@section('title', 'Lista Kréditu Sira')
@section('page-title', 'Jestaun Kréditu & Finansiamentu')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Kréditu Sira</li>
@endsection

@section('content')
<div class="card card-outline card-primary shadow-sm">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <h3 class="card-title font-weight-bold">
                <i class="fas fa-hand-holding-usd mr-1 text-primary"></i> Kartiera & Proposta Kréditu
            </h3>
            <div class="card-tools">
                <a href="{{ route('admin.loans.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus mr-1"></i> Proposta Kréditu Foun
                </a>
            </div>
        </div>
    </div>
    <div class="card-body">
        <!-- Filter Form -->
        <form method="GET" action="{{ route('admin.loans.index') }}" class="mb-4">
            <div class="row">
                <div class="col-md-3 mb-2">
                    <input type="text" name="search" class="form-control" placeholder="Buka Núm. Kréditu, CIF, Naran..." value="{{ $filters['search'] ?? '' }}">
                </div>
                <div class="col-md-3 mb-2">
                    <select name="status" class="form-control">
                        <option value="">-- Status Kréditu Hotu --</option>
                        @foreach($statuses as $st)
                            <option value="{{ $st->value }}" {{ ($filters['status'] ?? '') === $st->value ? 'selected' : '' }}>
                                {{ $st->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-2">
                    <select name="collectibility" class="form-control">
                        <option value="">-- Kolektibilidade (NPL) Hotu --</option>
                        @foreach($collectibilities as $cl)
                            <option value="{{ $cl->value }}" {{ ($filters['collectibility'] ?? '') === $cl->value ? 'selected' : '' }}>
                                {{ $cl->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-2">
                    <select name="branch_id" class="form-control">
                        <option value="">-- Sukursál Hotu --</option>
                        @foreach($branches as $b)
                            <option value="{{ $b->id }}" {{ (string)($filters['branch_id'] ?? '') === (string)$b->id ? 'selected' : '' }}>
                                {{ $b->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-12 text-right">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="fas fa-filter mr-1"></i> Aplika Filtru
                    </button>
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead class="bg-light">
                    <tr>
                        <th>Núm. Kréditu</th>
                        <th>Membru</th>
                        <th>Produtu</th>
                        <th class="text-right">Montante Prinsipál</th>
                        <th class="text-right">Saldu Restante</th>
                        <th>Prazu</th>
                        <th>Status</th>
                        <th>Kolektibilidade</th>
                        <th class="text-center">Asaun</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($loans as $ln)
                        <tr>
                            <td>
                                <a href="{{ route('admin.loans.show', $ln->id) }}" class="font-weight-bold text-primary">
                                    {{ $ln->loan_number }}
                                </a>
                                <br><small class="text-muted">{{ $ln->created_at->format('d/m/Y') }}</small>
                            </td>
                            <td>
                                <strong>{{ $ln->member->full_name ?? '-' }}</strong>
                                <br><small class="text-muted">CIF: {{ $ln->member->cif_number ?? '-' }} | {{ $ln->branch->name ?? '-' }}</small>
                            </td>
                            <td>
                                <strong>{{ $ln->loanProduct->name ?? '-' }}</strong>
                                <br><small class="badge badge-light border">{{ strtoupper($ln->interest_method->value) }} ({{ $ln->interest_rate }}%/fulan)</small>
                            </td>
                            <td class="text-right font-weight-bold">${{ number_format((float)$ln->principal_amount, 2) }}</td>
                            <td class="text-right font-weight-bold text-danger">
                                ${{ number_format((float)$ln->remaining_principal, 2) }}
                            </td>
                            <td>{{ $ln->tenor_months }} fulan</td>
                            <td>
                                <span class="{{ $ln->status->badgeClass() }}">
                                    {{ $ln->status->label() }}
                                </span>
                            </td>
                            <td>
                                <span class="{{ $ln->collectibility->badgeClass() }}">
                                    {{ $ln->collectibility->label() }}
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.loans.show', $ln->id) }}" class="btn btn-info btn-sm">
                                    <i class="fas fa-eye mr-1"></i> Detallu
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-4 text-muted">
                                <i class="fas fa-hand-holding-usd fa-2x mb-2 d-block"></i>
                                La hetan dadus kréditu tuir filtru ne'e.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $loans->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection
