@extends('layouts.admin')

@section('title', 'Detallu Sukursál - ' . $branch->name)
@section('page-title', 'Detallu Sukursál')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.branches.index') }}">Sukursál Sira</a></li>
    <li class="breadcrumb-item active">{{ $branch->code }}</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-9">
        <div class="card card-outline card-success shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
                <h3 class="card-title font-weight-bold mb-0">
                    <i class="fas fa-building mr-1 text-success"></i> {{ $branch->name }}
                    <code class="ml-2 text-success">{{ $branch->code }}</code>
                </h3>
                <span class="badge {{ $branch->is_active ? 'badge-success' : 'badge-secondary' }} px-3 py-1">
                    {{ $branch->is_active ? 'Ativu' : 'Inativu' }}
                </span>
            </div>
            <div class="card-body">
                <!-- Quick KPI Stats -->
                <div class="row mb-4">
                    <div class="col-6 col-md-3 mb-2">
                        <div class="border rounded p-3 text-center bg-light">
                            <div class="text-muted small font-weight-bold">Total Membru</div>
                            <div class="h4 font-weight-bold text-success mb-0">{{ $branch->members_count }}</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3 mb-2">
                        <div class="border rounded p-3 text-center bg-light">
                            <div class="text-muted small font-weight-bold">Konta Poupança</div>
                            <div class="h4 font-weight-bold text-info mb-0">{{ $branch->member_savings_count }}</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3 mb-2">
                        <div class="border rounded p-3 text-center bg-light">
                            <div class="text-muted small font-weight-bold">Total Kréditu</div>
                            <div class="h4 font-weight-bold text-primary mb-0">{{ $branch->loans_count }}</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3 mb-2">
                        <div class="border rounded p-3 text-center bg-light">
                            <div class="text-muted small font-weight-bold">Staf / Uzuariu</div>
                            <div class="h4 font-weight-bold text-dark mb-0">{{ $branch->users_count }}</div>
                        </div>
                    </div>
                </div>

                <!-- Detail Table -->
                <table class="table table-bordered mb-0">
                    <tbody>
                        <tr>
                            <th style="width: 30%;" class="bg-light">Kódigu Sukursál</th>
                            <td><code>{{ $branch->code }}</code></td>
                        </tr>
                        <tr>
                            <th class="bg-light">Naran Sukursál</th>
                            <td><strong>{{ $branch->name }}</strong></td>
                        </tr>
                        <tr>
                            <th class="bg-light">Naran Grupu</th>
                            <td>
                                @if($branch->group_name)
                                    <span class="badge badge-info px-2 py-1">{{ $branch->group_name }}</span>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th class="bg-light">Gerente Sukursál</th>
                            <td>{{ $branch->manager_name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Telefone</th>
                            <td>{{ $branch->phone }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Munisípiu</th>
                            <td>{{ $branch->municipality }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Postu Administrativu</th>
                            <td>{{ $branch->administrative_post ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Suku</th>
                            <td>{{ $branch->suco ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Aldeia</th>
                            <td>{{ $branch->aldeia ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Enderesu Kompletu</th>
                            <td>{{ $branch->address }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Koordenada GPS</th>
                            <td>
                                @if($branch->latitude && $branch->longitude)
                                    {{ $branch->latitude }}, {{ $branch->longitude }}
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-light d-flex justify-content-between align-items-center">
                <a href="{{ route('admin.branches.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left mr-1"></i> Fila ba Lista
                </a>
                <div>
                    <a href="{{ route('admin.branches.edit', $branch->id) }}" class="btn btn-warning font-weight-bold mr-1">
                        <i class="fas fa-edit mr-1"></i> Hadia
                    </a>
                    <form action="{{ route('admin.branches.destroy', $branch->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Tebes atu hamoos sukursál {{ addslashes($branch->name) }}?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger font-weight-bold">
                            <i class="fas fa-trash mr-1"></i> Hamoos
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
