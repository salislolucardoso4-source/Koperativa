@extends('layouts.admin')

@section('title', 'Rejista Membru Foun')
@section('page-title', 'Formuláriu Rejistrasaun Membru Foun')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.members.index') }}">Membru Sira</a></li>
    <li class="breadcrumb-item active">Rejista Foun</li>
@endsection

@section('content')
<div class="card card-outline card-success shadow-sm">
    <div class="card-header">
        <h3 class="card-title font-weight-bold">
            <i class="fas fa-user-plus mr-1 text-success"></i> Prenxe Dadus Membru Kooperativa
        </h3>
    </div>
    <form action="{{ route('admin.members.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="card-body">
            <!-- Part 1: Sukursal & Identidade -->
            <h5 class="text-success font-weight-bold border-bottom pb-2 mb-3">
                <i class="fas fa-id-badge mr-1"></i> 1. Sukursál & Identidade Pesoál
            </h5>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label font-weight-bold">Sukursál Kooperativa <span class="text-danger">*</span></label>
                    <select name="branch_id" class="form-control" required>
                        @foreach($branches as $b)
                            <option value="{{ $b->id }}" {{ old('branch_id') == $b->id ? 'selected' : '' }}>
                                {{ $b->name }} ({{ $b->code }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label font-weight-bold">Naran Grupu</label>
                    <select name="group_name" class="form-control">
                        <option value="">-- Hili Naran Grupu --</option>
                        @foreach($groups as $grp)
                            <option value="{{ $grp->name }}" {{ old('group_name') === $grp->name ? 'selected' : '' }}>
                                {{ $grp->name }} ({{ $grp->code }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label font-weight-bold">Naran Kompletu (tuir BI/Eleitorál) <span class="text-danger">*</span></label>
                    <input type="text" name="full_name" class="form-control" value="{{ old('full_name') }}" placeholder="Ex: Zeferino dos Reis Tilman" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-3 mb-3">
                    <label class="form-label font-weight-bold">Tipu Kartaun Identidade <span class="text-danger">*</span></label>
                    <select name="id_card_type" class="form-control" required>
                        <option value="BI" {{ old('id_card_type') == 'BI' ? 'selected' : '' }}>Bilhete de Identidade (BI)</option>
                        <option value="Kartaun Eleitorál" {{ old('id_card_type') == 'Kartaun Eleitorál' ? 'selected' : '' }}>Kartaun Eleitorál</option>
                        <option value="Pasaporte" {{ old('id_card_type') == 'Pasaporte' ? 'selected' : '' }}>Pasaporte</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label font-weight-bold">Númeru Identidade <span class="text-danger">*</span></label>
                    <input type="text" name="id_card_number" class="form-control" value="{{ old('id_card_number') }}" placeholder="Ex: TL-BI-2020-12345" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label font-weight-bold">Seksu <span class="text-danger">*</span></label>
                    <select name="gender" class="form-control" required>
                        <option value="M" {{ old('gender') == 'M' ? 'selected' : '' }}>Mane (M)</option>
                        <option value="F" {{ old('gender') == 'F' ? 'selected' : '' }}>Feto (F)</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label font-weight-bold">Data Moris <span class="text-danger">*</span></label>
                    <input type="date" name="birth_date" class="form-control" value="{{ old('birth_date') }}" required>
                </div>
            </div>

            <!-- Part 2: Kontaktu & Profisaun -->
            <h5 class="text-success font-weight-bold border-bottom pb-2 mb-3 mt-4">
                <i class="fas fa-briefcase mr-1"></i> 2. Kontaktu & Rendimentu
            </h5>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label font-weight-bold">Númeru Telefone (+670) <span class="text-danger">*</span></label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="+670 77123456" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label font-weight-bold">Profisaun / Traballu <span class="text-danger">*</span></label>
                    <input type="text" name="occupation" class="form-control" value="{{ old('occupation') }}" placeholder="Ex: Agrikultór, Negosiante, PNS" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label font-weight-bold">Rendimentu Fulan-Fulan ($ USD) <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <div class="input-group-prepend"><span class="input-group-text">$</span></div>
                        <input type="number" step="0.01" name="monthly_income" class="form-control" value="{{ old('monthly_income', '300.00') }}" required>
                    </div>
                </div>
            </div>

            <!-- Part 3: Enderesu Kaskata Timor-Leste -->
            <h5 class="text-success font-weight-bold border-bottom pb-2 mb-3 mt-4">
                <i class="fas fa-map-marked-alt mr-1"></i> 3. Enderesu & Divizaun Administrativu Timor-Leste
            </h5>
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label class="form-label font-weight-bold">Munisípiu <span class="text-danger">*</span></label>
                    <select id="sel-municipality" name="municipality" class="form-control" required>
                        <option value="">-- Hili Munisípiu --</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label font-weight-bold">Postu Administrativu <span class="text-danger">*</span></label>
                    <select id="sel-post" name="administrative_post" class="form-control" required disabled>
                        <option value="">-- Hili Postu --</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label font-weight-bold">Suku <span class="text-danger">*</span></label>
                    <select id="sel-suco" name="suco" class="form-control" required disabled>
                        <option value="">-- Hili Suku --</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label font-weight-bold">Aldeia <span class="text-danger">*</span></label>
                    <select id="sel-aldeia" name="aldeia" class="form-control" required disabled>
                        <option value="">-- Hili Aldeia --</option>
                    </select>
                </div>
                <div class="col-md-12 mb-3">
                    <label class="form-label font-weight-bold">Detallu Enderesu / Ponto Referénsia <span class="text-danger">*</span></label>
                    <textarea name="address_detail" class="form-control" rows="2" placeholder="Enderesu loloos, besik eskola, igreja, ka merkadu..." required>{{ old('address_detail') }}</textarea>
                </div>
            </div>

            <!-- Part 4: Dokumnetu & Konta Login Membru -->
            <h5 class="text-success font-weight-bold border-bottom pb-2 mb-3 mt-4">
                <i class="fas fa-file-upload mr-1"></i> 4. Upload Dokumentu & Konta Portal Membru
            </h5>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label font-weight-bold">Foto Membru (3x4 ka Pasfoto)</label>
                    <input type="file" name="photo" class="form-control-file border p-1 rounded" accept="image/*">
                    <small class="text-muted d-block">Formatu: JPG, PNG. Mázimu 2MB.</small>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label font-weight-bold">Scan Dokumentu Identidade (BI / Eleitorál)</label>
                    <input type="file" name="id_document" class="form-control-file border p-1 rounded" accept="image/*,.pdf">
                    <small class="text-muted d-block">Formatu: PDF, JPG, PNG. Mázimu 4MB.</small>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label font-weight-bold">Email (Ba Portal Self-Service Membru)</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="membru@email.com">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label font-weight-bold">Password Login</label>
                    <input type="password" name="password" class="form-control" placeholder="Mínimu karákter 6">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label font-weight-bold">Konfirma Password</label>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Repete password">
                </div>
            </div>
        </div>
        <div class="card-footer bg-light text-right">
            <a href="{{ route('admin.members.index') }}" class="btn btn-secondary mr-2">Kansela</a>
            <button type="submit" class="btn btn-emerald px-4">
                <i class="fas fa-save mr-1"></i> Rejista Membru Agora
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function() {
    const baseUrl = "{{ url('/') }}";
    const muniSelect = document.getElementById('sel-municipality');
    const postSelect = document.getElementById('sel-post');
    const sucoSelect = document.getElementById('sel-suco');
    const aldeiaSelect = document.getElementById('sel-aldeia');

    const oldMuni = "{{ old('municipality') }}";
    const oldPost = "{{ old('administrative_post') }}";
    const oldSuco = "{{ old('suco') }}";
    const oldAldeia = "{{ old('aldeia') }}";

    // 1. Fetch Municipalities
    fetch(`${baseUrl}/api/regions/municipalities`)
        .then(response => response.json())
        .then(data => {
            muniSelect.innerHTML = '<option value="">-- Hili Munisípiu --</option>';
            data.forEach(m => {
                const opt = document.createElement('option');
                opt.value = m.name;
                opt.setAttribute('data-id', m.id);
                opt.textContent = `${m.name} (${m.code})`;
                if (oldMuni && oldMuni === m.name) {
                    opt.selected = true;
                }
                muniSelect.appendChild(opt);
            });

            if (muniSelect.value) {
                muniSelect.dispatchEvent(new Event('change'));
            }
        })
        .catch(err => console.error("Error loading municipalities:", err));

    // 2. On Municipality Change -> Fetch Administrative Posts
    muniSelect.addEventListener('change', function() {
        const selectedOpt = this.options[this.selectedIndex];
        const munId = selectedOpt.getAttribute('data-id');

        postSelect.innerHTML = '<option value="">-- Hili Postu --</option>';
        sucoSelect.innerHTML = '<option value="">-- Hili Suku --</option>';
        aldeiaSelect.innerHTML = '<option value="">-- Hili Aldeia --</option>';

        postSelect.disabled = true;
        sucoSelect.disabled = true;
        aldeiaSelect.disabled = true;

        if (!munId) return;

        fetch(`${baseUrl}/api/regions/posts/${munId}`)
            .then(res => res.json())
            .then(data => {
                data.forEach(p => {
                    const opt = document.createElement('option');
                    opt.value = p.name;
                    opt.setAttribute('data-id', p.id);
                    opt.textContent = p.name;
                    if (oldPost && oldPost === p.name) {
                        opt.selected = true;
                    }
                    postSelect.appendChild(opt);
                });
                postSelect.disabled = false;

                if (postSelect.value) {
                    postSelect.dispatchEvent(new Event('change'));
                }
            });
    });

    // 3. On Post Change -> Fetch Sucos
    postSelect.addEventListener('change', function() {
        const selectedOpt = this.options[this.selectedIndex];
        const postId = selectedOpt.getAttribute('data-id');

        sucoSelect.innerHTML = '<option value="">-- Hili Suku --</option>';
        aldeiaSelect.innerHTML = '<option value="">-- Hili Aldeia --</option>';

        sucoSelect.disabled = true;
        aldeiaSelect.disabled = true;

        if (!postId) return;

        fetch(`${baseUrl}/api/regions/sucos/${postId}`)
            .then(res => res.json())
            .then(data => {
                data.forEach(s => {
                    const opt = document.createElement('option');
                    opt.value = s.name;
                    opt.setAttribute('data-id', s.id);
                    opt.textContent = s.name;
                    if (oldSuco && oldSuco === s.name) {
                        opt.selected = true;
                    }
                    sucoSelect.appendChild(opt);
                });
                sucoSelect.disabled = false;

                if (sucoSelect.value) {
                    sucoSelect.dispatchEvent(new Event('change'));
                }
            });
    });

    // 4. On Suco Change -> Fetch Aldeias
    sucoSelect.addEventListener('change', function() {
        const selectedOpt = this.options[this.selectedIndex];
        const sucoId = selectedOpt.getAttribute('data-id');

        aldeiaSelect.innerHTML = '<option value="">-- Hili Aldeia --</option>';
        aldeiaSelect.disabled = true;

        if (!sucoId) return;

        fetch(`${baseUrl}/api/regions/aldeias/${sucoId}`)
            .then(res => res.json())
            .then(data => {
                if (data.length > 0) {
                    data.forEach(a => {
                        const opt = document.createElement('option');
                        opt.value = a.name;
                        opt.setAttribute('data-id', a.id);
                        opt.textContent = a.name;
                        if (oldAldeia && oldAldeia === a.name) {
                            opt.selected = true;
                        }
                        aldeiaSelect.appendChild(opt);
                    });
                } else {
                    const opt = document.createElement('option');
                    opt.value = "Aldeia 01";
                    opt.textContent = "Aldeia 01 (Default)";
                    aldeiaSelect.appendChild(opt);
                }
                aldeiaSelect.disabled = false;
            });
    });
});
</script>
@endpush
