@extends('layouts.admin')

@section('title', 'Jestaun Munisípiu, Postu, Suku & Aldeia')
@section('page-title', 'Divizaun Administrativu Timor-Leste')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
    <li class="breadcrumb-item active">Divizaun Administrativu</li>
@endsection

@section('content')
<div class="container-fluid">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    <!-- Main Card with Tabs -->
    <div class="card card-success card-outline card-tabs">
        <div class="card-header p-0 pt-1 border-bottom-0">
            <ul class="nav nav-tabs" id="regionTabs" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active font-weight-bold" id="tab-mun-link" data-toggle="pill" href="#tab-mun" role="tab">
                        <i class="fas fa-map mr-1"></i> 1. Munisípiu ({{ $municipalities->count() }})
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link font-weight-bold" id="tab-post-link" data-toggle="pill" href="#tab-post" role="tab">
                        <i class="fas fa-landmark mr-1"></i> 2. Postu Administrativu
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link font-weight-bold" id="tab-suco-link" data-toggle="pill" href="#tab-suco" role="tab">
                        <i class="fas fa-city mr-1"></i> 3. Suku (Suco)
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link font-weight-bold" id="tab-aldeia-link" data-toggle="pill" href="#tab-aldeia" role="tab">
                        <i class="fas fa-home mr-1"></i> 4. Aldeia
                    </a>
                </li>
            </ul>
        </div>

        <div class="card-body">
            <div class="tab-content" id="regionTabsContent">
                
                <!-- ========================================== -->
                <!-- TAB 1: MUNISÍPIU                           -->
                <!-- ========================================== -->
                <div class="tab-pane fade show active" id="tab-mun" role="tabpanel">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="font-weight-bold text-dark mb-0">Lista Munisípiu Hotu iha Timor-Leste</h5>
                        <button type="button" class="btn btn-emerald btn-sm" data-toggle="modal" data-target="#modalAddMun">
                            <i class="fas fa-plus-circle mr-1"></i> Aumenta Munisípiu
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover table-bordered table-striped">
                            <thead class="bg-light">
                                <tr>
                                    <th style="width: 80px;">Kódigu</th>
                                    <th>Naran Munisípiu</th>
                                    <th class="text-center" style="width: 180px;">Totál Postu</th>
                                    <th class="text-center" style="width: 150px;">Asaun</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($municipalities as $mun)
                                    <tr>
                                        <td><span class="badge badge-secondary font-mono">{{ $mun->code }}</span></td>
                                        <td class="font-weight-bold">{{ $mun->name }}</td>
                                        <td class="text-center">
                                            <a href="{{ route('admin.regions.index', ['municipality_id' => $mun->id]) }}#tab-post" class="badge badge-info p-2">
                                                {{ $mun->administrative_posts_count }} Postu
                                            </a>
                                        </td>
                                        <td class="text-center">
                                            <button class="btn btn-xs btn-info" data-toggle="modal" data-target="#modalEditMun{{ $mun->id }}">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <form action="{{ route('admin.regions.municipalities.destroy', $mun->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Tebes atu hamate munisípiu ne\'e?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-xs btn-danger">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>

                                    <!-- Edit Modal -->
                                    <div class="modal fade" id="modalEditMun{{ $mun->id }}" tabindex="-1" role="dialog">
                                        <div class="modal-dialog" role="document">
                                            <form action="{{ route('admin.regions.municipalities.update', $mun->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-content">
                                                    <div class="modal-header bg-info text-white">
                                                        <h5 class="modal-title font-weight-bold">Edita Munisípiu</h5>
                                                        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="form-group">
                                                            <label>Kódigu (Ex: DIL, BAU)</label>
                                                            <input type="text" name="code" class="form-control" value="{{ $mun->code }}" required>
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Naran Munisípiu</label>
                                                            <input type="text" name="name" class="form-control" value="{{ $mun->name }}" required>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Kansela</button>
                                                        <button type="submit" class="btn btn-info">Atualiza</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- ========================================== -->
                <!-- TAB 2: POSTO ADMINISTRATIVU                -->
                <!-- ========================================== -->
                <div class="tab-pane fade" id="tab-post" role="tabpanel">
                    <!-- Filter bar -->
                    <div class="card bg-light mb-3">
                        <div class="card-body p-3">
                            <form action="{{ route('admin.regions.index') }}" method="GET" class="form-row align-items-center">
                                <input type="hidden" name="tab" value="tab-post">
                                <div class="col-md-6 form-group mb-0">
                                    <label class="font-weight-bold mr-2">Filtra tuir Munisípiu:</label>
                                    <select name="municipality_id" class="form-control" onchange="this.form.submit()">
                                        @foreach($municipalities as $m)
                                            <option value="{{ $m->id }}" {{ $selectedMunId == $m->id ? 'selected' : '' }}>
                                                {{ $m->name }} ({{ $m->code }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6 text-right mb-0">
                                    <button type="button" class="btn btn-emerald btn-sm" data-toggle="modal" data-target="#modalAddPost">
                                        <i class="fas fa-plus-circle mr-1"></i> Aumenta Postu Foun
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover table-bordered table-striped">
                            <thead class="bg-light">
                                <tr>
                                    <th style="width: 120px;">Kódigu</th>
                                    <th>Naran Postu Administrativu</th>
                                    <th>Munisípiu</th>
                                    <th class="text-center" style="width: 160px;">Totál Suku</th>
                                    <th class="text-center" style="width: 140px;">Asaun</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($posts as $post)
                                    <tr>
                                        <td><span class="badge badge-secondary">{{ $post->code ?? '-' }}</span></td>
                                        <td class="font-weight-bold">{{ $post->name }}</td>
                                        <td>{{ $post->municipality->name ?? '-' }}</td>
                                        <td class="text-center">
                                            <span class="badge badge-info p-2">{{ $post->sucos_count }} Suku</span>
                                        </td>
                                        <td class="text-center">
                                            <button class="btn btn-xs btn-info" data-toggle="modal" data-target="#modalEditPost{{ $post->id }}">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <form action="{{ route('admin.regions.posts.destroy', $post->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Tebes atu hamate postu ne\'e?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-xs btn-danger">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>

                                    <!-- Edit Modal Post -->
                                    <div class="modal fade" id="modalEditPost{{ $post->id }}" tabindex="-1" role="dialog">
                                        <div class="modal-dialog" role="document">
                                            <form action="{{ route('admin.regions.posts.update', $post->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-content">
                                                    <div class="modal-header bg-info text-white">
                                                        <h5 class="modal-title font-weight-bold">Edita Postu Administrativu</h5>
                                                        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="form-group">
                                                            <label>Munisípiu</label>
                                                            <select name="municipality_id" class="form-control" required>
                                                                @foreach($municipalities as $m)
                                                                    <option value="{{ $m->id }}" {{ $post->municipality_id == $m->id ? 'selected' : '' }}>
                                                                        {{ $m->name }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Kódigu Postu</label>
                                                            <input type="text" name="code" class="form-control" value="{{ $post->code }}">
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Naran Postu</label>
                                                            <input type="text" name="name" class="form-control" value="{{ $post->name }}" required>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Kansela</button>
                                                        <button type="submit" class="btn btn-info">Atualiza</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                @empty
                                    <tr><td colspan="5" class="text-center text-muted py-3">Seidauk iha postu ba munisípiu ida ne'e.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- ========================================== -->
                <!-- TAB 3: SUKU (SUCO)                         -->
                <!-- ========================================== -->
                <div class="tab-pane fade" id="tab-suco" role="tabpanel">
                    <div class="card bg-light mb-3">
                        <div class="card-body p-3">
                            <form action="{{ route('admin.regions.index') }}" method="GET" class="form-row align-items-center">
                                <input type="hidden" name="tab" value="tab-suco">
                                <div class="col-md-6 form-group mb-0">
                                    <label class="font-weight-bold mr-2">Filtra tuir Postu Administrativu:</label>
                                    <select name="post_id" class="form-control" onchange="this.form.submit()">
                                        @foreach($posts as $p)
                                            <option value="{{ $p->id }}" {{ $selectedPostId == $p->id ? 'selected' : '' }}>
                                                {{ $p->name }} ({{ $p->municipality->name ?? '' }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6 text-right mb-0">
                                    <button type="button" class="btn btn-emerald btn-sm" data-toggle="modal" data-target="#modalAddSuco">
                                        <i class="fas fa-plus-circle mr-1"></i> Aumenta Suku Foun
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover table-bordered table-striped">
                            <thead class="bg-light">
                                <tr>
                                    <th style="width: 140px;">Kódigu</th>
                                    <th>Naran Suku</th>
                                    <th>Postu</th>
                                    <th>Munisípiu</th>
                                    <th class="text-center" style="width: 160px;">Totál Aldeia</th>
                                    <th class="text-center" style="width: 140px;">Asaun</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($sucos as $suco)
                                    <tr>
                                        <td><span class="badge badge-secondary">{{ $suco->code ?? '-' }}</span></td>
                                        <td class="font-weight-bold">{{ $suco->name }}</td>
                                        <td>{{ $suco->administrativePost->name ?? '-' }}</td>
                                        <td>{{ $suco->administrativePost->municipality->name ?? '-' }}</td>
                                        <td class="text-center">
                                            <span class="badge badge-info p-2">{{ $suco->aldeias_count }} Aldeia</span>
                                        </td>
                                        <td class="text-center">
                                            <button class="btn btn-xs btn-info" data-toggle="modal" data-target="#modalEditSuco{{ $suco->id }}">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <form action="{{ route('admin.regions.sucos.destroy', $suco->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Tebes atu hamate suku ne\'e?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-xs btn-danger">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>

                                    <!-- Edit Modal Suco -->
                                    <div class="modal fade" id="modalEditSuco{{ $suco->id }}" tabindex="-1" role="dialog">
                                        <div class="modal-dialog" role="document">
                                            <form action="{{ route('admin.regions.sucos.update', $suco->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-content">
                                                    <div class="modal-header bg-info text-white">
                                                        <h5 class="modal-title font-weight-bold">Edita Suku</h5>
                                                        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="form-group">
                                                            <label>Postu Administrativu</label>
                                                            <select name="administrative_post_id" class="form-control" required>
                                                                @foreach($posts as $p)
                                                                    <option value="{{ $p->id }}" {{ $suco->administrative_post_id == $p->id ? 'selected' : '' }}>
                                                                        {{ $p->name }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Kódigu Suku</label>
                                                            <input type="text" name="code" class="form-control" value="{{ $suco->code }}">
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Naran Suku</label>
                                                            <input type="text" name="name" class="form-control" value="{{ $suco->name }}" required>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Kansela</button>
                                                        <button type="submit" class="btn btn-info">Atualiza</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                @empty
                                    <tr><td colspan="6" class="text-center text-muted py-3">Seidauk iha suku ba postu ida ne'e.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- ========================================== -->
                <!-- TAB 4: ALDEIA                              -->
                <!-- ========================================== -->
                <div class="tab-pane fade" id="tab-aldeia" role="tabpanel">
                    <div class="card bg-light mb-3">
                        <div class="card-body p-3">
                            <form action="{{ route('admin.regions.index') }}" method="GET" class="form-row align-items-center">
                                <input type="hidden" name="tab" value="tab-aldeia">
                                <div class="col-md-6 form-group mb-0">
                                    <label class="font-weight-bold mr-2">Filtra tuir Suku:</label>
                                    <select name="suco_id" class="form-control" onchange="this.form.submit()">
                                        @foreach($sucos as $sc)
                                            <option value="{{ $sc->id }}" {{ $selectedSucoId == $sc->id ? 'selected' : '' }}>
                                                {{ $sc->name }} (Postu: {{ $sc->administrativePost->name ?? '' }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6 text-right mb-0">
                                    <button type="button" class="btn btn-emerald btn-sm" data-toggle="modal" data-target="#modalAddAldeia">
                                        <i class="fas fa-plus-circle mr-1"></i> Aumenta Aldeia Foun
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover table-bordered table-striped">
                            <thead class="bg-light">
                                <tr>
                                    <th style="width: 140px;">Kódigu</th>
                                    <th>Naran Aldeia</th>
                                    <th>Suku</th>
                                    <th>Postu</th>
                                    <th class="text-center" style="width: 140px;">Asaun</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($aldeias as $ald)
                                    <tr>
                                        <td><span class="badge badge-secondary">{{ $ald->code ?? '-' }}</span></td>
                                        <td class="font-weight-bold">{{ $ald->name }}</td>
                                        <td>{{ $ald->suco->name ?? '-' }}</td>
                                        <td>{{ $ald->suco->administrativePost->name ?? '-' }}</td>
                                        <td class="text-center">
                                            <button class="btn btn-xs btn-info" data-toggle="modal" data-target="#modalEditAldeia{{ $ald->id }}">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <form action="{{ route('admin.regions.aldeias.destroy', $ald->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Tebes atu hamate aldeia ne\'e?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-xs btn-danger">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>

                                    <!-- Edit Modal Aldeia -->
                                    <div class="modal fade" id="modalEditAldeia{{ $ald->id }}" tabindex="-1" role="dialog">
                                        <div class="modal-dialog" role="document">
                                            <form action="{{ route('admin.regions.aldeias.update', $ald->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-content">
                                                    <div class="modal-header bg-info text-white">
                                                        <h5 class="modal-title font-weight-bold">Edita Aldeia</h5>
                                                        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="form-group">
                                                            <label>Suku</label>
                                                            <select name="suco_id" class="form-control" required>
                                                                @foreach($sucos as $sc)
                                                                    <option value="{{ $sc->id }}" {{ $ald->suco_id == $sc->id ? 'selected' : '' }}>
                                                                        {{ $sc->name }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Kódigu Aldeia</label>
                                                            <input type="text" name="code" class="form-control" value="{{ $ald->code }}">
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Naran Aldeia</label>
                                                            <input type="text" name="name" class="form-control" value="{{ $ald->name }}" required>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Kansela</button>
                                                        <button type="submit" class="btn btn-info">Atualiza</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                @empty
                                    <tr><td colspan="5" class="text-center text-muted py-3">Seidauk iha aldeia ba suku ida ne'e.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">
                        {{ $aldeias->links() }}
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- ========================================== -->
<!-- MODALS FOR ADDING NEW REGIONS              -->
<!-- ========================================== -->

<!-- Modal Add Munisípiu -->
<div class="modal fade" id="modalAddMun" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <form action="{{ route('admin.regions.municipalities.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title font-weight-bold">Aumenta Munisípiu Foun</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Kódigu Munisípiu (Ex: DIL, BAU, ERM) <span class="text-danger">*</span></label>
                        <input type="text" name="code" class="form-control" required placeholder="DIL">
                    </div>
                    <div class="form-group">
                        <label>Naran Munisípiu <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required placeholder="Dili">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-emerald">Rai Munisípiu</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal Add Post -->
<div class="modal fade" id="modalAddPost" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <form action="{{ route('admin.regions.posts.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title font-weight-bold">Aumenta Postu Administrativu Foun</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Munisípiu <span class="text-danger">*</span></label>
                        <select name="municipality_id" class="form-control" required>
                            @foreach($municipalities as $m)
                                <option value="{{ $m->id }}" {{ $selectedMunId == $m->id ? 'selected' : '' }}>
                                    {{ $m->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Kódigu Postu (Opsiun)</label>
                        <input type="text" name="code" class="form-control" placeholder="DIL-CRIS">
                    </div>
                    <div class="form-group">
                        <label>Naran Postu Administrativu <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required placeholder="Cristo Rei">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-emerald">Rai Postu</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal Add Suco -->
<div class="modal fade" id="modalAddSuco" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <form action="{{ route('admin.regions.sucos.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title font-weight-bold">Aumenta Suku Foun</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Postu Administrativu <span class="text-danger">*</span></label>
                        <select name="administrative_post_id" class="form-control" required>
                            @foreach($posts as $p)
                                <option value="{{ $p->id }}" {{ $selectedPostId == $p->id ? 'selected' : '' }}>
                                    {{ $p->name }} ({{ $p->municipality->name ?? '' }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Kódigu Suku (Opsiun)</label>
                        <input type="text" name="code" class="form-control" placeholder="BECO">
                    </div>
                    <div class="form-group">
                        <label>Naran Suku <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required placeholder="Becora">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-emerald">Rai Suku</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal Add Aldeia -->
<div class="modal fade" id="modalAddAldeia" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <form action="{{ route('admin.regions.aldeias.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title font-weight-bold">Aumenta Aldeia Foun</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Suku <span class="text-danger">*</span></label>
                        <select name="suco_id" class="form-control" required>
                            @foreach($sucos as $sc)
                                <option value="{{ $sc->id }}" {{ $selectedSucoId == $sc->id ? 'selected' : '' }}>
                                    {{ $sc->name }} (Postu: {{ $sc->administrativePost->name ?? '' }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Kódigu Aldeia (Opsiun)</label>
                        <input type="text" name="code" class="form-control" placeholder="ALD-01">
                    </div>
                    <div class="form-group">
                        <label>Naran Aldeia <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required placeholder="Becusi Kraik">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-emerald">Rai Aldeia</button>
                </div>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    // Keep active tab on reload if specified in URL hash or query param
    $(document).ready(function() {
        const urlParams = new URLSearchParams(window.location.search);
        const tabParam = urlParams.get('tab');
        const hash = window.location.hash;

        if (tabParam) {
            $('#regionTabs a[href="#' + tabParam + '"]').tab('show');
        } else if (hash) {
            $('#regionTabs a[href="' + hash + '"]').tab('show');
        }
    });
</script>
@endpush
@endsection
