@extends('layouts.admin')

@section('title', 'Rejista Aluguer Aset')
@section('page-title', 'Rejista Aluguer Aset (Rental)')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.rentals.index') }}">Aluguer</a></li>
    <li class="breadcrumb-item active">Foun</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card card-outline card-success">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold">Formuláriu Fatura & Kontratu Aluguer Aset</h3>
                </div>
                <form action="{{ route('admin.rentals.store') }}" method="POST">
                    @csrf
                    <div class="card-body">
                        @if($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $err)
                                        <li>{{ $err }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <h5 class="text-success font-weight-bold border-bottom pb-2 mb-3">1. Dadus Aset & Sukursál</h5>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label for="branch_id">Sukursál Operasionál <span class="text-danger">*</span></label>
                                <select name="branch_id" id="branch_id" class="form-control" required>
                                    @foreach($branches as $b)
                                        <option value="{{ $b->id }}">{{ $b->name }} ({{ $b->code }})</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 form-group">
                                <label for="asset_id">Hili Aset Ne'ebé Atu Aluga <span class="text-danger">*</span></label>
                                <select name="asset_id" id="asset_id" class="form-control" required>
                                    <option value="">-- Hili Aset Disponivel --</option>
                                    @foreach($assets as $asset)
                                        <option value="{{ $asset->id }}" 
                                                data-daily="{{ $asset->rental_rate_daily }}"
                                                data-hourly="{{ $asset->rental_rate_hourly }}"
                                                {{ request('asset_id') == $asset->id ? 'selected' : '' }}>
                                            {{ $asset->name }} ({{ $asset->category }}) - {{ format_currency($asset->rental_rate_daily) }}/loron
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <h5 class="text-success font-weight-bold border-bottom pb-2 mb-3 mt-3">2. Dadus Alugadór (Penyewa)</h5>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label for="member_id">Membru Kooperativa (Opsiun se Membru)</label>
                                <select name="member_id" id="member_id" class="form-control select2">
                                    <option value="">-- La'os Membru (Públiku Jerál) --</option>
                                    @foreach($members as $m)
                                        <option value="{{ $m->id }}" data-name="{{ $m->full_name }}" data-phone="{{ $m->phone }}">
                                            {{ $m->cif_number }} - {{ $m->full_name }} ({{ $m->phone }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 form-group">
                                <label for="renter_name">Naran Alugadór / Instituisaun <span class="text-danger">*</span></label>
                                <input type="text" name="renter_name" id="renter_name" class="form-control" required placeholder="Naran membru ka públiku">
                            </div>

                            <div class="col-md-6 form-group">
                                <label for="renter_phone">Númeru Telefona / WhatsApp <span class="text-danger">*</span></label>
                                <input type="text" name="renter_phone" id="renter_phone" class="form-control" required placeholder="+670 ...">
                            </div>

                            <div class="col-md-6 form-group">
                                <label for="renter_identity_number">Númeru Bilhete Identidade / Eleitorál</label>
                                <input type="text" name="renter_identity_number" id="renter_identity_number" class="form-control" placeholder="Numeru BI">
                            </div>
                        </div>

                        <h5 class="text-success font-weight-bold border-bottom pb-2 mb-3 mt-3">3. Périodu & Tarifa Aluguer</h5>
                        <div class="row">
                            <div class="col-md-3 form-group">
                                <label for="start_date">Data Inísiu <span class="text-danger">*</span></label>
                                <input type="datetime-local" name="start_date" id="start_date" class="form-control" value="{{ date('Y-m-d\TH:i') }}" required>
                            </div>

                            <div class="col-md-3 form-group">
                                <label for="end_date">Data Remata <span class="text-danger">*</span></label>
                                <input type="datetime-local" name="end_date" id="end_date" class="form-control" value="{{ date('Y-m-d\TH:i', strtotime('+1 day')) }}" required>
                            </div>

                            <div class="col-md-3 form-group">
                                <label for="rate_type">Tipu Tarifa <span class="text-danger">*</span></label>
                                <select name="rate_type" id="rate_type" class="form-control" required>
                                    <option value="daily">Loron (Diária)</option>
                                    <option value="hourly">Oras (Hora)</option>
                                </select>
                            </div>

                            <div class="col-md-3 form-group">
                                <label for="duration_units">Durasaun (Loron / Oras) <span class="text-danger">*</span></label>
                                <input type="number" step="0.5" name="duration_units" id="duration_units" class="form-control" value="1" required>
                            </div>

                            <div class="col-md-4 form-group">
                                <label for="deposit_amount">Depózitu Guaranția / Jaminan ($ USD)</label>
                                <input type="number" step="0.01" name="deposit_amount" id="deposit_amount" class="form-control" value="0.00">
                                <small class="text-muted">Sei fila fali wainhira aset entrega di'ak.</small>
                            </div>

                            <div class="col-md-4 form-group">
                                <label for="discount_amount">Deskontu ($ USD)</label>
                                <input type="number" step="0.01" name="discount_amount" id="discount_amount" class="form-control" value="0.00">
                            </div>

                            <div class="col-md-4 form-group">
                                <label for="initial_paid">Selu Uluk / Pagamentu Inisiál ($ USD)</label>
                                <input type="number" step="0.01" name="initial_paid" id="initial_paid" class="form-control" value="0.00">
                            </div>

                            <div class="col-md-4 form-group">
                                <label for="payment_method">Métodu Pagamentu <span class="text-danger">*</span></label>
                                <select name="payment_method" id="payment_method" class="form-control" required>
                                    <option value="cash">Kaixa / Dinheiro Vivo</option>
                                    <option value="bank_transfer">Transferénsia Bankária (BNCTL)</option>
                                </select>
                            </div>

                            <div class="col-md-8 form-group">
                                <label for="notes">Nota / Rekizitu Espesiál</label>
                                <input type="text" name="notes" id="notes" class="form-control" placeholder="Nota adisionál se iha">
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <a href="{{ route('admin.rentals.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left mr-1"></i> Fila
                        </a>
                        <button type="submit" class="btn btn-emerald">
                            <i class="fas fa-save mr-1"></i> Konfirma & Rejista Aluguer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('member_id').addEventListener('change', function() {
        const selected = this.options[this.selectedIndex];
        if (selected.value) {
            document.getElementById('renter_name').value = selected.getAttribute('data-name');
            document.getElementById('renter_phone').value = selected.getAttribute('data-phone');
        }
    });
</script>
@endpush
@endsection
