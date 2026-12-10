@extends('layouts.admin')

@section('title', 'Hadia Sukursál - ' . $branch->name)
@section('page-title', 'Hadia Dadus Sukursál')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.branches.index') }}">Sukursál</a></li>
    <li class="breadcrumb-item active">{{ $branch->code }}</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-9">
        <div class="card card-outline card-warning shadow-sm">
            <div class="card-header">
                <h3 class="card-title font-weight-bold">
                    <i class="fas fa-edit mr-1 text-warning"></i> Hadia Sukursál: {{ $branch->name }} ({{ $branch->code }})
                </h3>
            </div>
            <form action="{{ route('admin.branches.update', $branch->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <!-- Part 1: Identidade Sukursál -->
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="font-weight-bold">Kódigu Sukursál</label>
                            <input type="text" class="form-control" value="{{ $branch->code }}" disabled>
                            <small class="text-muted">Kódigu la bele muda.</small>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="font-weight-bold">Naran Sukursál <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $branch->name) }}" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="font-weight-bold">Naran Grupu</label>
                            <select name="group_name" class="form-control">
                                <option value="">-- Hili Naran Grupu --</option>
                                @php $selectedGroup = old('group_name', $branch->group_name); @endphp
                                @foreach($groups as $grp)
                                    <option value="{{ $grp->name }}" {{ $selectedGroup === $grp->name ? 'selected' : '' }}>
                                        {{ $grp->name }} ({{ $grp->code }})
                                    </option>
                                @endforeach
                                @if($selectedGroup && !$groups->contains('name', $selectedGroup))
                                    <option value="{{ $selectedGroup }}" selected>{{ $selectedGroup }}</option>
                                @endif
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="font-weight-bold">Telefone (+670) <span class="text-danger">*</span></label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone', $branch->phone) }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="font-weight-bold">Naran Gerente Sukursál</label>
                            <input type="text" name="manager_name" class="form-control" value="{{ old('manager_name', $branch->manager_name) }}">
                        </div>
                    </div>

                    <!-- Part 2: Localizasaun & Divizaun Administrativa Timor-Leste -->
                    <div class="card card-outline card-info bg-light mb-3">
                        <div class="card-header py-2">
                            <h6 class="card-title font-weight-bold text-dark mb-0">
                                <i class="fas fa-map-marked-alt mr-1 text-info"></i> Localizasaun & Divizaun Administrativa Timor-Leste
                            </h6>
                            <span class="badge badge-info float-right">Kaskata Automátiku</span>
                        </div>
                        <div class="card-body p-3">
                            <div class="row">
                                <div class="col-md-3 mb-3">
                                    <label class="font-weight-bold small">Munisípiu <span class="text-danger">*</span></label>
                                    <select id="sel-municipality" name="municipality" class="form-control" required>
                                        <option value="">-- Hili Munisípiu --</option>
                                    </select>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="font-weight-bold small">Postu Administrativu</label>
                                    <select id="sel-post" name="administrative_post" class="form-control" disabled>
                                        <option value="">-- Hili Postu --</option>
                                    </select>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="font-weight-bold small">Suku</label>
                                    <select id="sel-suco" name="suco" class="form-control" disabled>
                                        <option value="">-- Hili Suku --</option>
                                    </select>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="font-weight-bold small">Aldeia</label>
                                    <select id="sel-aldeia" name="aldeia" class="form-control" disabled>
                                        <option value="">-- Hili Aldeia --</option>
                                    </select>
                                </div>
                                <div class="col-md-12 mb-2">
                                    <label class="font-weight-bold small">Enderesu Kompletu / Ponto Referénsia <span class="text-danger">*</span></label>
                                    <textarea name="address" class="form-control" rows="2" required>{{ old('address', $branch->address) }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Part 3: Kordenada GPS & Status -->
                    <div class="row">
                        <div class="col-md-5 mb-3">
                            <label class="font-weight-bold">Latitude (GPS)</label>
                            <input type="number" step="any" name="latitude" class="form-control" value="{{ old('latitude', $branch->latitude) }}">
                        </div>
                        <div class="col-md-5 mb-3">
                            <label class="font-weight-bold">Longitude (GPS)</label>
                            <input type="number" step="any" name="longitude" class="form-control" value="{{ old('longitude', $branch->longitude) }}">
                        </div>
                        <div class="col-md-2 mb-3 d-flex align-items-center">
                            <div class="custom-control custom-switch mt-3">
                                <input type="checkbox" name="is_active" class="custom-control-input" id="isActiveSwitch" value="1" {{ $branch->is_active ? 'checked' : '' }}>
                                <label class="custom-control-label font-weight-bold" for="isActiveSwitch">Ativu</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-light text-right">
                    <a href="{{ route('admin.branches.index') }}" class="btn btn-secondary mr-2">Kansela</a>
                    <button type="submit" class="btn btn-warning px-4 font-weight-bold">
                        <i class="fas fa-save mr-1"></i> Salva Modifikasaun
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const baseUrl = "{{ url('/') }}";
    const muniSelect = document.getElementById('sel-municipality');
    const postSelect = document.getElementById('sel-post');
    const sucoSelect = document.getElementById('sel-suco');
    const aldeiaSelect = document.getElementById('sel-aldeia');

    const oldMuni = "{{ old('municipality', $branch->municipality) }}";
    const oldPost = "{{ old('administrative_post', $branch->administrative_post) }}";
    const oldSuco = "{{ old('suco', $branch->suco) }}";
    const oldAldeia = "{{ old('aldeia', $branch->aldeia) }}";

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
        const munId = selectedOpt ? selectedOpt.getAttribute('data-id') : null;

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
            })
            .catch(err => console.error("Error loading posts:", err));
    });

    // 3. On Post Change -> Fetch Sucos
    postSelect.addEventListener('change', function() {
        const selectedOpt = this.options[this.selectedIndex];
        const postId = selectedOpt ? selectedOpt.getAttribute('data-id') : null;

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
            })
            .catch(err => console.error("Error loading sucos:", err));
    });

    // 4. On Suco Change -> Fetch Aldeias
    sucoSelect.addEventListener('change', function() {
        const selectedOpt = this.options[this.selectedIndex];
        const sucoId = selectedOpt ? selectedOpt.getAttribute('data-id') : null;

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
                    opt.value = "Aldeia Sentrál";
                    opt.textContent = "Aldeia Sentrál";
                    aldeiaSelect.appendChild(opt);
                }
                aldeiaSelect.disabled = false;
            })
            .catch(err => console.error("Error loading aldeias:", err));
    });
});
</script>
@endpush
