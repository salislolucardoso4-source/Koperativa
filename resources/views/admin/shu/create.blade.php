@extends('layouts.admin')

@section('title', 'Kalkula SHU Foun')
@section('page-title', 'Formuláriu Kalkulasaun SHU')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.shu.index') }}">SHU</a></li>
    <li class="breadcrumb-item active">Kalkula Foun</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card card-outline card-success shadow-sm">
            <div class="card-header">
                <h3 class="card-title font-weight-bold">
                    <i class="fas fa-calculator mr-1 text-success"></i> Parámetru Fahe SHU ba Membru Sira
                </h3>
            </div>
            <form action="{{ route('admin.shu.store') }}" method="POST">
                @csrf
                <div class="card-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle mr-1"></i>
                        Fórmula Kalkulasaun SHU Membru:
                        <br>
                        <code>SHU = (Saldu Poupança / Total Poupança) × Pool Poupança + (Funan Selu / Total Funan Selu) × Pool Kréditu</code>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="font-weight-bold">Tinan Fiskál (Ano Fiscal) <span class="text-danger">*</span></label>
                            <input type="number" name="fiscal_year" class="form-control" value="{{ old('fiscal_year', $currentYear) }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="font-weight-bold">Sukursál (Opcional - Mamuk = Hotu-hotu)</label>
                            <select name="branch_id" class="form-control">
                                <option value="">-- Sukursál Hotu (Konsolidadu) --</option>
                                @foreach($branches as $b)
                                    <option value="{{ $b->id }}" {{ old('branch_id') == $b->id ? 'selected' : '' }}>
                                        {{ $b->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label class="font-weight-bold">Total Lukru Líkidu Kooperativa ($ USD) <span class="text-danger">*</span></label>
                        <div class="input-group input-group-lg">
                            <div class="input-group-prepend"><span class="input-group-text bg-success text-white font-weight-bold">$</span></div>
                            <input type="number" step="0.01" min="1" name="total_net_profit" class="form-control font-weight-bold text-success" value="{{ old('total_net_profit', '5000.00') }}" required>
                        </div>
                    </div>

                    <h5 class="font-weight-bold text-dark border-bottom pb-2 mt-4 mb-3">
                        Persentajen Fahe Pool (Total tenke 100%)
                    </h5>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="font-weight-bold">Pool Poupança (%) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" step="0.1" name="member_saving_pool_percent" class="form-control" value="{{ old('member_saving_pool_percent', '40.0') }}" required>
                                <div class="input-group-append"><span class="input-group-text">%</span></div>
                            </div>
                            <small class="text-muted">Fahe tuir saldu poupança membru</small>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="font-weight-bold">Pool Kréditu (%) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" step="0.1" name="member_loan_pool_percent" class="form-control" value="{{ old('member_loan_pool_percent', '40.0') }}" required>
                                <div class="input-group-append"><span class="input-group-text">%</span></div>
                            </div>
                            <small class="text-muted">Fahe tuir funan ne'ebé membru selu</small>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="font-weight-bold">Fundu Rezerva (%) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" step="0.1" name="reserve_fund_percent" class="form-control" value="{{ old('reserve_fund_percent', '20.0') }}" required>
                                <div class="input-group-append"><span class="input-group-text">%</span></div>
                            </div>
                            <small class="text-muted">Rai hanesan rezerva kapitál kooperativa</small>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-light text-right">
                    <a href="{{ route('admin.shu.index') }}" class="btn btn-secondary mr-2">Kansela</a>
                    <button type="submit" class="btn btn-emerald px-4 font-weight-bold">
                        <i class="fas fa-calculator mr-1"></i> Kalkula & Jera Esboso SHU
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
