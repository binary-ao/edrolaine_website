@extends('admin.layouts.app')

@php($editing = $link->exists)
@section('title', $editing ? 'Editar rede social' : 'Nova rede social')
@section('breadcrumbs')<li><a href="{{ route('admin.social.index') }}">Redes sociais</a></li><li>{{ $editing ? 'Editar' : 'Nova' }}</li>@endsection

@section('content')
<div class="a-card" style="max-width:760px">
    <div class="a-card__body">
        <form method="post" action="{{ $editing ? route('admin.social.update', $link) : route('admin.social.store') }}" novalidate>
            @csrf
            @if ($editing) @method('PUT') @endif
            <div class="row">
                <div class="col-md-6"><x-admin.select name="network" label="Rede" :options="\App\Models\SocialLink::networkOptions()" :value="$link->network" required /></div>
                <div class="col-md-6"><x-admin.input name="label" label="Nome a mostrar (opcional)" :value="$link->label" maxlength="60" /></div>
            </div>
            <x-admin.input name="url" label="Endereço da página" type="url" :value="$link->url" required placeholder="https://" help="Endereço completo, começado por https://." />
            <div class="row">
                <div class="col-md-4"><x-admin.input name="sort_order" label="Ordem" type="number" :value="$link->sort_order ?? 0" min="0" /></div>
                <div class="col-md-8 pt-md-4"><x-admin.switch name="is_active" label="Activa" :checked="$link->is_active" /></div>
            </div>
            <button type="submit" class="btn btn-primary"><i class="far fa-save me-1"></i>Guardar</button>
            <a href="{{ route('admin.social.index') }}" class="btn btn-light">Cancelar</a>
        </form>
    </div>
</div>
@endsection
