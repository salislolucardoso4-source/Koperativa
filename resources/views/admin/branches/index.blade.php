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
        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <h3 class="card-title font-weight-bold">
                <i class="fas fa-sitemap mr-1 text-success"></i> Sukursál Kooperativa iha Timor-Leste
            </h3>
            <div class="card-tools">
                <a href="{{ route('admin.branches.create') }}" class="btn btn-emerald btn-sm">
                    <i class="fas fa-plus mr-1"></i> Aumenta Sukursál Foun
                </a>
            </div>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover m-0">
                <thead class="bg-light">
                    <tr>
                        <th>Kódigu</th>
                        <th>Naran Sukursál</th>
                        <th>Munisípiu</th>
                        <th>Gerente</th>
                        <th>Telefone</th>
                        <th class="text-center">Total Membru</th>
                        <th class="text-center">Total Kréditu</th>
                        <th>Status</th>
                        <th class="text-center">Asaun</th>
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
                                <strong>{{ $b->municipality }}</strong>
                                @if($b->administrative_post || $b->suco)
                                    <br><small class="text-muted"><i class="fas fa-map-pin text-info"></i> {{ implode(' • ', array_filter([$b->administrative_post, $b->suco, $b->aldeia])) }}</small>
                                @endif
                            </td>
                            <td>{{ $b->manager_name ?? '-' }}</td>
                            <td>{{ $b->phone }}</td>
                            <td class="text-center font-weight-bold">{{ $b->members_count }}</td>
                            <td class="text-center font-weight-bold">{{ $b->loans_count }}</td>
                            <td>
                                <span class="badge {{ $b->is_active ? 'badge-success' : 'badge-secondary' }}">
                                    {{ $b->is_active ? 'Ativu' : 'Inativu' }}
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.branches.edit', $b->id) }}" class="btn btn-warning btn-sm" title="Hadia">
                                    <i class="fas fa-edit"></i> Hadia
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-4 text-muted">La iha dadus sukursál.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
