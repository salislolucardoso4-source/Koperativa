@extends('layouts.frontend')

@section('title', 'Verifikasaun Kartaun Membru - ' . $member->cif_number)

@section('content')
<div class="container py-5 my-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden text-center">
                <div class="bg-emerald p-4 text-white">
                    <div class="bg-white rounded-circle d-inline-flex p-3 text-success shadow-sm mb-3">
                        <i class="fa-solid fa-circle-check fa-3x text-emerald"></i>
                    </div>
                    <h3 class="fw-bold mb-1">Membru Rejistadu Válidu</h3>
                    <p class="text-white-50 small mb-0">Sistema Verifikasaun KSP Timor-Leste</p>
                </div>

                <div class="card-body p-4 p-md-5">
                    @if($member->photo_path)
                        <img src="{{ asset('storage/' . $member->photo_path) }}" alt="{{ $member->full_name }}" class="rounded-circle shadow-sm border mb-3" style="width: 100px; height: 100px; object-fit: cover;">
                    @else
                        <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center border shadow-sm mb-3" style="width: 90px; height: 90px;">
                            <i class="fa-solid fa-user-check fa-3x text-secondary"></i>
                        </div>
                    @endif

                    <h4 class="fw-bold text-dark mb-1">{{ $member->full_name }}</h4>
                    <span class="badge bg-warning text-dark px-3 py-1 rounded-pill fw-bold mb-3">
                        CIF: {{ $member->cif_number }}
                    </span>

                    <table class="table table-bordered table-striped text-start small mb-4">
                        <tr>
                            <td class="text-muted fw-bold">Estatutu Membru:</td>
                            <td>
                                <span class="{{ $member->status->badgeClass() }} px-2 py-1">
                                    {{ $member->status->label() }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted fw-bold">Sukursál Orijin:</td>
                            <td><b>{{ $member->branch->name }}</b> ({{ $member->branch->code }})</td>
                        </tr>
                        <tr>
                            <td class="text-muted fw-bold">Munisípiu / Suku:</td>
                            <td>{{ $member->municipality }} - {{ $member->suco }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted fw-bold">Profisaun:</td>
                            <td>{{ $member->occupation }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted fw-bold">Data Filia:</td>
                            <td>{{ $member->joined_at ? $member->joined_at->format('d F Y') : '-' }}</td>
                        </tr>
                    </table>

                    <div class="alert alert-success border-0 small rounded-3 mb-0">
                        <i class="fa-solid fa-shield-halved me-1"></i>
                        Kartaun ne'e emite ofisiálmente husi Kooperativa Poupança no Kréditu Multi-Sukursál Timor-Leste.
                    </div>
                </div>

                <div class="card-footer bg-light border-0 py-3">
                    <a href="{{ route('home') }}" class="btn btn-outline-secondary rounded-pill btn-sm px-4">
                        <i class="fa-solid fa-house me-1"></i> Fila ba Pájina Inisiál
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
