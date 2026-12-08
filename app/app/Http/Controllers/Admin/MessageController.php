<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Mensagens recebidas pelo formulário de contacto. */
class MessageController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only(['q', 'estado']);

        $messages = ContactMessage::query()
            ->when(($filters['estado'] ?? null) === 'nao-lidas', fn ($q) => $q->unread())
            ->when(($filters['estado'] ?? null) === 'lidas', fn ($q) => $q->whereNotNull('read_at'))
            ->when($filters['q'] ?? null, function ($q, $term) {
                $like = '%'.addcslashes($term, '%_').'%';
                $q->where(fn ($w) => $w->where('name', 'like', $like)->orWhere('email', 'like', $like)
                    ->orWhere('organization', 'like', $like)->orWhere('subject', 'like', $like));
            })
            ->latest()
            ->paginate(25)
            ->withQueryString();

        return view('admin.messages.index', ['messages' => $messages, 'filters' => $filters, 'unread' => ContactMessage::unread()->count()]);
    }

    public function show(Request $request, ContactMessage $message): View
    {
        if (! $message->isRead()) {
            $message->forceFill(['read_at' => now(), 'read_by' => $request->user()->id])->save();
        }

        return view('admin.messages.show', ['message' => $message->load('reader')]);
    }

    /** Marcar como lida / não lida. */
    public function update(Request $request, ContactMessage $message): RedirectResponse
    {
        $read = $request->validate(['read' => ['required', 'boolean']])['read'];
        $message->forceFill($read ? ['read_at' => now(), 'read_by' => $request->user()->id] : ['read_at' => null, 'read_by' => null])->save();

        return redirect()->route('admin.messages.index')->with('success', $read ? 'Mensagem marcada como lida.' : 'Mensagem marcada como não lida.');
    }

    public function bulk(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'max:200'], 'ids.*' => ['integer'],
            'action' => ['required', 'in:read,unread,delete'],
        ]);
        $query = ContactMessage::whereIn('id', $data['ids']);
        $count = (clone $query)->count();

        match ($data['action']) {
            'read' => $query->update(['read_at' => now(), 'read_by' => $request->user()->id]),
            'unread' => $query->update(['read_at' => null, 'read_by' => null]),
            'delete' => $query->delete(),
        };
        if ($data['action'] === 'delete') {
            ActivityLogger::log('deleted', "Eliminou {$count} mensagem(ns) de contacto");
        }

        return back()->with('success', "{$count} mensagem(ns) actualizada(s).");
    }

    public function destroy(ContactMessage $message): RedirectResponse
    {
        $message->delete();
        ActivityLogger::log('deleted', "Eliminou a mensagem de {$message->email}");

        return redirect()->route('admin.messages.index')->with('success', 'Mensagem eliminada.');
    }
}
