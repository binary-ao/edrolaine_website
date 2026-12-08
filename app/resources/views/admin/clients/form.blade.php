@extends('admin.layouts.app')

@php($editing = $client->exists)
@section('title', $editing ? 'Editar cliente' : 'Novo cliente')
@section('breadcrumbs')<li><a href="{{ route('admin.clients.index') }}">Clientes</a></li><li>{{ $editing ? \Illuminate\Support\Str::limit($client->name, 40) : 'Novo' }}</li>@endsection

@section('content')
<form method="post" action="{{ $editing ? route('admin.clients.update', $client) : route('admin.clients.store') }}" novalidate>
    @csrf
    @if ($editing) @method('PUT') @endif
    <div class="a-form-grid">
        <div class="a-card">
            <div class="a-card__body">
                <div class="row">
                    <div class="col-md-9"><x-admin.input name="name" label="Nome da instituição" :value="$client->name" required maxlength="200" /></div>
                    <div class="col-md-3"><x-admin.input name="acronym" label="Sigla" :value="$client->acronym" maxlength="30" /></div>
                    <div class="col-md-6"><x-admin.input name="location" label="Local (província / cidade)" :value="$client->location" maxlength="120" /></div>
                    <div class="col-md-6"><x-admin.input name="sector" label="Sector" :value="$client->sector" maxlength="120" help="Ex.: Ensino superior, Administração pública." /></div>
                </div>
                <x-admin.textarea name="description" label="Descrição (opcional)" :value="$client->description" rows="3" maxlength="500" counter />
                <x-admin.input name="website" label="Website (opcional)" type="url" :value="$client->website" placeholder="https://" />
            </div>
        </div>
        <div class="a-sticky">
            <div class="a-card">
                <div class="a-card__head"><h2>Publicação</h2></div>
                <div class="a-card__body">
                    <x-admin.switch name="is_published" label="Publicado (página Clientes)" :checked="$client->is_published" />
                    <x-admin.switch name="is_featured" label="Mostrar na faixa da homepage" :checked="$client->is_featured" />
                    <x-admin.input name="sort_order" label="Ordem" type="number" :value="$client->sort_order ?? 0" min="0" />
                    <button type="submit" class="btn btn-primary w-100"><i class="far fa-save me-1"></i>Guardar</button>
                </div>
            </div>
            <div class="a-card">
                <div class="a-card__head"><h2>Logótipo</h2></div>
                <div class="a-card__body">
                    <x-admin.media name="logo_id" label="Logótipo oficial (opcional)" :media="$client->logo" folder="clientes-parceiros" help="Só com autorização. Sem logótipo, o nome aparece em texto." />
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
