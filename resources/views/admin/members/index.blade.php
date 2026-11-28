@extends('layouts.admin')

@section('title', 'Lista Membru Sira')
@section('page-title', 'Jestaun Membru Kooperativa')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Membru Sira</li>
@endsection

@section('content')
<div class="card card-outline card-success shadow-sm">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <h3 class="card-title font-weight-bold">
                <i class="fas fa-users mr-1 text-success"></i> Lista Membru Sira
            </h3>
            <a href="{{ route('admin.members.create') }}" class="btn btn-emerald btn-sm">
                <i class="fas fa-user-plus mr-1"></i> Rejista Membru Foun
            </a>
        </div>
    </div>
    <div class="card-body">
        <!-- Filter Form -->
        <form method="GET" action="{{ route('admin.members.index') }}" class="mb-4">
            <div class="row">
                <div class="col-md-4 mb-2">
                    <input type="text" name="search" class="form-control" placeholder="Buka CIF, Naran, No. BI, ka Telefone..." value="{{ $filters['search'] ?? '' }}">
                </div>
                <div class="col-md-3 mb-2">
                    <select name="status" class="form-control">
                        <option value="">-- Status Hotu --</option>
                        @foreach(\App\Enums\MemberStatus::cases() as $st)
                            <option value="{{ $st->value }}" {{ ($filters['status'] ?? '') === $st->value ? 'selected' : '' }}>
                                {{ $st->label() }}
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
                        <th>CIF</th>
                        <th>Naran Kompletu</th>
                        <th>Sukursál</th>
                        <th>Dokumentu Identidade</th>
                        <th>Telefone</th>
                        <th>Status</th>
                        <th>Data Rejistu</th>
                        <th class="text-center">Asaun</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($members as $m)
                        <tr>
                            <td class="font-weight-bold text-success">{{ $m->cif_number }}</td>
                            <td>
                                <strong>{{ $m->full_name }}</strong>
                                <br>
                                <small class="text-muted"><i class="fas fa-briefcase"></i> {{ $m->occupation }}</small>
                            </td>
                            <td><span class="badge badge-light border">{{ $m->branch->name ?? '-' }}</span></td>
                            <td>
                                <small class="badge badge-secondary">{{ $m->id_card_type }}</small>
                                <code>{{ $m->id_card_number }}</code>
                            </td>
                            <td>{{ $m->phone }}</td>
                            <td>
                                <span class="{{ $m->status->badgeClass() }}">
                                    {{ $m->status->label() }}
                                </span>
                            </td>
                            <td><small>{{ $m->created_at->format('d/m/Y') }}</small></td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.members.show', $m->id) }}" class="btn btn-info" title="Haree Detallu">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.members.card', $m->id) }}" class="btn btn-success" target="_blank" title="Kartaun Membru">
                                        <i class="fas fa-id-card"></i>
                                    </a>
                                    <a href="{{ route('admin.members.edit', $m->id) }}" class="btn btn-warning" title="Hadia">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">
                                <i class="fas fa-user-slash fa-2x mb-2 d-block"></i>
                                La hetan dadus membru tuir filtru ne'e.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $members->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection
