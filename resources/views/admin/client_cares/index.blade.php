@extends('layouts.admin')

@section('title', 'Atendimentu Kliente (Client Care)')
@section('page-title', 'Jestaun Atendimentu Kliente & WhatsApp')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Atendimentu Kliente</li>
@endsection

@section('content')
<!-- Section 1: WhatsApp / Client Care Contacts CRUD -->
<div class="card card-outline card-success shadow-sm mb-4">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap" style="gap: 0.5rem;">
        <h3 class="card-title font-weight-bold mb-0">
            <i class="fab fa-whatsapp mr-1 text-success"></i> Lista Kontaktu Atendimentu Kliente (WhatsApp)
        </h3>
        <div class="card-tools d-flex align-items-center" style="gap: 0.5rem;">
            <a href="{{ route('home') }}#client-care" target="_blank" class="btn btn-outline-info btn-sm">
                <i class="fas fa-external-link-alt mr-1"></i> Haree iha Frontpage
            </a>
            <a href="{{ route('admin.client_cares.create') }}" class="btn btn-emerald btn-sm">
                <i class="fas fa-plus mr-1"></i> Aumenta Kontaktu
            </a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover m-0">
                <thead class="bg-light">
                    <tr>
                        <th style="width: 60px;" class="text-center">#</th>
                        <th>Naran / Servisu</th>
                        <th>Departamentu &amp; Sukursál</th>
                        <th>WhatsApp / Email</th>
                        <th>Oras Atendimentu</th>
                        <th class="text-center">Status</th>
                        <th class="text-center" style="min-width: 190px;">Asaun</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($clientCares as $cc)
                        <tr>
                            <td class="text-center font-weight-bold">{{ $cc->sort_order }}</td>
                            <td>
                                <strong>{{ $cc->name }}</strong>
                                @if($cc->is_primary)
                                    <span class="badge badge-warning ml-1"><i class="fas fa-star"></i> Utama</span>
                                @endif
                                @if($cc->default_message)
                                    <br><small class="text-muted text-truncate d-inline-block" style="max-width: 260px;">"{{ $cc->default_message }}"</small>
                                @endif
                            </td>
                            <td>
                                <span class="badge badge-light border">{{ $cc->department ?? 'Client Care' }}</span>
                                <br><small class="text-muted">{{ $cc->branch ? $cc->branch->name : 'Sukursál Hotu (Jerál)' }}</small>
                            </td>
                            <td>
                                <a href="{{ $cc->whatsapp_url }}" target="_blank" class="text-success font-weight-bold">
                                    <i class="fab fa-whatsapp mr-1"></i> {{ $cc->whatsapp_number }}
                                </a>
                                @if($cc->email)
                                    <br><small class="text-muted"><i class="fas fa-envelope mr-1"></i>{{ $cc->email }}</small>
                                @endif
                            </td>
                            <td><small>{{ $cc->operating_hours ?? '-' }}</small></td>
                            <td class="text-center">
                                <form action="{{ route('admin.client_cares.toggle', $cc->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-xs {{ $cc->is_active ? 'btn-success' : 'btn-secondary' }}" title="Klike atu muda status">
                                        {{ $cc->is_active ? 'Ativu' : 'Inativu' }}
                                    </button>
                                </form>
                            </td>
                            <td class="text-center text-nowrap">
                                <a href="{{ $cc->whatsapp_url }}" target="_blank" class="btn btn-success btn-sm" title="Test Link WhatsApp">
                                    <i class="fab fa-whatsapp"></i>
                                </a>
                                <a href="{{ route('admin.client_cares.edit', $cc->id) }}" class="btn btn-warning btn-sm" title="Hadia">
                                    <i class="fas fa-edit"></i> Hadia
                                </a>
                                <form action="{{ route('admin.client_cares.destroy', $cc->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Tebes atu hamoos kontaktu {{ addslashes($cc->name) }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Hamoos">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Seidauk iha kontaktu Atendimentu Kliente.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Section 2: Incoming Client Care Messages / Tickets -->
<div class="card card-outline card-primary shadow-sm" id="messages">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap" style="gap: 0.5rem;">
        <h3 class="card-title font-weight-bold mb-0">
            <i class="fas fa-inbox mr-1 text-primary"></i> Mensajen &amp; Reklamasaun Client Care
            @if($newMessagesCount > 0)
                <span class="badge badge-danger ml-2">{{ $newMessagesCount }} Foun</span>
            @endif
        </h3>
        <div class="d-flex flex-wrap" style="gap: 0.35rem;">
            <a href="{{ route('admin.client_cares.index') }}#messages" class="btn btn-xs {{ !request('status') ? 'btn-primary' : 'btn-outline-secondary' }}">Hotu</a>
            <a href="{{ route('admin.client_cares.index', ['status' => 'new']) }}#messages" class="btn btn-xs {{ request('status') === 'new' ? 'btn-danger' : 'btn-outline-danger' }}">Foun</a>
            <a href="{{ route('admin.client_cares.index', ['status' => 'in_progress']) }}#messages" class="btn btn-xs {{ request('status') === 'in_progress' ? 'btn-warning' : 'btn-outline-warning' }}">Prosesu</a>
            <a href="{{ route('admin.client_cares.index', ['status' => 'resolved']) }}#messages" class="btn btn-xs {{ request('status') === 'resolved' ? 'btn-success' : 'btn-outline-success' }}">Rezolvidu</a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover m-0">
                <thead class="bg-light">
                    <tr>
                        <th style="width: 120px;">Data</th>
                        <th>Kliente &amp; Kontaktu</th>
                        <th>Servisu &amp; Asuntu</th>
                        <th>Mensajen</th>
                        <th style="width: 110px;" class="text-center">Status</th>
                        <th style="width: 160px;" class="text-center">Asaun</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($messages as $msg)
                        <tr>
                            <td><small class="text-muted">{{ $msg->created_at->format('d/m/Y H:i') }}</small></td>
                            <td>
                                <strong>{{ $msg->full_name }}</strong>
                                <br>
                                @php $msgWaDigits = preg_replace('/[^0-9]/', '', $msg->phone); @endphp
                                <a href="https://wa.me/{{ $msgWaDigits }}" target="_blank" class="small text-success font-weight-bold">
                                    <i class="fab fa-whatsapp"></i> {{ $msg->phone }}
                                </a>
                                @if($msg->email)
                                    <br><small class="text-muted">{{ $msg->email }}</small>
                                @endif
                            </td>
                            <td>
                                <span class="badge badge-light border mb-1">{{ $msg->clientCare->name ?? 'Jerál' }}</span>
                                <br><strong>{{ $msg->subject }}</strong>
                            </td>
                            <td>
                                <small>{{ $msg->message }}</small>
                                @if($msg->admin_note)
                                    <div class="mt-1 p-1 bg-light border rounded small text-info">
                                        <b>Nota Admin:</b> {{ $msg->admin_note }}
                                    </div>
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="badge {{ $msg->status_badge_class }} px-2 py-1">{{ $msg->status_label }}</span>
                            </td>
                            <td class="text-center text-nowrap">
                                <button type="button" class="btn btn-info btn-xs" onclick='openMessageModal(@json($msg))'>
                                    <i class="fas fa-edit"></i> Atualiza
                                </button>
                                <form action="{{ route('admin.client_cares.messages.destroy', $msg->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Tebes atu hamoos mensajen ne\'e?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-xs">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Seidauk iha mensajen / reklamasaun tama husi kliente.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($messages->hasPages())
        <div class="card-footer bg-light">
            {{ $messages->links() }}
        </div>
    @endif
</div>

<!-- Update Message Status Modal -->
<div class="modal fade" id="updateMessageModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title font-weight-bold"><i class="fas fa-reply mr-1"></i> Atualiza Status Mensajen</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form id="update-message-form" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <p class="small mb-2">Husi: <strong id="um-name">-</strong> — <span id="um-subject" class="text-muted"></span></p>
                    <div class="form-group">
                        <label class="font-weight-bold small">Status</label>
                        <select name="status" id="um-status" class="form-control" required>
                            <option value="new">Foun</option>
                            <option value="in_progress">Prosesu</option>
                            <option value="resolved">Rezolvidu</option>
                        </select>
                    </div>
                    <div class="form-group mb-0">
                        <label class="font-weight-bold small">Nota Atendimentu (Admin)</label>
                        <textarea name="admin_note" id="um-note" class="form-control" rows="3" placeholder="Hakerek solusaun ka rezultadu kontaktu..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-primary font-weight-bold">Grava Status</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openMessageModal(m) {
    document.getElementById('update-message-form').action = "{{ url('admin/client-care-messages') }}/" + m.id;
    document.getElementById('um-name').innerText = m.full_name || '-';
    document.getElementById('um-subject').innerText = m.subject || '';
    document.getElementById('um-status').value = m.status || 'new';
    document.getElementById('um-note').value = m.admin_note || '';
    $('#updateMessageModal').modal('show');
}
</script>
@endpush
