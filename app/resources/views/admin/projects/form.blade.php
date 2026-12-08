@extends('admin.layouts.app')

@php($editing = $project->exists)
@section('title', $editing ? 'Editar projecto' : 'Novo projecto')
@section('breadcrumbs')<li><a href="{{ route('admin.projects.index') }}">Projectos</a></li><li>{{ $editing ? \Illuminate\Support\Str::limit($project->title, 40) : 'Novo' }}</li>@endsection
@section('actions')
    @if ($editing && $project->isPublished())
        <a href="{{ route('projects.show', $project->slug) }}" target="_blank" class="btn btn-light"><i class="fas fa-external-link-alt me-1"></i>Ver no site</a>
    @endif
@endsection

@section('content')
<form method="post" action="{{ $editing ? route('admin.projects.update', $project) : route('admin.projects.store') }}" novalidate>
    @csrf
    @if ($editing) @method('PUT') @endif
    <input type="hidden" name="status" value="{{ $project->status?->value ?? 'draft' }}">

    <div class="a-form-grid">
        <div>
            <div class="a-card">
                <div class="a-card__body">
                    <x-admin.input name="title" label="Título" :value="$project->title" required maxlength="200" />
                    <x-admin.input name="slug" label="Endereço (slug)" :value="$project->slug" data-slug-from="title" help="Parte final do URL: /projectos/endereco." />
                    <x-admin.textarea name="excerpt" label="Resumo" :value="$project->excerpt" rows="2" maxlength="500" counter />
                    <x-admin.editor name="description" label="Descrição" :value="$project->description" help="Âmbito, quantidades, prazos e resultado do trabalho." />
                </div>
            </div>
            <div class="a-card">
                <div class="a-card__head"><h2>Ficha do projecto</h2></div>
                <div class="a-card__body">
                    <div class="row">
                        <div class="col-md-6"><x-admin.input name="location" label="Local" :value="$project->location" maxlength="200" /></div>
                        <div class="col-md-6"><x-admin.input name="period_label" label="Período (texto livre)" :value="$project->period_label" maxlength="100" help="Ex.: 2.º trimestre de 2025. Vazio = usa as datas." /></div>
                        <div class="col-md-6"><x-admin.input name="started_at" label="Início" type="date" :value="$project->started_at?->format('Y-m-d')" /></div>
                        <div class="col-md-6"><x-admin.input name="finished_at" label="Conclusão" type="date" :value="$project->finished_at?->format('Y-m-d')" /></div>
                        <div class="col-md-6"><x-admin.input name="client_name" label="Cliente" :value="$project->client_name" maxlength="200" /></div>
                        <div class="col-md-6 pt-md-4"><x-admin.switch name="show_client" label="Mostrar o nome do cliente no site (com autorização)" :checked="$project->show_client" /></div>
                    </div>
                </div>
            </div>
            @if ($editing)
                @include('admin.partials.gallery', ['owner' => $project, 'storeRoute' => 'admin.projects.images.store', 'sortRoute' => 'admin.projects.images.sort', 'destroyRoute' => 'admin.projects.images.destroy'])
            @else
                <div class="alert alert-info small"><i class="fas fa-info-circle me-1"></i>Depois de guardar o projecto poderá adicionar imagens à galeria.</div>
            @endif
            <x-admin.seo :model="$project" :url="url('/projectos/'.($project->slug ?: 'novo-projecto'))" />
        </div>

        <div class="a-sticky">
            <div class="a-card">
                <div class="a-card__head"><h2>Publicação</h2>@if ($editing)<x-admin.status :status="$project->status" />@endif</div>
                <div class="a-card__body">
                    <x-admin.switch name="is_featured" label="Destacar (homepage)" :checked="$project->is_featured" />
                    <x-admin.switch name="is_illustrative" label="Imagens ilustrativas (não são do trabalho real)" :checked="$project->is_illustrative" />
                    <x-admin.input name="sort_order" label="Ordem" type="number" :value="$project->sort_order ?? 0" min="0" />
                    <div class="d-grid gap-2">
                        <button type="submit" name="action" value="publish" class="btn btn-primary"><i class="fas fa-globe me-1"></i>{{ $project->isPublished() ? 'Guardar (publicado)' : 'Publicar' }}</button>
                        <button type="submit" name="action" value="draft" class="btn btn-outline-secondary"><i class="far fa-save me-1"></i>{{ $project->isPublished() ? 'Despublicar (rascunho)' : 'Guardar rascunho' }}</button>
                    </div>
                </div>
            </div>
            <div class="a-card">
                <div class="a-card__head"><h2>Classificação</h2></div>
                <div class="a-card__body">
                    <x-admin.select name="category_id" label="Categoria" :options="$categories" :value="$project->category_id" placeholder="— Sem categoria —" />
                    <x-admin.select name="service_id" label="Serviço relacionado" :options="$services" :value="$project->service_id" placeholder="— Nenhum —" />
                    <x-admin.media name="cover_id" label="Imagem de capa" :media="$project->cover" folder="projectos" help="Vazio = usa a primeira imagem da galeria." />
                </div>
            </div>
        </div>
    </div>
</form>

@if ($editing)
    <div class="d-flex justify-content-end mt-3">
        <x-admin.delete :action="route('admin.projects.destroy', $project)" label="Enviar para o lixo" size="md" confirm="Enviar o projecto «{{ $project->title }}» para o lixo?" />
    </div>
@endif
@endsection
