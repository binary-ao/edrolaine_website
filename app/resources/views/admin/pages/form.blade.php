@extends('admin.layouts.app')

@php($editing = $page->exists)
@section('title', $editing ? 'Editar página' : 'Nova página')
@section('breadcrumbs')<li><a href="{{ route('admin.pages.index') }}">Páginas</a></li><li>{{ $editing ? \Illuminate\Support\Str::limit($page->title, 40) : 'Nova' }}</li>@endsection
@section('actions')
    @if ($editing && $page->is_published)
        <a href="{{ $page->url() }}" target="_blank" class="btn btn-light"><i class="fas fa-external-link-alt me-1"></i>Ver no site</a>
    @endif
@endsection

@section('content')
<form method="post" action="{{ $editing ? route('admin.pages.update', $page) : route('admin.pages.store') }}" novalidate>
    @csrf
    @if ($editing) @method('PUT') @endif
    <div class="a-form-grid">
        <div>
            <div class="a-card">
                <div class="a-card__body">
                    <x-admin.input name="title" label="Título" :value="$page->title" required maxlength="200" help="Aparece no cabeçalho da página." />
                    @if ($page->is_system)
                        <div class="mb-3"><span class="form-label d-block">Endereço</span><code>{{ parse_url($page->url(), PHP_URL_PATH) }}</code> <span class="small text-muted">(fixo — página de sistema)</span></div>
                    @else
                        <x-admin.input name="slug" label="Endereço (slug)" :value="$page->slug" data-slug-from="title" help="O endereço será /p/endereco." />
                    @endif
                    <x-admin.input name="subtitle" label="Subtítulo / descrição curta" :value="$page->subtitle" maxlength="255" help="Usado como descrição SEO quando a meta description está vazia." />
                    <x-admin.textarea name="excerpt" label="Introdução" :value="$page->excerpt" rows="3" maxlength="600" counter help="Texto curto mostrado no topo do conteúdo (páginas de serviços, projectos, clientes, parceiros, contactos e proposta)." />
                    <x-admin.editor name="body" label="Conteúdo" :value="$page->body" :help="$page->is_system ? 'Opcional. Nas páginas de sistema aparece depois da introdução.' : null" />
                </div>
            </div>
            <x-admin.seo :model="$page" :url="$editing ? $page->url() : url('/p/nova-pagina')" title-source="title" desc-source="subtitle" />
        </div>
        <div class="a-sticky">
            <div class="a-card">
                <div class="a-card__head"><h2>Publicação</h2></div>
                <div class="a-card__body">
                    <x-admin.switch name="is_published" label="Publicada" :checked="$page->is_published" />
                    <button type="submit" class="btn btn-primary w-100"><i class="far fa-save me-1"></i>Guardar</button>
                </div>
            </div>
            <div class="a-card">
                <div class="a-card__head"><h2>Imagem de cabeçalho</h2></div>
                <div class="a-card__body">
                    <x-admin.media name="image_id" label="Imagem" :media="$page->image" folder="institucional" help="Fundo do cabeçalho da página. Recomendado: 1920×450 px." />
                </div>
            </div>
        </div>
    </div>
</form>
@if ($editing && ! $page->is_system)
    <div class="d-flex justify-content-end mt-3">
        <x-admin.delete :action="route('admin.pages.destroy', $page)" label="Eliminar página" size="md" confirm="Eliminar a página «{{ $page->title }}»?" />
    </div>
@endif
@endsection
