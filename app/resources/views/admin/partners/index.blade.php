@extends('admin.layouts.app')

@section('title', 'Parceiros')
@section('breadcrumbs')<li>Parceiros</li>@endsection
@section('actions')
    <a href="{{ route('admin.partners.create') }}" class="btn btn-primary"><i class="fas fa-plus me-1"></i>Novo parceiro</a>
@endsection

@section('content')
<div class="a-card">
    @if ($partners->isEmpty())
        <div class="a-empty"><i class="fas fa-handshake"></i>Nenhum parceiro.</div>
    @else
        <table class="table a-table a-table-responsive-stack">
            <thead><tr><th style="width:30px"></th><th style="width:80px"></th><th>Parceiro</th><th>Área de colaboração</th><th>Estado</th><th class="text-end">Acções</th></tr></thead>
            <tbody data-sortable-url="{{ route('admin.partners.sort') }}">
            @foreach ($partners as $partner)
                <tr data-id="{{ $partner->id }}">
                    <td><i class="fas fa-grip-vertical a-drag" title="Arrastar para ordenar"></i></td>
                    <td>@if ($partner->logo)<img src="{{ $partner->logo->url('thumb') }}" alt="" class="a-thumb" style="object-fit:contain;background:#fff" draggable="false">@else<span class="a-thumb d-inline-flex align-items-center justify-content-center small text-muted">texto</span>@endif</td>
                    <td data-label="Parceiro"><a href="{{ route('admin.partners.edit', $partner) }}" class="a-title">{{ $partner->name }}</a></td>
                    <td data-label="Área" class="small text-muted">{{ $partner->collaboration_area ?: '—' }}</td>
                    <td data-label="Estado">
                        <x-admin.status :status="(bool) $partner->is_published" />
                        @if ($partner->is_featured)<span class="a-badge a-badge--featured"><i class="fas fa-star"></i>Homepage</span>@endif
                    </td>
                    <td><div class="a-actions">
                        <a href="{{ route('admin.partners.edit', $partner) }}" class="btn btn-sm btn-outline-primary" aria-label="Editar"><i class="fas fa-pen"></i></a>
                        <x-admin.delete :action="route('admin.partners.destroy', $partner)" confirm="Eliminar o parceiro «{{ $partner->name }}»?" />
                    </div></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif
</div>
<p class="small text-muted mt-2"><i class="fas fa-info-circle me-1"></i>Arraste as linhas para definir a ordem no website.</p>
@endsection
