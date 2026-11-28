@extends('layouts.admin')

@section('title', 'Jestaun Aset Kooperativa')
@section('page-title', 'Jestaun Aset Kooperativa')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
    <li class="breadcrumb-item active">Aset Kooperativa</li>
@endsection

@section('content')
<div class="container-fluid">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="row">
        <div class="col-12">
            <div class="card card-outline card-success">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title font-weight-bold">
                        <i class="fas fa-boxes mr-1"></i> Lista Aset Kooperativa
                    </h3>
                    <div class="card-tools ml-auto">
                        <a href="{{ route('admin.assets.create') }}" class="btn btn-emerald btn-sm">
                            <i class="fas fa-plus-circle mr-1"></i> Rejista Aset Foun
                        </a>
                        <a href="{{ route('admin.rentals.create') }}" class="btn btn-primary btn-sm ml-2">
                            <i class="fas fa-file-invoice-dollar mr-1"></i> Aluga Aset (Rental)
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead class="bg-light">
                                <tr>
                                    <th>Kódigu</th>
                                    <th>Naran Aset</th>
                                    <th>Kategoria</th>
                                    <th>Kondisaun</th>
                                    <th>Tarifa Loron</th>
                                    <th>Tarifa Oras</th>
                                    <th>Status</th>
                                    <th>Sukursál</th>
                                    <th class="text-center">Asaun</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($assets as $asset)
                                    <tr>
                                        <td><span class="badge badge-secondary font-mono">{{ $asset->asset_code }}</span></td>
                                        <td class="font-weight-bold">{{ $asset->name }}</td>
                                        <td>{{ $asset->category }}</td>
                                        <td>
                                            <span class="badge badge-info">{{ $asset->condition }}</span>
                                        </td>
                                        <td class="font-weight-bold text-success">{{ format_currency($asset->rental_rate_daily) }}</td>
                                        <td>{{ format_currency($asset->rental_rate_hourly) }}</td>
                                        <td>
                                            @if($asset->status === 'available')
                                                <span class="badge badge-success">Disponivel</span>
                                            @elseif($asset->status === 'rented')
                                                <span class="badge badge-warning text-dark">Alugadu</span>
                                            @elseif($asset->status === 'maintenance')
                                                <span class="badge badge-danger">Manutensaun</span>
                                            @else
                                                <span class="badge badge-secondary">{{ ucfirst($asset->status) }}</span>
                                            @endif
                                        </td>
                                        <td>{{ $asset->branch->name ?? '-' }}</td>
                                        <td class="text-center">
                                            <a href="{{ route('admin.assets.edit', $asset->id) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            @if($asset->status === 'available')
                                                <a href="{{ route('admin.rentals.create') }}?asset_id={{ $asset->id }}" class="btn btn-sm btn-success" title="Aluga Aset">
                                                    <i class="fas fa-handshake"></i>
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center py-4 text-muted">Seidauk iha dadus aset kooperativa.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">
                        {{ $assets->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
