@extends('layouts.admin')

@section('title', 'Jestaun Konteúdu Frontpage')
@section('page-title', 'Jestaun Konteúdu Website & Sukursál')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Konteúdu Frontpage</li>
@endsection

@section('content')
<div class="card card-outline card-success shadow-sm">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <h3 class="card-title font-weight-bold">
                <i class="fas fa-newspaper mr-1 text-success"></i> Konteúdu Portal Públiku
            </h3>
            <div class="card-tools">
                <a href="{{ route('home') }}" target="_blank" class="btn btn-outline-info btn-sm mr-2">
                    <i class="fas fa-external-link-alt mr-1"></i> Haree Website
                </a>
                <a href="{{ route('admin.cms.create') }}" class="btn btn-emerald btn-sm">
                    <i class="fas fa-plus mr-1"></i> Aumenta Konteúdu Foun
                </a>
            </div>
        </div>
    </div>

    <!-- Section Filter Tabs -->
    <div class="card-body border-bottom bg-light py-2">
        <div class="d-flex flex-wrap align-items-center" style="gap: 8px;">
            <span class="font-weight-bold small text-muted mr-2"><i class="fas fa-filter"></i> Filtru Seksaun:</span>
            <a href="{{ route('admin.cms.index') }}" class="btn btn-sm {{ $activeSection === 'all' ? 'btn-emerald' : 'btn-outline-secondary' }}">
                Hotu ({{ $counts['all'] }})
            </a>
            <a href="{{ route('admin.cms.index', ['section' => 'hero']) }}" class="btn btn-sm {{ $activeSection === 'hero' ? 'btn-primary' : 'btn-outline-primary' }}">
                Hero / Banner ({{ $counts['hero'] }})
            </a>
            <a href="{{ route('admin.cms.index', ['section' => 'about']) }}" class="btn btn-sm {{ $activeSection === 'about' ? 'btn-info' : 'btn-outline-info' }}">
                Kona-ba Ami ({{ $counts['about'] }})
            </a>
            <a href="{{ route('admin.cms.index', ['section' => 'vision_mission']) }}" class="btn btn-sm {{ $activeSection === 'vision_mission' ? 'btn-warning' : 'btn-outline-warning' }}">
                Vizaun & Misaun ({{ $counts['vision_mission'] }})
            </a>
            <a href="{{ route('admin.cms.index', ['section' => 'simulator']) }}" class="btn btn-sm {{ $activeSection === 'simulator' ? 'btn-dark' : 'btn-outline-dark' }}">
                Kalkuladór Interativu ({{ $counts['simulator'] }})
            </a>
            <a href="{{ route('admin.cms.index', ['section' => 'branches']) }}" class="btn btn-sm {{ $activeSection === 'branches' ? 'btn-success' : 'btn-outline-success' }}">
                Sukursál Intro ({{ $counts['branches'] }})
            </a>
            <a href="{{ route('admin.cms.index', ['section' => 'news']) }}" class="btn btn-sm {{ $activeSection === 'news' ? 'btn-secondary' : 'btn-outline-secondary' }}">
                Notísia & Edukasaun ({{ $counts['news'] }})
            </a>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover m-0 align-middle">
                <thead class="bg-light">
                    <tr>
                        <th style="width: 70px;" class="text-center">Imájen</th>
                        <th style="width: 140px;">Seksaun</th>
                        <th>Títulu & Resumu</th>
                        <th style="width: 110px;" class="text-center">Status</th>
                        <th style="width: 130px;" class="text-center">Data Kria</th>
                        <th style="width: 130px;" class="text-center">Asaun</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($contents as $item)
                        <tr>
                            <td class="text-center align-middle">
                                @if($item->image_path)
                                    <img src="{{ asset('storage/' . $item->image_path) }}" alt="{{ $item->title }}" class="rounded border" style="width: 55px; height: 42px; object-fit: cover;">
                                @else
                                    <span class="badge badge-light border text-muted py-2 px-1 d-block"><i class="fas fa-image"></i> La iha</span>
                                @endif
                            </td>
                            <td class="align-middle">
                                @php
                                    $badgeClass = match($item->section) {
                                        'hero' => 'badge-primary',
                                        'about' => 'badge-info',
                                        'vision_mission' => 'badge-warning',
                                        'simulator' => 'badge-dark',
                                        'branches' => 'badge-success',
                                        'news' => 'badge-secondary',
                                        default => 'badge-dark',
                                    };
                                    $sectionLabel = match($item->section) {
                                        'hero' => 'Hero / Banner',
                                        'about' => 'Kona-ba Ami',
                                        'vision_mission' => 'Vizaun & Misaun',
                                        'simulator' => 'Kalkuladór Interativu',
                                        'branches' => 'Seksaun Sukursál',
                                        'news' => 'Notísia',
                                        default => ucfirst($item->section),
                                    };
                                @endphp
                                <span class="badge {{ $badgeClass }} px-2 py-1 font-weight-bold">
                                    {{ $sectionLabel }}
                                </span>
                            </td>
                            <td class="align-middle">
                                <strong class="text-dark">{{ $item->title }}</strong>
                                @if($item->excerpt)
                                    <br><small class="text-muted text-truncate d-inline-block" style="max-width: 450px;">{{ $item->excerpt }}</small>
                                @endif
                                <br><small class="text-secondary"><i class="fas fa-link mr-1"></i> slug: <code>{{ $item->slug }}</code></small>
                            </td>
                            <td class="text-center align-middle">
                                <form action="{{ route('admin.cms.toggle', $item->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-xs {{ $item->is_published ? 'btn-success' : 'btn-secondary' }}" title="Klike atu muda status">
                                        <i class="fas {{ $item->is_published ? 'fa-check-circle' : 'fa-times-circle' }} mr-1"></i>
                                        {{ $item->is_published ? 'Publika' : 'Inativu' }}
                                    </button>
                                </form>
                            </td>
                            <td class="text-center align-middle small text-muted">
                                {{ $item->created_at->format('d/m/Y') }}
                            </td>
                            <td class="text-center align-middle">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.cms.edit', $item->id) }}" class="btn btn-warning" title="Hadia">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.cms.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Tebes hakarak hamoos konteúdu ne\'e?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" title="Hamoos">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                <i class="fas fa-folder-open fa-2x mb-2 d-block"></i>
                                La iha dadus konteúdu ba seksaun ne'e.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($contents->hasPages())
        <div class="card-footer bg-light">
            {{ $contents->appends(['section' => $activeSection])->links() }}
        </div>
    @endif
</div>
@endsection
