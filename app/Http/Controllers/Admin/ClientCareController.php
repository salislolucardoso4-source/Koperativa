<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\ClientCare;
use App\Models\ClientCareMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClientCareController extends Controller
{
    public function index(Request $request): View
    {
        $clientCares = ClientCare::with('branch')
            ->withCount('messages')
            ->orderByDesc('is_primary')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $msgQuery = ClientCareMessage::with('clientCare')->latest();
        if ($status = $request->input('status')) {
            $msgQuery->where('status', $status);
        }
        $messages = $msgQuery->paginate(15)->withQueryString();
        $newMessagesCount = ClientCareMessage::where('status', 'new')->count();

        return view('admin.client_cares.index', compact('clientCares', 'messages', 'newMessagesCount'));
    }

    public function create(): View
    {
        $branches = Branch::where('is_active', true)->orderBy('name')->get();
        return view('admin.client_cares.create', compact('branches'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'department' => 'nullable|string|max:100',
            'branch_id' => 'nullable|exists:branches,id',
            'whatsapp_number' => 'required|string|max:40',
            'email' => 'nullable|email|max:150',
            'default_message' => 'nullable|string|max:1000',
            'operating_hours' => 'nullable|string|max:150',
            'sort_order' => 'nullable|integer|min:0|max:999',
            'is_primary' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_primary'] = $request->boolean('is_primary');
        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['sort_order'] = (int) ($validated['sort_order'] ?? (ClientCare::max('sort_order') + 1));

        if ($validated['is_primary']) {
            ClientCare::query()->update(['is_primary' => false]);
        }

        ClientCare::create($validated);

        return redirect()->route('admin.client_cares.index')
            ->with('success', "Kontaktu Atendimentu Kliente '{$validated['name']}' kria ho susesu!");
    }

    public function edit(int $id): View
    {
        $clientCare = ClientCare::findOrFail($id);
        $branches = Branch::where('is_active', true)->orderBy('name')->get();

        return view('admin.client_cares.edit', compact('clientCare', 'branches'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $clientCare = ClientCare::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'department' => 'nullable|string|max:100',
            'branch_id' => 'nullable|exists:branches,id',
            'whatsapp_number' => 'required|string|max:40',
            'email' => 'nullable|email|max:150',
            'default_message' => 'nullable|string|max:1000',
            'operating_hours' => 'nullable|string|max:150',
            'sort_order' => 'nullable|integer|min:0|max:999',
            'is_primary' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_primary'] = $request->boolean('is_primary');
        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = (int) ($validated['sort_order'] ?? $clientCare->sort_order);

        if ($validated['is_primary']) {
            ClientCare::where('id', '!=', $clientCare->id)->update(['is_primary' => false]);
        }

        $clientCare->update($validated);

        return redirect()->route('admin.client_cares.index')
            ->with('success', "Kontaktu Atendimentu Kliente '{$validated['name']}' atualiza ho susesu!");
    }

    public function destroy(int $id): RedirectResponse
    {
        $clientCare = ClientCare::findOrFail($id);
        $name = $clientCare->name;
        $clientCare->delete();

        return redirect()->route('admin.client_cares.index')
            ->with('success', "Kontaktu '{$name}' hamoos ho susesu!");
    }

    public function toggleActive(int $id): RedirectResponse
    {
        $clientCare = ClientCare::findOrFail($id);
        $clientCare->update(['is_active' => !$clientCare->is_active]);

        $status = $clientCare->is_active ? 'ativu' : 'inativu';
        return redirect()->back()->with('success', "Status '{$clientCare->name}' muda ona ba {$status}!");
    }

    public function updateMessageStatus(Request $request, int $messageId): RedirectResponse
    {
        $msg = ClientCareMessage::findOrFail($messageId);

        $validated = $request->validate([
            'status' => 'required|in:new,in_progress,resolved',
            'admin_note' => 'nullable|string|max:1000',
        ]);

        $msg->update($validated);

        return redirect()->back()->with('success', 'Status mensajen Client Care atualiza ho susesu!');
    }

    public function destroyMessage(int $messageId): RedirectResponse
    {
        $msg = ClientCareMessage::findOrFail($messageId);
        $msg->delete();

        return redirect()->back()->with('success', 'Mensajen Client Care hamoos ho susesu!');
    }
}
