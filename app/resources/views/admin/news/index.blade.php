@extends('admin.layouts.app')

@section('title', 'Notícias')
@section('breadcrumbs')<li>Notícias</li>@endsection
@section('actions')
    <a href="{{ route('admin.news.create') }}" class="btn btn-primary"><i class="fas fa-plus me-1"></i>Nova notícia</a>
@endsection

@section('content')
<div class="alert alert-info small"><i class="fas fa-info-circle me-1"></i>As notícias publicadas aparecem em <strong>Comunicação › Notícias</strong> e, as que estiverem em destaque, na secção de notícias da homepage. Publique apenas factos confirmados.</div>
@include('admin.partials.state-tabs', ['route' => 'admin.news.index', 'tabs' => ['' => 'Todas', 'published' => 'Publicadas', 'draft' => 'Rascunhos', 'destaque' => 'Na homepage']])
@php($trash = ($filters['estado'] ?? null) === 'lixo')
<div class="a-card">
    @if ($posts->isEmpty())
        <div class="a-empty"><i class="far fa-newspaper"></i>{{ $trash ? 'O lixo está vazio.' : 'Nenhuma notícia encontrada.' }}</div>
    @else
        <div class="table-responsive">
            <table class="table a-table a-table-responsive-stack">
                <thead><tr><th style="width:80px"></th><th>Notícia</th><th>Data</th><th>Estado</th><th class="text-end">Acções</th></tr></thead>
                <tbody>
                @foreach ($posts as $post)
                    @php($img = $post->primaryImage())
                    <tr>
                        <td>@if ($img)<img src="{{ $img->url('thumb') }}" alt="" class="a-thumb">@else<span class="a-thumb d-inline-block"></span>@endif</td>
                        <td data-label="Notícia">
                            @if ($trash)<span class="a-title">{{ $post->title }}</span>@else<a href="{{ route('admin.news.edit', $post) }}" class="a-title">{{ $post->title }}</a>@endif
                            <div class="small text-muted">{{ \Illuminate\Support\Str::limit($post->excerpt, 90) }}@if ($post->gallery_count) · {{ $post->gallery_count }} imagem(ns)@endif</div>
                        </td>
                        <td data-label="Data" class="small text-nowrap">
                            {{ $post->published_at?->format('d/m/Y') ?? '—' }}
                            @if ($post->published_at?->isFuture())<div class="text-muted">Agendada</div>@endif
                        </td>
                        <td data-label="Estado">
                            <x-admin.status :status="$post->status" />
                            @if ($post->is_featured)<span class="a-badge a-badge--featured"><i class="fas fa-star"></i>Homepage</span>@endif
                        </td>
                        <td>
                            <div class="a-actions">
                                @if ($trash)
                                    <form method="post" action="{{ route('admin.news.restore', $post->id) }}">@csrf @method('PATCH')
                                        <button class="btn btn-sm btn-outline-success" type="submit"><i class="fas fa-undo me-1"></i>Restaurar</button>
                                    </form>
                                @else
                                    @if ($post->isPublished())
                                        <a href="{{ $post->url() }}" class="btn btn-sm btn-light" target="_blank" aria-label="Ver no site"><i class="fas fa-external-link-alt"></i></a>
                                    @endif
                                    <form method="post" action="{{ route('admin.news.toggle', $post) }}">@csrf @method('PATCH')
                                        <input type="hidden" name="action" value="{{ $post->status === \App\Enums\PublishStatus::Published ? 'unpublish' : 'publish' }}">
                                        <button class="btn btn-sm btn-light" type="submit">{{ $post->status === \App\Enums\PublishStatus::Published ? 'Despublicar' : 'Publicar' }}</button>
                                    </form>
                                    <a href="{{ route('admin.news.edit', $post) }}" class="btn btn-sm btn-outline-primary" aria-label="Editar"><i class="fas fa-pen"></i></a>
                                    <x-admin.delete :action="route('admin.news.destroy', $post)" confirm="Enviar a notícia «{{ $post->title }}» para o lixo?" />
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
<div class="mt-3">{{ $posts->links() }}</div>
@endsection
