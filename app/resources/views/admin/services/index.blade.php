@extends('admin.layouts.app')

@section('title', 'Serviços')
@section('breadcrumbs')<li>Serviços</li>@endsection
@section('actions')
    <a href="{{ route('admin.service-categories.index') }}" class="btn btn-light"><i class="fas fa-folder-tree me-1"></i>Categorias</a>
    <a href="{{ route('admin.services.create') }}" class="btn btn-primary"><i class="fas fa-plus me-1"></i>Novo serviço</a>
@endsection

@section('content')
@include('admin.partials.state-tabs', ['route' => 'admin.services.index', 'tabs' => ['' => 'Todos', 'published' => 'Publicados', 'draft' => 'Rascunhos'], 'categories' => $categories])
@php($trash = ($filters['estado'] ?? null) === 'lixo')
<div class="a-card">
    @if ($services->isEmpty())
        <div class="a-empty"><i class="fas fa-truck-fast"></i>{{ $trash ? 'O lixo está vazio.' : 'Nenhum serviço encontrado.' }}</div>
    @else
        <div class="table-responsive">
            <table class="table a-table a-table-responsive-stack">
                <thead><tr><th style="width:30px"></th><th style="width:80px"></th><th>Serviço</th><th>Categoria</th><th>Estado</th><th class="text-end">Acções</th></tr></thead>
                <tbody @if ($sortable) data-sortable-url="{{ route('admin.services.sort') }}" @endif>
                @foreach ($services as $service)
                    <tr data-id="{{ $service->id }}">
                        <td>@if ($sortable)<i class="fas fa-grip-vertical a-drag" title="Arrastar para ordenar"></i>@endif</td>
                        <td>@if ($service->image)<img src="{{ $service->image->url('thumb') }}" alt="" class="a-thumb" draggable="false">@else<span class="a-thumb d-inline-block"></span>@endif</td>
                        <td data-label="Serviço">
                            @if ($trash)<span class="a-title">{{ $service->title }}</span>@else<a href="{{ route('admin.services.edit', $service) }}" class="a-title">{{ $service->title }}</a>@endif
                            <div class="small text-muted">{{ \Illuminate\Support\Str::limit($service->excerpt, 90) }} · {{ $service->gallery_count }} imagem(ns) na galeria</div>
                        </td>
                        <td data-label="Categoria" class="small">{{ $service->category?->fullName() ?? '—' }}</td>
                        <td data-label="Estado">
                            <x-admin.status :status="$service->status" />
                            @if ($service->is_featured)<span class="a-badge a-badge--featured"><i class="fas fa-star"></i>Homepage</span>@endif
                        </td>
                        <td>
                            <div class="a-actions">
                                @if ($trash)
                                    <form method="post" action="{{ route('admin.services.restore', $service->id) }}">@csrf @method('PATCH')
                                        <button class="btn btn-sm btn-outline-success" type="submit"><i class="fas fa-undo me-1"></i>Restaurar</button>
                                    </form>
                                @else
                                    @if ($service->isPublished())
                                        <a href="{{ route('services.show', $service->slug) }}" class="btn btn-sm btn-light" target="_blank" title="Ver no site" aria-label="Ver no site"><i class="fas fa-external-link-alt"></i></a>
                                    @endif
                                    <form method="post" action="{{ route('admin.services.toggle', $service) }}">@csrf @method('PATCH')
                                        <input type="hidden" name="action" value="{{ $service->is_featured ? 'unfeature' : 'feature' }}">
                                        <button class="btn btn-sm btn-light" type="submit" title="{{ $service->is_featured ? 'Retirar da homepage' : 'Mostrar na homepage' }}" aria-label="{{ $service->is_featured ? 'Retirar da homepage' : 'Mostrar na homepage' }}"><i class="{{ $service->is_featured ? 'fas' : 'far' }} fa-star text-warning"></i></button>
                                    </form>
                                    <form method="post" action="{{ route('admin.services.toggle', $service) }}">@csrf @method('PATCH')
                                        <input type="hidden" name="action" value="{{ $service->isPublished() ? 'unpublish' : 'publish' }}">
                                        <button class="btn btn-sm btn-light" type="submit">{{ $service->isPublished() ? 'Despublicar' : 'Publicar' }}</button>
                                    </form>
                                    <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-sm btn-outline-primary" aria-label="Editar"><i class="fas fa-pen"></i></a>
                                    <x-admin.delete :action="route('admin.services.destroy', $service)" confirm="Enviar o serviço «{{ $service->title }}» para o lixo? Poderá restaurá-lo depois." />
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@if ($sortable && $services->isNotEmpty())<p class="small text-muted mt-2"><i class="fas fa-info-circle me-1"></i>Arraste as linhas para definir a ordem dos serviços no website.</p>@endif
@endsection
