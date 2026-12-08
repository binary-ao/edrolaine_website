@extends('admin.layouts.app')

@php($editing = $category->exists)
@section('title', $editing ? 'Editar categoria' : 'Nova categoria')
@section('breadcrumbs')<li><a href="{{ route('admin.projects.index') }}">Projectos</a></li><li><a href="{{ route('admin.project-categories.index') }}">Categorias</a></li><li>{{ $editing ? $category->name : 'Nova' }}</li>@endsection

@section('content')
<div class="a-card" style="max-width:760px">
    <div class="a-card__body">
        <form method="post" action="{{ $editing ? route('admin.project-categories.update', $category) : route('admin.project-categories.store') }}" novalidate>
            @csrf
            @if ($editing) @method('PUT') @endif
            <x-admin.input name="name" label="Nome" :value="$category->name" required maxlength="150" />
            <x-admin.input name="slug" label="Endereço (slug)" :value="$category->slug" data-slug-from="name" help="Usado no filtro da página Projectos." />
            <x-admin.textarea name="description" label="Descrição" :value="$category->description" rows="3" maxlength="500" counter />
            <div style="max-width:200px"><x-admin.input name="sort_order" label="Ordem" type="number" :value="$category->sort_order ?? 0" min="0" /></div>
            <button type="submit" class="btn btn-primary"><i class="far fa-save me-1"></i>Guardar</button>
            <a href="{{ route('admin.project-categories.index') }}" class="btn btn-light">Cancelar</a>
        </form>
    </div>
</div>
@endsection
