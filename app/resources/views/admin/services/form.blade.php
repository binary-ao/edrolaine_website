@extends('admin.layouts.app')

@php($editing = $service->exists)
@section('title', $editing ? 'Editar serviço' : 'Novo serviço')
@section('breadcrumbs')<li><a href="{{ route('admin.services.index') }}">Serviços</a></li><li>{{ $editing ? \Illuminate\Support\Str::limit($service->title, 40) : 'Novo' }}</li>@endsection
@section('actions')
    @if ($editing && $service->isPublished())
        <a href="{{ route('services.show', $service->slug) }}" target="_blank" class="btn btn-light"><i class="fas fa-external-link-alt me-1"></i>Ver no site</a>
    @endif
@endsection

@section('content')
<form method="post" action="{{ $editing ? route('admin.services.update', $service) : route('admin.services.store') }}" novalidate>
    @csrf
    @if ($editing) @method('PUT') @endif
    <input type="hidden" name="status" value="{{ $service->status?->value ?? 'draft' }}">

    <div class="a-form-grid">
        <div>
            <div class="a-card">
                <div class="a-card__body">
                    <x-admin.input name="title" label="Nome do serviço" :value="$service->title" required maxlength="200" />
                    <x-admin.input name="slug" label="Endereço (slug)" :value="$service->slug" data-slug-from="title" help="Parte final do URL: /servicos/endereco. Vazio = gerado a partir do nome." />
                    <x-admin.textarea name="excerpt" label="Resumo" :value="$service->excerpt" rows="2" maxlength="500" counter help="Usado nos cartões de serviço, na pesquisa e na descrição SEO." />
                    <x-admin.editor name="body" label="Descrição detalhada" :value="$service->body" />
                    <x-admin.textarea name="items" label="Produtos e actividades" :value="$service->items" rows="6" help="Um item por linha. Aparecem como lista de verificação na página do serviço." />
                </div>
            </div>
            @if ($editing)
                @include('admin.partials.gallery', ['owner' => $service, 'storeRoute' => 'admin.services.images.store', 'sortRoute' => 'admin.services.images.sort', 'destroyRoute' => 'admin.services.images.destroy'])
            @else
                <div class="alert alert-info small"><i class="fas fa-info-circle me-1"></i>Depois de guardar o serviço poderá adicionar imagens à galeria.</div>
            @endif
            <x-admin.seo :model="$service" :url="url('/servicos/'.($service->slug ?: 'novo-servico'))" />
        </div>

        <div class="a-sticky">
            <div class="a-card">
                <div class="a-card__head"><h2>Publicação</h2>@if ($editing)<x-admin.status :status="$service->status" />@endif</div>
                <div class="a-card__body">
                    <x-admin.switch name="is_featured" label="Mostrar na homepage" :checked="$service->is_featured" />
                    <x-admin.input name="sort_order" label="Ordem" type="number" :value="$service->sort_order ?? 0" min="0" />
                    <div class="d-grid gap-2">
                        <button type="submit" name="action" value="publish" class="btn btn-primary"><i class="fas fa-globe me-1"></i>{{ $service->isPublished() ? 'Guardar (publicado)' : 'Publicar' }}</button>
                        <button type="submit" name="action" value="draft" class="btn btn-outline-secondary"><i class="far fa-save me-1"></i>{{ $service->isPublished() ? 'Despublicar (rascunho)' : 'Guardar rascunho' }}</button>
                    </div>
                </div>
            </div>
            <div class="a-card">
                <div class="a-card__head"><h2>Apresentação</h2></div>
                <div class="a-card__body">
                    <x-admin.select name="category_id" label="Categoria" :options="$categories" :value="$service->category_id" placeholder="— Sem categoria —" />
                    <x-admin.media name="image_id" label="Imagem principal" :media="$service->image" folder="servicos" help="Usada no cabeçalho e nos cartões. Recomendado: 1200×800 px." />
                    <x-admin.input name="icon" label="Ícone" :value="$service->icon" placeholder="fa-light fa-truck-fast" help="Classe Font Awesome (ex.: fa-light fa-box-archive)." />
                </div>
            </div>
        </div>
    </div>
</form>

@if ($editing)
    <div class="d-flex justify-content-end mt-3">
        <x-admin.delete :action="route('admin.services.destroy', $service)" label="Enviar para o lixo" size="md" confirm="Enviar o serviço «{{ $service->title }}» para o lixo?" />
    </div>
@endif
@endsection
