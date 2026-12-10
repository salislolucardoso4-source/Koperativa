@extends('layouts.admin')

@section('title', 'Aumenta Konteúdu Foun')
@section('page-title', 'Aumenta Konteúdu Website')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.cms.index') }}">Konteúdu Frontpage</a></li>
    <li class="breadcrumb-item active">Aumenta</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-9">
        <div class="card card-outline card-success shadow-sm">
            <div class="card-header">
                <h3 class="card-title font-weight-bold">
                    <i class="fas fa-plus-circle mr-1 text-success"></i> Formuláriu Konteúdu Foun
                </h3>
            </div>
            <form action="{{ route('admin.cms.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="card-body">
                    <div class="row">
                        <!-- Seksaun -->
                        <div class="col-md-6 mb-3">
                            <label class="font-weight-bold">Pozisaun Seksaun Website <span class="text-danger">*</span></label>
                            <select name="section" class="form-control" required>
                                <option value="">-- Hili Seksaun --</option>
                                <option value="hero" {{ old('section') === 'hero' ? 'selected' : '' }}>Hero / Banner Prinsipál</option>
                                <option value="about" {{ old('section') === 'about' ? 'selected' : '' }}>Kona-ba Ami (About Us)</option>
                                <option value="vision_mission" {{ old('section') === 'vision_mission' ? 'selected' : '' }}>Vizaun & Misaun</option>
                                <option value="simulator" {{ old('section') === 'simulator' ? 'selected' : '' }}>Kalkuladór Interativu (Simulador Kréditu)</option>
                                <option value="branches" {{ old('section') === 'branches' ? 'selected' : '' }}>Seksaun Sukursál & Mapa</option>
                                <option value="news" {{ old('section') === 'news' ? 'selected' : '' }}>Notísia & Edukasaun</option>
                            </select>
                            <small class="text-muted">Pozisaun iha ne'ebé konteúdu ne'e sei mosu iha pájina prinsipál.</small>
                        </div>

                        <!-- Status Publika -->
                        <div class="col-md-6 mb-3 d-flex align-items-center">
                            <div class="custom-control custom-switch mt-3">
                                <input type="checkbox" name="is_published" class="custom-control-input" id="isPublishedSwitch" value="1" {{ old('is_published', '1') ? 'checked' : '' }}>
                                <label class="custom-control-label font-weight-bold" for="isPublishedSwitch">Publika Imediatamente iha Website</label>
                            </div>
                        </div>

                        <!-- Títulu -->
                        <div class="col-md-12 mb-3">
                            <label class="font-weight-bold">Títulu Konteúdu <span class="text-danger">*</span></label>
                            <input type="text" name="title" id="txt-title" class="form-control" value="{{ old('title') }}" placeholder="Ex: Sukursál Sira & Mapa Interativu" required>
                        </div>

                        <!-- Slug URL -->
                        <div class="col-md-12 mb-3">
                            <label class="font-weight-bold">Slug URL (Opsiunál)</label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text">/</span></div>
                                <input type="text" name="slug" id="txt-slug" class="form-control" value="{{ old('slug') }}" placeholder="sukursal-mapa-interativu">
                            </div>
                            <small class="text-muted">Se husik mamuk, sistema sei halo automátiku husi títulu.</small>
                        </div>

                        <!-- Resumu / Excerpt -->
                        <div class="col-md-12 mb-3">
                            <label class="font-weight-bold">Resumu / Subtítulu (Excerpt)</label>
                            <textarea name="excerpt" class="form-control" rows="2" placeholder="Testu badak ne'ebé mosu okos títulu...">{{ old('excerpt') }}</textarea>
                        </div>

                        <!-- Kontéudu Kompletu (Body) -->
                        <div class="col-md-12 mb-3">
                            <label class="font-weight-bold">Konteúdu Kompletu (Deskrisaun / Body) <span class="text-danger">*</span></label>
                            <textarea name="body" id="cms-body-editor" class="form-control" rows="6" placeholder="Hakerek konteúdu loloos iha ne'e...">{{ old('body') }}</textarea>
                        </div>

                        <!-- Imájen Upload -->
                        <div class="col-md-12 mb-3">
                            <label class="font-weight-bold">Imájen Ilustrasaun / Foto Seksaun</label>
                            <input type="file" name="image" id="file-image" class="form-control-file border p-1 rounded" accept="image/*">
                            <small class="text-muted d-block">Formatu: JPG, PNG, WEBP, SVG. Mázimu 2MB.</small>

                            <!-- Live Image Preview -->
                            <div id="preview-container" class="mt-2 d-none">
                                <p class="small font-weight-bold text-muted mb-1">Preview Imájen:</p>
                                <img id="img-preview" src="#" alt="Preview" class="rounded border shadow-sm" style="max-height: 180px; max-width: 300px; object-fit: cover;">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-light text-right">
                    <a href="{{ route('admin.cms.index') }}" class="btn btn-secondary mr-2">Kansela</a>
                    <button type="submit" class="btn btn-emerald px-4 font-weight-bold">
                        <i class="fas fa-save mr-1"></i> Grava Konteúdu
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .ck-editor__editable_inline {
        min-height: 260px;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    if (typeof ClassicEditor !== 'undefined' && document.getElementById('cms-body-editor')) {
        ClassicEditor.create(document.getElementById('cms-body-editor'), {
            toolbar: [
                'heading', '|',
                'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote', '|',
                'insertTable', 'undo', 'redo'
            ]
        }).catch(error => console.error('CKEditor init error:', error));
    }
    const titleInput = document.getElementById('txt-title');
    const slugInput = document.getElementById('txt-slug');
    const fileInput = document.getElementById('file-image');
    const previewContainer = document.getElementById('preview-container');
    const imgPreview = document.getElementById('img-preview');

    titleInput.addEventListener('input', function() {
        if (!slugInput.value || slugInput.dataset.manual !== 'true') {
            slugInput.value = this.value
                .toLowerCase()
                .trim()
                .replace(/[^\w\s-]/g, '')
                .replace(/[\s_-]+/g, '-')
                .replace(/^-+|-+$/g, '');
        }
    });

    slugInput.addEventListener('input', function() {
        this.dataset.manual = 'true';
    });

    fileInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                imgPreview.src = e.target.result;
                previewContainer.classList.remove('d-none');
            };
            reader.readAsDataURL(file);
        } else {
            imgPreview.src = '#';
            previewContainer.classList.add('d-none');
        }
    });
});
</script>
@endpush
