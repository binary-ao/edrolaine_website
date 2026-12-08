@extends('admin.layouts.app')

@php($editing = $category->exists)
@section('title', $editing ? 'Editar categoria' : 'Nova categoria')
@section('breadcrumbs')<li><a href="{{ route('admin.services.index') }}">Serviços</a></li><li><a href="{{ route('admin.service-categories.index') }}">Categorias</a></li><li>{{ $editing ? $category->name : 'Nova' }}</li>@endsection

@section('content')
<div class="a-card" style="max-width:760px">
    <div class="a-card__body">
        <form method="post" action="{{ $editing ? route('admin.service-categories.update', $category) : route('admin.service-categories.store') }}" novalidate>
            @csrf
            @if ($editing) @method('PUT') @endif
            <x-admin.input name="name" label="Nome" :value="$category->name" required maxlength="150" />
            <x-admin.input name="slug" label="Endereço (slug)" :value="$category->slug" data-slug-from="name" help="Usado como âncora na página Serviços (/servicos#endereco)." />
            <x-admin.select name="parent_id" label="Categoria superior" :options="$parents" :value="$category->parent_id" placeholder="— Nenhuma (primeiro nível) —" />
            <x-admin.textarea name="description" label="Descrição" :value="$category->description" rows="3" maxlength="500" counter help="Aparece no cartão da área de actuação na homepage." />
            <div class="row">
                <div class="col-md-4"><x-admin.input name="sort_order" label="Ordem" type="number" :value="$category->sort_order ?? 0" min="0" /></div>
                <div class="col-md-8 pt-md-4"><x-admin.switch name="is_published" label="Publicada" :checked="$category->is_published" /></div>
            </div>
            <button type="submit" class="btn btn-primary"><i class="far fa-save me-1"></i>Guardar</button>
            <a href="{{ route('admin.service-categories.index') }}" class="btn btn-light">Cancelar</a>
        </form>
    </div>
</div>
@endsection
