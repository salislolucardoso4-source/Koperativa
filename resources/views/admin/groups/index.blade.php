@extends('layouts.admin')

@section('title', 'Naran Grupu')
@section('page-title', 'Jestaun Naran Grupu')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Naran Grupu</li>
@endsection

@section('content')
<div class="card card-outline card-success shadow-sm">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <h3 class="card-title font-weight-bold">
                <i class="fas fa-layer-group mr-1 text-success"></i> Lista Naran Grupu Kooperativa
            </h3>
            <div class="card-tools">
                <a href="{{ route('admin.groups.create') }}" class="btn btn-emerald btn-sm">
                    <i class="fas fa-plus mr-1"></i> Aumenta Grupu Foun
                </a>
            </div>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover m-0">
                <thead class="bg-light">
                    <tr>
                        <th style="width: 110px;">Kódigu</th>
                        <th>Naran Grupu</th>
                        <th>Koordenadór / Xefe</th>
                        <th>Deskrisaun</th>
                        <th class="text-center" style="width: 130px;">Total Sukursál</th>
                        <th class="text-center" style="width: 100px;">Status</th>
                        <th class="text-center" style="width: 170px;">Asaun</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($groups as $g)
                        <tr>
                            <td><code class="font-weight-bold h6 text-success">{{ $g->code }}</code></td>
                            <td><strong>{{ $g->name }}</strong></td>
                            <td>{{ $g->leader_name ?? '-' }}</td>
                            <td><small class="text-muted">{{ $g->description ?? '-' }}</small></td>
                            <td class="text-center">
                                <span class="badge badge-info px-2 py-1">{{ $g->branches_count }} Sukursál</span>
                            </td>
                            <td class="text-center">
                                <span class="badge {{ $g->is_active ? 'badge-success' : 'badge-secondary' }}">
                                    {{ $g->is_active ? 'Ativu' : 'Inativu' }}
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.groups.edit', $g->id) }}" class="btn btn-warning btn-sm" title="Hadia">
                                    <i class="fas fa-edit"></i> Hadia
                                </a>
                                <form action="{{ route('admin.groups.destroy', $g->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Tebes atu hamoos grupu {{ addslashes($g->name) }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Hamoos">
                                        <i class="fas fa-trash"></i> Hamoos
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Seidauk iha dadus grupu.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
