@extends('admin.layouts.app')

@section('title', 'Mensagens')
@section('breadcrumbs')<li>Mensagens</li>@endsection

@section('content')
@include('admin.partials.state-tabs', ['route' => 'admin.messages.index', 'tabs' => ['' => 'Todas', 'nao-lidas' => "Não lidas ($unread)", 'lidas' => 'Lidas']])
<form method="post" action="{{ route('admin.messages.bulk') }}" id="bulk-form">@csrf</form>
<div class="a-card">
    @if ($messages->isEmpty())
        <div class="a-empty"><i class="fas fa-inbox"></i>Nenhuma mensagem.</div>
    @else
        <div class="a-toolbar px-3 pt-3">
            <div class="d-flex gap-2 align-items-center">
                <label class="visually-hidden" for="bulk-action">Acção</label>
                <select name="action" id="bulk-action" form="bulk-form" class="form-select form-select-sm" style="width:auto" required>
                    <option value="">Com as seleccionadas…</option>
                    <option value="read">Marcar como lidas</option>
                    <option value="unread">Marcar como não lidas</option>
                    <option value="delete">Eliminar</option>
                </select>
                <button type="submit" form="bulk-form" class="btn btn-sm btn-outline-secondary">Aplicar</button>
            </div>
        </div>
        <table class="table a-table a-table-responsive-stack">
            <thead><tr><th style="width:36px"><input type="checkbox" class="form-check-input" aria-label="Seleccionar todas" onclick="document.querySelectorAll('[name=\'ids[]\']').forEach(c => c.checked = this.checked)"></th><th>Remetente</th><th>Assunto</th><th>Recebida</th><th class="text-end">Acções</th></tr></thead>
            <tbody>
            @foreach ($messages as $message)
                <tr @class(['a-unread' => ! $message->isRead()])>
                    <td><input type="checkbox" name="ids[]" value="{{ $message->id }}" form="bulk-form" class="form-check-input" aria-label="Seleccionar"></td>
                    <td data-label="Remetente"><a href="{{ route('admin.messages.show', $message) }}" class="a-title">{{ $message->name }}</a>
                        <div class="small text-muted">{{ $message->email }}@if ($message->organization) · {{ $message->organization }}@endif</div></td>
                    <td data-label="Assunto">{{ \Illuminate\Support\Str::limit($message->subject ?: $message->message, 80) }}</td>
                    <td data-label="Recebida" class="small text-muted">{{ $message->created_at->format('d/m/Y H:i') }}</td>
                    <td><div class="a-actions">
                        <a href="{{ route('admin.messages.show', $message) }}" class="btn btn-sm btn-outline-primary" aria-label="Abrir"><i class="far fa-envelope-open"></i></a>
                        <x-admin.delete :action="route('admin.messages.destroy', $message)" confirm="Eliminar a mensagem de {{ $message->name }}?" />
                    </div></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif
</div>
<div class="mt-3">{{ $messages->links() }}</div>
@endsection
