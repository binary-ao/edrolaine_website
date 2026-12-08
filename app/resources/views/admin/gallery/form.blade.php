@extends('admin.layouts.app')

@php($editing = $album->exists)
@section('title', $editing ? 'Editar álbum' : 'Novo álbum')
@section('breadcrumbs')<li><a href="{{ route('admin.gallery.index') }}">Galeria</a></li><li>{{ $editing ? \Illuminate\Support\Str::limit($album->title, 40) : 'Novo' }}</li>@endsection
@section('actions')
    @if ($editing && $album->isPublished())
        <a href="{{ $album->url() }}" target="_blank" class="btn btn-light"><i class="fas fa-external-link-alt me-1"></i>Ver no site</a>
    @endif
@endsection

@section('content')
<form method="post" action="{{ $editing ? route('admin.gallery.update', $album) : route('admin.gallery.store') }}" novalidate>
    @csrf
    @if ($editing) @method('PUT') @endif
    <input type="hidden" name="status" value="{{ $album->status?->value ?? 'draft' }}">

    <div class="a-form-grid">
        <div>
            <div class="a-card">
                <div class="a-card__body">
                    <x-admin.input name="title" label="Título do álbum" :value="$album->title" required maxlength="200" />
                    <x-admin.input name="slug" label="Endereço (slug)" :value="$album->slug" data-slug-from="title" help="Parte final do URL: /galeria/endereco." />
                    <x-admin.textarea name="description" label="Descrição" :value="$album->description" rows="3" maxlength="1000" counter />
                    <div class="row">
                        <div class="col-md-6"><x-admin.input name="event_date" label="Data" type="date" :value="$album->event_date?->format('Y-m-d')" /></div>
                        <div class="col-md-6"><x-admin.input name="location" label="Local" :value="$album->location" maxlength="200" /></div>
                    </div>
                </div>
            </div>
            @if ($editing)
                @include('admin.partials.gallery', ['owner' => $album, 'storeRoute' => 'admin.gallery.images.store', 'sortRoute' => 'admin.gallery.images.sort', 'destroyRoute' => 'admin.gallery.images.destroy'])
            @else
                <div class="alert alert-info small"><i class="fas fa-info-circle me-1"></i>Depois de guardar o álbum poderá carregar as fotografias.</div>
            @endif
            <x-admin.seo :model="$album" :url="url('/galeria/'.($album->slug ?: 'novo-album'))" />
        </div>

        <div class="a-sticky">
            <div class="a-card">
                <div class="a-card__head"><h2>Publicação</h2>@if ($editing)<x-admin.status :status="$album->status" />@endif</div>
                <div class="a-card__body">
                    <x-admin.input name="sort_order" label="Ordem" type="number" :value="$album->sort_order ?? 0" min="0" />
                    <div class="d-grid gap-2">
                        <button type="submit" name="action" value="publish" class="btn btn-primary"><i class="fas fa-globe me-1"></i>{{ $album->isPublished() ? 'Guardar (publicado)' : 'Publicar' }}</button>
                        <button type="submit" name="action" value="draft" class="btn btn-outline-secondary"><i class="far fa-save me-1"></i>{{ $album->isPublished() ? 'Despublicar (rascunho)' : 'Guardar rascunho' }}</button>
                    </div>
                    @if ($editing && $album->gallery->isEmpty())
                        <p class="small text-muted mt-2 mb-0"><i class="fas fa-info-circle me-1"></i>Um álbum sem fotografias não aparece no website.</p>
                    @endif
                </div>
            </div>
            <div class="a-card">
                <div class="a-card__head"><h2>Imagem</h2></div>
                <div class="a-card__body">
                    <x-admin.media name="cover_id" label="Imagem de capa" :media="$album->cover" folder="galeria" help="Vazio = usa a primeira fotografia do álbum." />
                </div>
            </div>
        </div>
    </div>
</form>

@if ($editing)
    <div class="d-flex justify-content-end mt-3">
        <x-admin.delete :action="route('admin.gallery.destroy', $album)" label="Enviar para o lixo" size="md" confirm="Enviar o álbum «{{ $album->title }}» para o lixo?" />
    </div>
@endif
@endsection
