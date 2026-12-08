@extends('admin.layouts.app')

@section('title', 'Galeria')
@section('breadcrumbs')<li>Galeria</li>@endsection
@section('actions')
    <a href="{{ route('admin.gallery.create') }}" class="btn btn-primary"><i class="fas fa-plus me-1"></i>Novo álbum</a>
@endsection

@section('content')
<div class="alert alert-warning small"><i class="fas fa-exclamation-triangle me-1"></i>A galeria mostra fotografias reais das actividades da empresa. Imagens de banco de imagens devem ser marcadas como ilustrativas ao carregar.</div>
@include('admin.partials.state-tabs', ['route' => 'admin.gallery.index', 'tabs' => ['' => 'Todos', 'published' => 'Publicados', 'draft' => 'Rascunhos']])
@php($trash = ($filters['estado'] ?? null) === 'lixo')
<div class="a-card">
    @if ($albums->isEmpty())
        <div class="a-empty"><i class="far fa-images"></i>{{ $trash ? 'O lixo está vazio.' : 'Nenhum álbum encontrado.' }}</div>
    @else
        <div class="table-responsive">
            <table class="table a-table a-table-responsive-stack">
                <thead><tr><th style="width:30px"></th><th style="width:80px"></th><th>Álbum</th><th>Fotografias</th><th>Estado</th><th class="text-end">Acções</th></tr></thead>
                <tbody @if ($sortable) data-sortable-url="{{ route('admin.gallery.sort') }}" @endif>
                @foreach ($albums as $album)
                    @php($img = $album->primaryImage())
                    <tr data-id="{{ $album->id }}">
                        <td>@if ($sortable)<i class="fas fa-grip-vertical a-drag" title="Arrastar para ordenar"></i>@endif</td>
                        <td>@if ($img)<img src="{{ $img->url('thumb') }}" alt="" class="a-thumb" draggable="false">@else<span class="a-thumb d-inline-block"></span>@endif</td>
                        <td data-label="Álbum">
                            @if ($trash)<span class="a-title">{{ $album->title }}</span>@else<a href="{{ route('admin.gallery.edit', $album) }}" class="a-title">{{ $album->title }}</a>@endif
                            <div class="small text-muted">{{ collect([$album->dateLabel(), $album->location])->filter()->implode(' · ') ?: '—' }}</div>
                        </td>
                        <td data-label="Fotografias" class="small">{{ $album->gallery_count }}</td>
                        <td data-label="Estado"><x-admin.status :status="$album->status" /></td>
                        <td>
                            <div class="a-actions">
                                @if ($trash)
                                    <form method="post" action="{{ route('admin.gallery.restore', $album->id) }}">@csrf @method('PATCH')
                                        <button class="btn btn-sm btn-outline-success" type="submit"><i class="fas fa-undo me-1"></i>Restaurar</button>
                                    </form>
                                @else
                                    @if ($album->isPublished())
                                        <a href="{{ $album->url() }}" class="btn btn-sm btn-light" target="_blank" aria-label="Ver no site"><i class="fas fa-external-link-alt"></i></a>
                                    @endif
                                    <form method="post" action="{{ route('admin.gallery.toggle', $album) }}">@csrf @method('PATCH')
                                        <input type="hidden" name="action" value="{{ $album->isPublished() ? 'unpublish' : 'publish' }}">
                                        <button class="btn btn-sm btn-light" type="submit">{{ $album->isPublished() ? 'Despublicar' : 'Publicar' }}</button>
                                    </form>
                                    <a href="{{ route('admin.gallery.edit', $album) }}" class="btn btn-sm btn-outline-primary" aria-label="Editar"><i class="fas fa-pen"></i></a>
                                    <x-admin.delete :action="route('admin.gallery.destroy', $album)" confirm="Enviar o álbum «{{ $album->title }}» para o lixo?" />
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
@if ($sortable && $albums->isNotEmpty())<p class="small text-muted mt-2"><i class="fas fa-info-circle me-1"></i>Arraste as linhas para definir a ordem dos álbuns no website.</p>@endif
<div class="mt-3">{{ $albums->links() }}</div>
@endsection
