@extends('admin.layouts.app')

@section('title', 'Pedidos de proposta')
@section('breadcrumbs')<li>Pedidos de proposta</li>@endsection
@section('actions')
    <a href="{{ route('admin.quotations.export', request()->only(['q', 'estado', 'servico'])) }}" class="btn btn-light"><i class="fas fa-file-csv me-1"></i>Exportar CSV</a>
@endsection

@section('content')
@php($current = $filters['estado'] ?? '')
<nav class="a-tabs" aria-label="Filtrar por estado">
    <a href="{{ route('admin.quotations.index') }}" class="{{ $current === '' ? 'active' : '' }}">Todos</a>
    <a href="{{ route('admin.quotations.index', ['estado' => 'abertos']) }}" class="{{ $current === 'abertos' ? 'active' : '' }}">Em aberto</a>
    @foreach ($statuses as $status)
        <a href="{{ route('admin.quotations.index', ['estado' => $status->value]) }}" class="{{ $current === $status->value ? 'active' : '' }}">{{ $status->label() }} <span class="text-muted small">({{ $counts[$status->value] ?? 0 }})</span></a>
    @endforeach
</nav>
<form method="get" class="a-toolbar" role="search">
    @if ($current)<input type="hidden" name="estado" value="{{ $current }}">@endif
    <div class="d-flex gap-2 flex-wrap ms-auto">
        <label class="visually-hidden" for="f-servico">Serviço</label>
        <select name="servico" id="f-servico" class="form-select form-select-sm" style="width:auto" onchange="this.form.submit()">
            <option value="">Todos os serviços</option>
            @foreach ($services as $id => $title)<option value="{{ $id }}" @selected((string) ($filters['servico'] ?? '') === (string) $id)>{{ $title }}</option>@endforeach
        </select>
        <label class="visually-hidden" for="f-q">Pesquisar</label>
        <input type="search" name="q" id="f-q" value="{{ $filters['q'] ?? '' }}" class="form-control form-control-sm" placeholder="Referência, nome, e-mail…" style="width:220px">
        <button class="btn btn-sm btn-outline-secondary" type="submit"><i class="fas fa-search"></i><span class="visually-hidden">Pesquisar</span></button>
    </div>
</form>
<div class="a-card">
    @if ($quotations->isEmpty())
        <div class="a-empty"><i class="fas fa-file-signature"></i>Nenhum pedido de proposta.</div>
    @else
        <table class="table a-table a-table-responsive-stack">
            <thead><tr><th>Referência</th><th>Cliente</th><th>Serviço</th><th>Estado</th><th>Recebido</th><th class="text-end"></th></tr></thead>
            <tbody>
            @foreach ($quotations as $q)
                <tr @class(['a-unread' => ! $q->read_at])>
                    <td data-label="Referência"><a href="{{ route('admin.quotations.show', $q) }}" class="a-title">{{ $q->reference }}</a>@if ($q->attachments_count)<i class="fas fa-paperclip ms-1 text-muted" title="{{ $q->attachments_count }} anexo(s)"></i>@endif</td>
                    <td data-label="Cliente">{{ $q->name }}<div class="small text-muted">{{ $q->organization }}</div></td>
                    <td data-label="Serviço" class="small">{{ $q->service?->title ?? $q->service_label ?? '—' }}</td>
                    <td data-label="Estado"><span class="a-status a-status--{{ $q->status->color() }}">{{ $q->status->label() }}</span>@if ($q->assignee)<div class="small text-muted">{{ $q->assignee->name }}</div>@endif</td>
                    <td data-label="Recebido" class="small text-muted">{{ $q->created_at->format('d/m/Y H:i') }}</td>
                    <td><div class="a-actions"><a href="{{ route('admin.quotations.show', $q) }}" class="btn btn-sm btn-outline-primary" aria-label="Abrir"><i class="fas fa-eye"></i></a></div></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif
</div>
<div class="mt-3">{{ $quotations->links() }}</div>
@endsection
