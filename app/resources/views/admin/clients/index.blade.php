@extends('admin.layouts.app')

@section('title', 'Clientes')
@section('breadcrumbs')<li>Clientes</li>@endsection
@section('actions')
    <a href="{{ route('admin.clients.create') }}" class="btn btn-primary"><i class="fas fa-plus me-1"></i>Novo cliente</a>
@endsection

@section('content')
<div class="alert alert-warning small"><i class="fas fa-exclamation-triangle me-1"></i>Publique apenas clientes confirmados. Sem logótipo oficial, o nome aparece em texto (não use logótipos não autorizados).</div>
<div class="a-card">
    @if ($clients->isEmpty())
        <div class="a-empty"><i class="fas fa-landmark"></i>Nenhum cliente.</div>
    @else
        <table class="table a-table a-table-responsive-stack">
            <thead><tr><th style="width:30px"></th><th style="width:80px"></th><th>Cliente</th><th>Local / sector</th><th>Estado</th><th class="text-end">Acções</th></tr></thead>
            <tbody data-sortable-url="{{ route('admin.clients.sort') }}">
            @foreach ($clients as $client)
                <tr data-id="{{ $client->id }}">
                    <td><i class="fas fa-grip-vertical a-drag" title="Arrastar para ordenar"></i></td>
                    <td>@if ($client->logo)<img src="{{ $client->logo->url('thumb') }}" alt="" class="a-thumb" style="object-fit:contain;background:#fff" draggable="false">@else<span class="a-thumb d-inline-flex align-items-center justify-content-center small text-muted">texto</span>@endif</td>
                    <td data-label="Cliente"><a href="{{ route('admin.clients.edit', $client) }}" class="a-title">{{ $client->name }}</a>@if ($client->acronym) <span class="text-muted">({{ $client->acronym }})</span>@endif</td>
                    <td data-label="Local / sector" class="small text-muted">{{ collect([$client->location, $client->sector])->filter()->implode(' · ') ?: '—' }}</td>
                    <td data-label="Estado">
                        <x-admin.status :status="(bool) $client->is_published" />
                        @if ($client->is_featured)<span class="a-badge a-badge--featured"><i class="fas fa-star"></i>Homepage</span>@endif
                    </td>
                    <td><div class="a-actions">
                        <a href="{{ route('admin.clients.edit', $client) }}" class="btn btn-sm btn-outline-primary" aria-label="Editar"><i class="fas fa-pen"></i></a>
                        <x-admin.delete :action="route('admin.clients.destroy', $client)" confirm="Eliminar o cliente «{{ $client->name }}»?" />
                    </div></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif
</div>
<p class="small text-muted mt-2"><i class="fas fa-info-circle me-1"></i>Arraste as linhas para definir a ordem no website.</p>
@endsection
