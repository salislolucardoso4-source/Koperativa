@extends('layouts.admin')

@section('title', 'Konfigurasaun Sistema & Moeda')
@section('page-title', 'Konfigurasaun Sistema & Moeda')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
    <li class="breadcrumb-item active">Konfigurasaun</li>
@endsection

@section('content')
<div class="container-fluid">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row">
            <!-- 1. Cooperative Profile, Logo & Favicon -->
            <div class="col-md-6">
                <!-- Branding: Logo & Favicon -->
                <div class="card card-outline card-success mb-4">
                    <div class="card-header">
                        <h5 class="card-title font-weight-bold">
                            <i class="fas fa-image mr-1"></i> 1. Logo & Favicon Kooperativa
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <!-- Logo Upload -->
                            <div class="col-sm-6 text-center border-right">
                                <label class="font-weight-bold d-block text-dark mb-2">Logo Prinsipál</label>
                                <div class="mb-3 p-3 bg-light rounded border d-flex align-items-center justify-content-center" style="min-height: 120px;">
                                    @if(app_logo_url())
                                        <img id="logo-preview" src="{{ app_logo_url() }}" alt="Logo Kooperativa" class="img-fluid" style="max-height: 90px; object-fit: contain;">
                                    @else
                                        <div id="logo-preview-placeholder" class="text-center text-muted">
                                            <i class="fas fa-hand-holding-usd fa-3x text-emerald mb-2"></i>
                                            <div class="small">Seidauk iha logo custom</div>
                                        </div>
                                        <img id="logo-preview" src="" alt="Preview" class="img-fluid d-none" style="max-height: 90px; object-fit: contain;">
                                    @endif
                                </div>
                                <div class="custom-file mb-2 text-left">
                                    <input type="file" name="logo" id="logo-input" class="custom-file-input" accept="image/*">
                                    <label class="custom-file-label" for="logo-input">Hili file logo...</label>
                                </div>
                                <small class="text-muted d-block mb-2">Formatu: PNG, JPG, SVG, WebP. Máz. 2MB</small>
                                @if(app_logo_url())
                                    <div class="custom-control custom-checkbox text-danger">
                                        <input type="checkbox" name="remove_logo" value="1" class="custom-control-input" id="remove_logo">
                                        <label class="custom-control-label small" for="remove_logo">Hamos / Reseta Logo</label>
                                    </div>
                                @endif
                            </div>

                            <!-- Favicon Upload -->
                            <div class="col-sm-6 text-center">
                                <label class="font-weight-bold d-block text-dark mb-2">Favicon (Íkone Browser)</label>
                                <div class="mb-3 p-3 bg-light rounded border d-flex align-items-center justify-content-center" style="min-height: 120px;">
                                    @if(app_favicon_url())
                                        <img id="favicon-preview" src="{{ app_favicon_url() }}" alt="Favicon" class="img-thumbnail" style="width: 48px; height: 48px; object-fit: contain;">
                                    @else
                                        <div id="favicon-preview-placeholder" class="text-center text-muted">
                                            <i class="fas fa-globe fa-3x text-info mb-2"></i>
                                            <div class="small">Favicon padrão (Default)</div>
                                        </div>
                                        <img id="favicon-preview" src="" alt="Preview" class="img-thumbnail d-none" style="width: 48px; height: 48px; object-fit: contain;">
                                    @endif
                                </div>
                                <div class="custom-file mb-2 text-left">
                                    <input type="file" name="favicon" id="favicon-input" class="custom-file-input" accept=".ico,.png,.jpg,.svg">
                                    <label class="custom-file-label" for="favicon-input">Hili file favicon...</label>
                                </div>
                                <small class="text-muted d-block mb-2">Formatu: ICO, PNG, SVG (16x16 ka 32x32). Máz. 1MB</small>
                                @if(app_favicon_url())
                                    <div class="custom-control custom-checkbox text-danger">
                                        <input type="checkbox" name="remove_favicon" value="1" class="custom-control-input" id="remove_favicon">
                                        <label class="custom-control-label small" for="remove_favicon">Hamos / Reseta Favicon</label>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Profile Information -->
                <div class="card card-outline card-success">
                    <div class="card-header">
                        <h5 class="card-title font-weight-bold">
                            <i class="fas fa-building mr-1"></i> 2. Perfil Kooperativa
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label for="coop_name">Naran Kooperativa <span class="text-danger">*</span></label>
                            <input type="text" name="coop_name" id="coop_name" class="form-control" value="{{ old('coop_name', $settings['coop_name']) }}" required>
                        </div>

                        <div class="form-group">
                            <label for="coop_legal_number">Númeru Legal / Sertifikadu Rejistu</label>
                            <input type="text" name="coop_legal_number" id="coop_legal_number" class="form-control" value="{{ old('coop_legal_number', $settings['coop_legal_number']) }}">
                        </div>

                        <div class="form-group">
                            <label for="coop_chairman">Naran Presidente / Dirijente Prinsipál</label>
                            <input type="text" name="coop_chairman" id="coop_chairman" class="form-control" value="{{ old('coop_chairman', $settings['coop_chairman']) }}">
                        </div>

                        <div class="form-group">
                            <label for="coop_address">Enderesu Sentrál <span class="text-danger">*</span></label>
                            <textarea name="coop_address" id="coop_address" rows="2" class="form-control" required>{{ old('coop_address', $settings['coop_address']) }}</textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label for="coop_phone">Telefona Sentrál <span class="text-danger">*</span></label>
                                <input type="text" name="coop_phone" id="coop_phone" class="form-control" value="{{ old('coop_phone', $settings['coop_phone']) }}" required>
                            </div>
                            <div class="col-md-6 form-group">
                                <label for="coop_email">Email Ofisiál <span class="text-danger">*</span></label>
                                <input type="email" name="coop_email" id="coop_email" class="form-control" value="{{ old('coop_email', $settings['coop_email']) }}" required>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. Currency, Fiscal Year & KSP Parameters -->
            <div class="col-md-6">
                <!-- Currency & Localization Settings -->
                <div class="card card-outline card-primary mb-4">
                    <div class="card-header">
                        <h5 class="card-title font-weight-bold">
                            <i class="fas fa-dollar-sign mr-1"></i> 2. Konfigurasaun Moeda & Formatasaun (USD Timor-Leste)
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label for="currency_code">Kódigu Moeda (ISO) <span class="text-danger">*</span></label>
                                <input type="text" name="currency_code" id="currency_code" class="form-control font-weight-bold" value="{{ old('currency_code', $settings['currency_code']) }}" required placeholder="USD">
                            </div>

                            <div class="col-md-6 form-group">
                                <label for="currency_symbol">Símbolu Moeda <span class="text-danger">*</span></label>
                                <input type="text" name="currency_symbol" id="currency_symbol" class="form-control font-weight-bold text-success" value="{{ old('currency_symbol', $settings['currency_symbol']) }}" required placeholder="$">
                            </div>

                            <div class="col-md-6 form-group">
                                <label for="currency_position">Posisaun Símbolu <span class="text-danger">*</span></label>
                                <select name="currency_position" id="currency_position" class="form-control" required>
                                    <option value="before" {{ old('currency_position', $settings['currency_position']) === 'before' ? 'selected' : '' }}>Oin / Sebelum ($100.00)</option>
                                    <option value="after" {{ old('currency_position', $settings['currency_position']) === 'after' ? 'selected' : '' }}>Kotuk / Sesudah (100.00 $)</option>
                                </select>
                            </div>

                            <div class="col-md-6 form-group">
                                <label for="currency_decimal_digits">Díjitu Desimál <span class="text-danger">*</span></label>
                                <input type="number" min="0" max="4" name="currency_decimal_digits" id="currency_decimal_digits" class="form-control" value="{{ old('currency_decimal_digits', $settings['currency_decimal_digits']) }}" required>
                            </div>

                            <div class="col-md-6 form-group">
                                <label for="currency_decimal_separator">Separadór Desimál <span class="text-danger">*</span></label>
                                <input type="text" name="currency_decimal_separator" id="currency_decimal_separator" class="form-control" value="{{ old('currency_decimal_separator', $settings['currency_decimal_separator']) }}" required placeholder=".">
                            </div>

                            <div class="col-md-6 form-group">
                                <label for="currency_thousand_separator">Separadór Rihun (Thousand)</label>
                                <input type="text" name="currency_thousand_separator" id="currency_thousand_separator" class="form-control" value="{{ old('currency_thousand_separator', $settings['currency_thousand_separator']) }}" placeholder=",">
                            </div>
                        </div>

                        <div class="alert alert-info py-2 mb-0">
                            <small><i class="fas fa-info-circle mr-1"></i> Preview Formatasaun: <strong>{{ format_currency(1250000.75) }}</strong></small>
                        </div>
                    </div>
                </div>

                <!-- Fiscal Year & SHU Distribution Parameters -->
                <div class="card card-outline card-warning">
                    <div class="card-header">
                        <h5 class="card-title font-weight-bold">
                            <i class="fas fa-sliders-h mr-1"></i> 3. Tinan Fiskál & Parámetru Alokasaun SHU
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label for="active_fiscal_year">Tinan Fiskál Ativu <span class="text-danger">*</span></label>
                            <input type="number" name="active_fiscal_year" id="active_fiscal_year" class="form-control font-weight-bold" value="{{ old('active_fiscal_year', $settings['active_fiscal_year']) }}" required>
                        </div>

                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label for="default_saving_shu_percent">Jasa Modal (%)</label>
                                <input type="number" step="0.1" name="default_saving_shu_percent" id="default_saving_shu_percent" class="form-control" value="{{ old('default_saving_shu_percent', $settings['default_saving_shu_percent']) }}" required>
                            </div>
                            <div class="col-md-4 form-group">
                                <label for="default_loan_shu_percent">Jasa Usaha (%)</label>
                                <input type="number" step="0.1" name="default_loan_shu_percent" id="default_loan_shu_percent" class="form-control" value="{{ old('default_loan_shu_percent', $settings['default_loan_shu_percent']) }}" required>
                            </div>
                            <div class="col-md-4 form-group">
                                <label for="default_reserve_fund_percent">Fundu Rezerva (%)</label>
                                <input type="number" step="0.1" name="default_reserve_fund_percent" id="default_reserve_fund_percent" class="form-control" value="{{ old('default_reserve_fund_percent', $settings['default_reserve_fund_percent']) }}" required>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-5">
            <div class="col-12 text-right">
                <button type="submit" class="btn btn-emerald btn-lg px-5 shadow">
                    <i class="fas fa-save mr-2"></i> Rai Konfigurasaun Hotu
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    // Live preview for Logo
    document.getElementById('logo-input').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(evt) {
                const img = document.getElementById('logo-preview');
                const placeholder = document.getElementById('logo-preview-placeholder');
                img.src = evt.target.result;
                img.classList.remove('d-none');
                if (placeholder) placeholder.classList.add('d-none');
            };
            reader.readAsDataURL(file);
            this.nextElementSibling.innerText = file.name;
        }
    });

    // Live preview for Favicon
    document.getElementById('favicon-input').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(evt) {
                const img = document.getElementById('favicon-preview');
                const placeholder = document.getElementById('favicon-preview-placeholder');
                img.src = evt.target.result;
                img.classList.remove('d-none');
                if (placeholder) placeholder.classList.add('d-none');
            };
            reader.readAsDataURL(file);
            this.nextElementSibling.innerText = file.name;
        }
    });
</script>
@endpush
