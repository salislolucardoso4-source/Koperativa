@extends('layouts.admin')

@section('title', 'Hadia Konteúdu - ' . $content->title)
@section('page-title', 'Hadia Konteúdu Website')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.cms.index') }}">Konteúdu Frontpage</a></li>
    <li class="breadcrumb-item active">Hadia</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-9">
        <div class="card card-outline card-warning shadow-sm">
            <div class="card-header">
                <h3 class="card-title font-weight-bold">
                    <i class="fas fa-edit mr-1 text-warning"></i> Hadia Konteúdu: {{ $content->title }}
                </h3>
            </div>
            <form action="{{ route('admin.cms.update', $content->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="row">
                        <!-- Seksaun -->
                        <div class="col-md-6 mb-3">
                            <label class="font-weight-bold">Pozisaun Seksaun Website <span class="text-danger">*</span></label>
                            <select name="section" class="form-control" required>
                                <option value="hero" {{ old('section', $content->section) === 'hero' ? 'selected' : '' }}>Hero / Banner Prinsipál</option>
                                <option value="about" {{ old('section', $content->section) === 'about' ? 'selected' : '' }}>Kona-ba Ami (About Us)</option>
                                <option value="vision_mission" {{ old('section', $content->section) === 'vision_mission' ? 'selected' : '' }}>Vizaun & Misaun</option>
                                <option value="simulator" {{ old('section', $content->section) === 'simulator' ? 'selected' : '' }}>Kalkuladór Interativu (Simulador Kréditu)</option>
                                <option value="branches" {{ old('section', $content->section) === 'branches' ? 'selected' : '' }}>Seksaun Sukursál & Mapa</option>
                                <option value="news" {{ old('section', $content->section) === 'news' ? 'selected' : '' }}>Notísia & Edukasaun</option>
                            </select>
                            <small class="text-muted">Pozisaun iha ne'ebé konteúdu ne'e sei mosu iha pájina prinsipál.</small>
                        </div>

                        <!-- Status Publika -->
                        <div class="col-md-6 mb-3 d-flex align-items-center">
                            <div class="custom-control custom-switch mt-3">
                                <input type="checkbox" name="is_published" class="custom-control-input" id="isPublishedSwitch" value="1" {{ old('is_published', $content->is_published) ? 'checked' : '' }}>
                                <label class="custom-control-label font-weight-bold" for="isPublishedSwitch">Publika Imediatamente iha Website</label>
                            </div>
                        </div>

                        <!-- Títulu -->
                        <div class="col-md-12 mb-3">
                            <label class="font-weight-bold">Títulu Konteúdu <span class="text-danger">*</span></label>
                            <input type="text" name="title" id="txt-title" class="form-control" value="{{ old('title', $content->title) }}" required>
                        </div>

                        <!-- Slug URL -->
                        <div class="col-md-12 mb-3">
                            <label class="font-weight-bold">Slug URL <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text">/</span></div>
                                <input type="text" name="slug" id="txt-slug" class="form-control" value="{{ old('slug', $content->slug) }}" required>
                            </div>
                        </div>

                        <!-- Resumu / Excerpt -->
                        <div class="col-md-12 mb-3">
                            <label class="font-weight-bold">Resumu / Subtítulu (Excerpt)</label>
                            <textarea name="excerpt" class="form-control" rows="2">{{ old('excerpt', $content->excerpt) }}</textarea>
                        </div>

                        <!-- Kontéudu Kompletu (Body) -->
                        <div class="col-md-12 mb-3">
                            <label class="font-weight-bold">Konteúdu Kompletu (Deskrisaun / Body) <span class="text-danger">*</span></label>
                            <textarea name="body" id="cms-body-editor" class="form-control" rows="6">{{ old('body', $content->body) }}</textarea>
                        </div>

                        <!-- Imájen Upload & Current Preview -->
                        <div class="col-md-12 mb-3">
                            <label class="font-weight-bold">Imájen Ilustrasaun / Foto Seksaun</label>
                            
                            @if($content->image_path)
                                <div class="mb-2 p-2 bg-light border rounded d-inline-block">
                                    <p class="small font-weight-bold text-muted mb-1"><i class="fas fa-image text-info mr-1"></i> Imájen Atual:</p>
                                    <img src="{{ asset('storage/' . $content->image_path) }}" alt="{{ $content->title }}" class="rounded border shadow-sm d-block" style="max-height: 140px; max-width: 250px; object-fit: cover;">
                                </div>
                            @endif

                            <input type="file" name="image" id="file-image" class="form-control-file border p-1 rounded" accept="image/*">
                            <small class="text-muted d-block">Husik mamuk se la hakarak troka imájen. Formatu: JPG, PNG, WEBP, SVG. Mázimu 2MB.</small>

                            <!-- Live Image Preview for new upload -->
                            <div id="preview-container" class="mt-2 d-none">
                                <p class="small font-weight-bold text-success mb-1">Preview Imájen Foun:</p>
                                <img id="img-preview" src="#" alt="Preview" class="rounded border shadow-sm" style="max-height: 180px; max-width: 300px; object-fit: cover;">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-light text-right">
                    <a href="{{ route('admin.cms.index') }}" class="btn btn-secondary mr-2">Kansela</a>
                    <button type="submit" class="btn btn-warning px-4 font-weight-bold">
                        <i class="fas fa-save mr-1"></i> Salva Modifikasaun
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
    const fileInput = document.getElementById('file-image');
    const previewContainer = document.getElementById('preview-container');
    const imgPreview = document.getElementById('img-preview');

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
