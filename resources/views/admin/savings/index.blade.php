@extends('layouts.admin')

@section('title', 'Konta Poupança Sira')
@section('page-title', 'Jestaun Konta Poupança')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Poupança</li>
@endsection

@section('content')
<div class="card card-outline card-success shadow-sm">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <h3 class="card-title font-weight-bold">
                <i class="fas fa-piggy-bank mr-1 text-success"></i> Konta Poupança Membru Sira
            </h3>
            <div class="card-tools">
                <a href="{{ route('admin.savings.deposit') }}" class="btn btn-success btn-sm mr-1">
                    <i class="fas fa-plus mr-1"></i> Depózitu
                </a>
                <a href="{{ route('admin.savings.withdrawal') }}" class="btn btn-danger btn-sm mr-1">
                    <i class="fas fa-minus mr-1"></i> Levantamentu
                </a>
                <a href="{{ route('admin.savings.term_deposit') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-lock mr-1"></i> Loke Berjangka
                </a>
            </div>
        </div>
    </div>
    <div class="card-body">
        <!-- Filter -->
        <form method="GET" action="{{ route('admin.savings.index') }}" class="mb-4">
            <div class="row">
                <div class="col-md-4 mb-2">
                    <input type="text" name="search" class="form-control" placeholder="Buka Núm. Konta, CIF, ka Naran Membru..." value="{{ $filters['search'] ?? '' }}">
                </div>
                <div class="col-md-3 mb-2">
                    <select name="saving_type_id" class="form-control">
                        <option value="">-- Tipu Poupança Hotu --</option>
                        @foreach($savingTypes as $st)
                            <option value="{{ $st->id }}" {{ (string)($filters['saving_type_id'] ?? '') === (string)$st->id ? 'selected' : '' }}>
                                {{ $st->name }}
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
                <div class="col-md-2 mb-2">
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
                        <th>Núm. Konta</th>
                        <th>Naran Membru</th>
                        <th>Sukursál</th>
                        <th>Tipu Poupança</th>
                        <th class="text-right">Saldu ($ USD)</th>
                        <th>Status</th>
                        <th class="text-center">Asaun</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($savings as $s)
                        <tr>
                            <td>
                                <a href="{{ route('admin.savings.show', $s->id) }}" class="font-weight-bold text-success">
                                    <code>{{ $s->account_number }}</code>
                                </a>
                            </td>
                            <td>
                                <strong>{{ $s->member->full_name ?? '-' }}</strong>
                                <br><small class="text-muted">CIF: {{ $s->member->cif_number ?? '-' }}</small>
                            </td>
                            <td><span class="badge badge-light border">{{ $s->branch->name ?? '-' }}</span></td>
                            <td>
                                <span class="badge badge-info">{{ $s->savingType->code->value }}</span>
                                {{ $s->savingType->name ?? '-' }}
                                @if($s->maturity_date)
                                    <br><small class="text-danger"><i class="fas fa-clock"></i> Maturidade: {{ $s->maturity_date->format('d/m/Y') }}</small>
                                @endif
                            </td>
                            <td class="text-right font-weight-bold text-success h6 mb-0">
                                ${{ number_format((float)$s->balance, 2) }}
                            </td>
                            <td>
                                <span class="badge {{ $s->status === 'active' ? 'badge-success' : 'badge-secondary' }}">
                                    {{ ucfirst($s->status) }}
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.savings.show', $s->id) }}" class="btn btn-info" title="Haree Mutasaun">
                                        <i class="fas fa-list mr-1"></i> Mutasaun
                                    </a>
                                    <a href="{{ route('admin.savings.deposit', ['saving_id' => $s->id]) }}" class="btn btn-success" title="Depózitu">
                                        <i class="fas fa-plus"></i>
                                    </a>
                                    @if($s->savingType->is_withdrawable)
                                        <a href="{{ route('admin.savings.withdrawal', ['saving_id' => $s->id]) }}" class="btn btn-danger" title="Levantamentu">
                                            <i class="fas fa-minus"></i>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                <i class="fas fa-piggy-bank fa-2x mb-2 d-block"></i>
                                La hetan dadus konta poupança.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $savings->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection
