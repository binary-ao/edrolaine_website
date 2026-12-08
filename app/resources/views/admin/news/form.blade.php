@extends('admin.layouts.app')

@php($editing = $post->exists)
@php($published = $post->status === \App\Enums\PublishStatus::Published)
@section('title', $editing ? 'Editar notícia' : 'Nova notícia')
@section('breadcrumbs')<li><a href="{{ route('admin.news.index') }}">Notícias</a></li><li>{{ $editing ? \Illuminate\Support\Str::limit($post->title, 40) : 'Nova' }}</li>@endsection
@section('actions')
    @if ($editing && $post->isPublished())
        <a href="{{ $post->url() }}" target="_blank" class="btn btn-light"><i class="fas fa-external-link-alt me-1"></i>Ver no site</a>
    @endif
@endsection

@section('content')
<form method="post" action="{{ $editing ? route('admin.news.update', $post) : route('admin.news.store') }}" novalidate>
    @csrf
    @if ($editing) @method('PUT') @endif
    <input type="hidden" name="status" value="{{ $post->status?->value ?? 'draft' }}">

    <div class="a-form-grid">
        <div>
            <div class="a-card">
                <div class="a-card__body">
                    <x-admin.input name="title" label="Título" :value="$post->title" required maxlength="200" />
                    <x-admin.input name="slug" label="Endereço (slug)" :value="$post->slug" data-slug-from="title" help="Parte final do URL: /noticias/endereco." />
                    <x-admin.textarea name="excerpt" label="Resumo" :value="$post->excerpt" rows="2" maxlength="500" counter help="Aparece na lista de notícias e na homepage." />
                    <x-admin.editor name="body" label="Texto da notícia" :value="$post->body" />
                </div>
            </div>
            @if ($editing)
                @include('admin.partials.gallery', ['owner' => $post, 'storeRoute' => 'admin.news.images.store', 'sortRoute' => 'admin.news.images.sort', 'destroyRoute' => 'admin.news.images.destroy'])
            @else
                <div class="alert alert-info small"><i class="fas fa-info-circle me-1"></i>Depois de guardar a notícia poderá adicionar mais imagens.</div>
            @endif
            <x-admin.seo :model="$post" :url="url('/noticias/'.($post->slug ?: 'nova-noticia'))" />
        </div>

        <div class="a-sticky">
            <div class="a-card">
                <div class="a-card__head"><h2>Publicação</h2>@if ($editing)<x-admin.status :status="$post->status" />@endif</div>
                <div class="a-card__body">
                    <x-admin.input name="published_at" label="Data da notícia" type="date" :value="$post->published_at?->format('Y-m-d')" help="Vazio = data da primeira publicação. Uma data futura agenda a publicação." />
                    <x-admin.switch name="is_featured" label="Mostrar na homepage" :checked="$post->is_featured" />
                    <div class="d-grid gap-2">
                        <button type="submit" name="action" value="publish" class="btn btn-primary"><i class="fas fa-globe me-1"></i>{{ $published ? 'Guardar (publicada)' : 'Publicar' }}</button>
                        <button type="submit" name="action" value="draft" class="btn btn-outline-secondary"><i class="far fa-save me-1"></i>{{ $published ? 'Despublicar (rascunho)' : 'Guardar rascunho' }}</button>
                    </div>
                </div>
            </div>
            <div class="a-card">
                <div class="a-card__head"><h2>Imagem</h2></div>
                <div class="a-card__body">
                    <x-admin.media name="cover_id" label="Imagem de capa" :media="$post->cover" folder="noticias" help="Vazio = usa a primeira imagem da galeria da notícia." />
                </div>
            </div>
        </div>
    </div>
</form>

@if ($editing)
    <div class="d-flex justify-content-end mt-3">
        <x-admin.delete :action="route('admin.news.destroy', $post)" label="Enviar para o lixo" size="md" confirm="Enviar a notícia «{{ $post->title }}» para o lixo?" />
    </div>
@endif
@endsection
