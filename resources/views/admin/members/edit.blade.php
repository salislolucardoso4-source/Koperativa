@extends('layouts.admin')

@section('title', 'Hadia Dadus Membru - ' . $member->full_name)
@section('page-title', 'Hadia Dadus Membru')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.members.index') }}">Membru Sira</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.members.show', $member->id) }}">{{ $member->cif_number }}</a></li>
    <li class="breadcrumb-item active">Hadia</li>
@endsection

@section('content')
<div class="card card-outline card-warning shadow-sm">
    <div class="card-header">
        <h3 class="card-title font-weight-bold">
            <i class="fas fa-edit mr-1 text-warning"></i> Hadia Dadus Membru: {{ $member->full_name }} ({{ $member->cif_number }})
        </h3>
    </div>
    <form action="{{ route('admin.members.update', $member->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label font-weight-bold">Naran Kompletu <span class="text-danger">*</span></label>
                    <input type="text" name="full_name" class="form-control" value="{{ old('full_name', $member->full_name) }}" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label font-weight-bold">Naran Grupu</label>
                    <select name="group_name" class="form-control">
                        <option value="">-- Hili Naran Grupu --</option>
                        @php $selectedMemberGroup = old('group_name', $member->group_name); @endphp
                        @foreach($groups as $grp)
                            <option value="{{ $grp->name }}" {{ $selectedMemberGroup === $grp->name ? 'selected' : '' }}>
                                {{ $grp->name }} ({{ $grp->code }})
                            </option>
                        @endforeach
                        @if($selectedMemberGroup && !$groups->contains('name', $selectedMemberGroup))
                            <option value="{{ $selectedMemberGroup }}" selected>{{ $selectedMemberGroup }}</option>
                        @endif
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label font-weight-bold">Status Membru <span class="text-danger">*</span></label>
                    <select name="status" class="form-control" required>
                        @foreach(\App\Enums\MemberStatus::cases() as $st)
                            <option value="{{ $st->value }}" {{ old('status', $member->status->value) === $st->value ? 'selected' : '' }}>
                                {{ $st->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label font-weight-bold">Telefone (+670) <span class="text-danger">*</span></label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $member->phone) }}" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label font-weight-bold">Profisaun <span class="text-danger">*</span></label>
                    <input type="text" name="occupation" class="form-control" value="{{ old('occupation', $member->occupation) }}" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label font-weight-bold">Rendimentu Fulan-Fulan ($ USD) <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" name="monthly_income" class="form-control" value="{{ old('monthly_income', $member->monthly_income) }}" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label font-weight-bold">Munisípiu <span class="text-danger">*</span></label>
                    <select id="sel-municipality" name="municipality" class="form-control" required>
                        <option value="">-- Hili Munisípiu --</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label font-weight-bold">Postu Administrativu <span class="text-danger">*</span></label>
                    <select id="sel-post" name="administrative_post" class="form-control" required>
                        <option value="">-- Hili Postu --</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label font-weight-bold">Suku <span class="text-danger">*</span></label>
                    <select id="sel-suco" name="suco" class="form-control" required>
                        <option value="">-- Hili Suku --</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label font-weight-bold">Aldeia <span class="text-danger">*</span></label>
                    <select id="sel-aldeia" name="aldeia" class="form-control" required>
                        <option value="">-- Hili Aldeia --</option>
                    </select>
                </div>
                <div class="col-md-12 mb-3">
                    <label class="form-label font-weight-bold">Detallu Enderesu <span class="text-danger">*</span></label>
                    <textarea name="address_detail" class="form-control" rows="2" required>{{ old('address_detail', $member->address_detail) }}</textarea>
                </div>
                <div class="col-md-12 mb-2">
                    <label class="form-label font-weight-bold">Foto Membru (ba Perfil & Kartaun Membru)</label>
                    <div class="d-flex align-items-center flex-wrap" style="gap: 12px;">
                        @if($member->photo_path)
                            <img src="{{ asset('storage/' . $member->photo_path) }}" alt="{{ $member->full_name }}" class="rounded border" style="width: 64px; height: 76px; object-fit: cover;">
                        @endif
                        <div>
                            <input type="file" name="photo" class="form-control-file border p-1 rounded" accept="image/*">
                            <small class="text-muted d-block">Formatu: JPG, PNG. Mázimu 2MB. Husik mamuk se la hakarak troka foto.</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer bg-light text-right">
            <a href="{{ route('admin.members.show', $member->id) }}" class="btn btn-secondary mr-2">Kansela</a>
            <button type="submit" class="btn btn-warning px-4">
                <i class="fas fa-save mr-1"></i> Salva Modifikasaun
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

    const curMuni = "{{ old('municipality', $member->municipality) }}";
    const curPost = "{{ old('administrative_post', $member->administrative_post) }}";
    const curSuco = "{{ old('suco', $member->suco) }}";
    const curAldeia = "{{ old('aldeia', $member->aldeia) }}";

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
                if (curMuni && curMuni.toLowerCase() === m.name.toLowerCase()) {
                    opt.selected = true;
                }
                muniSelect.appendChild(opt);
            });

            if (muniSelect.value) {
                muniSelect.dispatchEvent(new Event('change'));
            }
        });

    // 2. On Municipality Change
    muniSelect.addEventListener('change', function() {
        const selectedOpt = this.options[this.selectedIndex];
        const munId = selectedOpt ? selectedOpt.getAttribute('data-id') : null;

        postSelect.innerHTML = '<option value="">-- Hili Postu --</option>';
        sucoSelect.innerHTML = '<option value="">-- Hili Suku --</option>';
        aldeiaSelect.innerHTML = '<option value="">-- Hili Aldeia --</option>';

        if (!munId) return;

        fetch(`${baseUrl}/api/regions/posts/${munId}`)
            .then(res => res.json())
            .then(data => {
                data.forEach(p => {
                    const opt = document.createElement('option');
                    opt.value = p.name;
                    opt.setAttribute('data-id', p.id);
                    opt.textContent = p.name;
                    if (curPost && curPost.toLowerCase() === p.name.toLowerCase()) {
                        opt.selected = true;
                    }
                    postSelect.appendChild(opt);
                });

                if (postSelect.value) {
                    postSelect.dispatchEvent(new Event('change'));
                }
            });
    });

    // 3. On Post Change
    postSelect.addEventListener('change', function() {
        const selectedOpt = this.options[this.selectedIndex];
        const postId = selectedOpt ? selectedOpt.getAttribute('data-id') : null;

        sucoSelect.innerHTML = '<option value="">-- Hili Suku --</option>';
        aldeiaSelect.innerHTML = '<option value="">-- Hili Aldeia --</option>';

        if (!postId) return;

        fetch(`${baseUrl}/api/regions/sucos/${postId}`)
            .then(res => res.json())
            .then(data => {
                data.forEach(s => {
                    const opt = document.createElement('option');
                    opt.value = s.name;
                    opt.setAttribute('data-id', s.id);
                    opt.textContent = s.name;
                    if (curSuco && curSuco.toLowerCase() === s.name.toLowerCase()) {
                        opt.selected = true;
                    }
                    sucoSelect.appendChild(opt);
                });

                if (sucoSelect.value) {
                    sucoSelect.dispatchEvent(new Event('change'));
                }
            });
    });

    // 4. On Suco Change
    sucoSelect.addEventListener('change', function() {
        const selectedOpt = this.options[this.selectedIndex];
        const sucoId = selectedOpt ? selectedOpt.getAttribute('data-id') : null;

        aldeiaSelect.innerHTML = '<option value="">-- Hili Aldeia --</option>';

        if (!sucoId) return;

        fetch(`${baseUrl}/api/regions/aldeias/${sucoId}`)
            .then(res => res.json())
            .then(data => {
                let matched = false;
                if (data.length > 0) {
                    data.forEach(a => {
                        const opt = document.createElement('option');
                        opt.value = a.name;
                        opt.setAttribute('data-id', a.id);
                        opt.textContent = a.name;
                        if (curAldeia && curAldeia.toLowerCase() === a.name.toLowerCase()) {
                            opt.selected = true;
                            matched = true;
                        }
                        aldeiaSelect.appendChild(opt);
                    });
                }
                // If existing member aldeia was a custom text not in DB, keep it as option
                if (!matched && curAldeia) {
                    const opt = document.createElement('option');
                    opt.value = curAldeia;
                    opt.textContent = curAldeia;
                    opt.selected = true;
                    aldeiaSelect.appendChild(opt);
                }
            });
    });
});
</script>
@endpush
