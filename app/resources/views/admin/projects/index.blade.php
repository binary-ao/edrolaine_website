@extends('admin.layouts.app')

@section('title', 'Projectos')
@section('breadcrumbs')<li>Projectos</li>@endsection
@section('actions')
    <a href="{{ route('admin.project-categories.index') }}" class="btn btn-light"><i class="fas fa-folder-tree me-1"></i>Categorias</a>
    <a href="{{ route('admin.projects.create') }}" class="btn btn-primary"><i class="fas fa-plus me-1"></i>Novo projecto</a>
@endsection

@section('content')
<div class="alert alert-warning small"><i class="fas fa-exclamation-triangle me-1"></i>Publique apenas projectos realmente executados e confirmados, com autorização do cliente. Imagens de banco de imagens devem ser marcadas como ilustrativas.</div>
@include('admin.partials.state-tabs', ['route' => 'admin.projects.index', 'tabs' => ['' => 'Todos', 'published' => 'Publicados', 'draft' => 'Rascunhos', 'destaque' => 'Em destaque'], 'categories' => $categories])
@php($trash = ($filters['estado'] ?? null) === 'lixo')
<div class="a-card">
    @if ($projects->isEmpty())
        <div class="a-empty"><i class="fas fa-briefcase"></i>{{ $trash ? 'O lixo está vazio.' : 'Nenhum projecto encontrado.' }}</div>
    @else
        <div class="table-responsive">
            <table class="table a-table a-table-responsive-stack">
                <thead><tr><th style="width:80px"></th><th>Projecto</th><th>Categoria</th><th>Estado</th><th class="text-end">Acções</th></tr></thead>
                <tbody>
                @foreach ($projects as $project)
                    @php($img = $project->primaryImage())
                    <tr>
                        <td>@if ($img)<img src="{{ $img->url('thumb') }}" alt="" class="a-thumb">@else<span class="a-thumb d-inline-block"></span>@endif</td>
                        <td data-label="Projecto">
                            @if ($trash)<span class="a-title">{{ $project->title }}</span>@else<a href="{{ route('admin.projects.edit', $project) }}" class="a-title">{{ $project->title }}</a>@endif
                            <div class="small text-muted">{{ collect([$project->location, $project->period()])->filter()->implode(' · ') }} · {{ $project->gallery_count }} imagem(ns)</div>
                        </td>
                        <td data-label="Categoria" class="small">{{ $project->category?->name ?? '—' }}</td>
                        <td data-label="Estado">
                            <x-admin.status :status="$project->status" />
                            @if ($project->is_featured)<span class="a-badge a-badge--featured"><i class="fas fa-star"></i>Destaque</span>@endif
                            @if ($project->is_illustrative)<span class="a-badge a-badge--placeholder">Ilustrativo</span>@endif
                        </td>
                        <td>
                            <div class="a-actions">
                                @if ($trash)
                                    <form method="post" action="{{ route('admin.projects.restore', $project->id) }}">@csrf @method('PATCH')
                                        <button class="btn btn-sm btn-outline-success" type="submit"><i class="fas fa-undo me-1"></i>Restaurar</button>
                                    </form>
                                @else
                                    @if ($project->isPublished())
                                        <a href="{{ route('projects.show', $project->slug) }}" class="btn btn-sm btn-light" target="_blank" aria-label="Ver no site"><i class="fas fa-external-link-alt"></i></a>
                                    @endif
                                    <form method="post" action="{{ route('admin.projects.toggle', $project) }}">@csrf @method('PATCH')
                                        <input type="hidden" name="action" value="{{ $project->isPublished() ? 'unpublish' : 'publish' }}">
                                        <button class="btn btn-sm btn-light" type="submit">{{ $project->isPublished() ? 'Despublicar' : 'Publicar' }}</button>
                                    </form>
                                    <a href="{{ route('admin.projects.edit', $project) }}" class="btn btn-sm btn-outline-primary" aria-label="Editar"><i class="fas fa-pen"></i></a>
                                    <x-admin.delete :action="route('admin.projects.destroy', $project)" confirm="Enviar o projecto «{{ $project->title }}» para o lixo?" />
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
<div class="mt-3">{{ $projects->links() }}</div>
@endsection
