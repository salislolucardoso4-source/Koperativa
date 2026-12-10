@extends('layouts.admin')

@section('title', 'Sukursál Sira')
@section('page-title', 'Rede Sukursál Kooperativa')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Sukursál Sira</li>
@endsection

@section('content')
<div class="card card-outline card-success shadow-sm">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap" style="gap: 0.5rem;">
            <h3 class="card-title font-weight-bold mb-0">
                <i class="fas fa-sitemap mr-1 text-success"></i> Sukursál Kooperativa iha Timor-Leste
            </h3>
            <div class="card-tools d-flex align-items-center" style="gap: 0.5rem;">
                <a href="{{ route('admin.groups.index') }}" class="btn btn-outline-info btn-sm">
                    <i class="fas fa-layer-group mr-1"></i> Naran Grupu
                </a>
                <a href="{{ route('admin.branches.create') }}" class="btn btn-emerald btn-sm">
                    <i class="fas fa-plus mr-1"></i> Aumenta Sukursál Foun
                </a>
            </div>
        </div>
    </div>

    <!-- Search & Group Filter Bar -->
    <div class="card-body border-bottom py-2 bg-light">
        <form action="{{ route('admin.branches.index') }}" method="GET" class="form-row align-items-center">
            <div class="col-md-5 mb-2 mb-md-0">
                <input type="text" name="search" class="form-control form-control-sm" value="{{ request('search') }}" placeholder="Buka kódigu, naran sukursál, munisípiu, posto, aldeia...">
            </div>
            <div class="col-md-4 mb-2 mb-md-0">
                <select name="group_name" class="form-control form-control-sm">
                    <option value="">-- Naran Grupu Hotu --</option>
                    @foreach($groups as $grp)
                        <option value="{{ $grp->name }}" {{ request('group_name') === $grp->name ? 'selected' : '' }}>
                            {{ $grp->name }} ({{ $grp->code }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 text-md-right">
                <button type="submit" class="btn btn-sm btn-emerald">
                    <i class="fas fa-search mr-1"></i> Buka
                </button>
                @if(request('search') || request('group_name'))
                    <a href="{{ route('admin.branches.index') }}" class="btn btn-sm btn-secondary ml-1">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover m-0">
                <thead class="bg-light">
                    <tr>
                        <th>Kódigu</th>
                        <th>Naran Sukursál</th>
                        <th>Naran Grupu</th>
                        <th>Munisípiu</th>
                        <th>Posto</th>
                        <th>Aldeia</th>
                        <th>Gerente</th>
                        <th>Telefone</th>
                        <th class="text-center">Total Membru</th>
                        <th class="text-center">Total Kréditu</th>
                        <th>Status</th>
                        <th class="text-center" style="min-width: 210px;">Asaun</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($branches as $b)
                        <tr>
                            <td><code class="font-weight-bold h6 text-success">{{ $b->code }}</code></td>
                            <td>
                                <strong>{{ $b->name }}</strong>
                                <br><small class="text-muted"><i class="fas fa-map-marker-alt"></i> {{ $b->address }}</small>
                            </td>
                            <td>
                                @if($b->group_name)
                                    <span class="badge badge-info px-2 py-1">{{ $b->group_name }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $b->municipality }}</strong>
                                @if($b->suco)
                                    <br><small class="text-muted">Suku: {{ $b->suco }}</small>
                                @endif
                            </td>
                            <td>{{ $b->administrative_post ?? '-' }}</td>
                            <td>{{ $b->aldeia ?? '-' }}</td>
                            <td>{{ $b->manager_name ?? '-' }}</td>
                            <td>{{ $b->phone }}</td>
                            <td class="text-center font-weight-bold">{{ $b->members_count }}</td>
                            <td class="text-center font-weight-bold">{{ $b->loans_count }}</td>
                            <td>
                                <span class="badge {{ $b->is_active ? 'badge-success' : 'badge-secondary' }}">
                                    {{ $b->is_active ? 'Ativu' : 'Inativu' }}
                                </span>
                            </td>
                            <td class="text-center text-nowrap">
                                <a href="{{ route('admin.branches.show', $b->id) }}" class="btn btn-info btn-sm" title="Detallu">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.branches.edit', $b->id) }}" class="btn btn-warning btn-sm" title="Hadia">
                                    <i class="fas fa-edit"></i> Hadia
                                </a>
                                <form action="{{ route('admin.branches.destroy', $b->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Tebes atu hamoos sukursál {{ addslashes($b->name) }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Hamoos">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="12" class="text-center py-4 text-muted">La iha dadus sukursál.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
