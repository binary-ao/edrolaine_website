@extends('admin.layouts.app')

@php($editing = $partner->exists)
@section('title', $editing ? 'Editar parceiro' : 'Novo parceiro')
@section('breadcrumbs')<li><a href="{{ route('admin.partners.index') }}">Parceiros</a></li><li>{{ $editing ? \Illuminate\Support\Str::limit($partner->name, 40) : 'Novo' }}</li>@endsection

@section('content')
<form method="post" action="{{ $editing ? route('admin.partners.update', $partner) : route('admin.partners.store') }}" novalidate>
    @csrf
    @if ($editing) @method('PUT') @endif
    <div class="a-form-grid">
        <div class="a-card">
            <div class="a-card__body">
                <x-admin.input name="name" label="Nome" :value="$partner->name" required maxlength="200" />
                <x-admin.input name="collaboration_area" label="Área de colaboração" :value="$partner->collaboration_area" maxlength="150" help="Ex.: Equipamentos informáticos." />
                <x-admin.textarea name="description" label="Descrição (opcional)" :value="$partner->description" rows="3" maxlength="500" counter />
                <x-admin.input name="website" label="Website (opcional)" type="url" :value="$partner->website" placeholder="https://" />
            </div>
        </div>
        <div class="a-sticky">
            <div class="a-card">
                <div class="a-card__head"><h2>Publicação</h2></div>
                <div class="a-card__body">
                    <x-admin.switch name="is_published" label="Publicado (página Parceiros)" :checked="$partner->is_published" />
                    <x-admin.switch name="is_featured" label="Mostrar na faixa da homepage" :checked="$partner->is_featured" />
                    <x-admin.input name="sort_order" label="Ordem" type="number" :value="$partner->sort_order ?? 0" min="0" />
                    <button type="submit" class="btn btn-primary w-100"><i class="far fa-save me-1"></i>Guardar</button>
                </div>
            </div>
            <div class="a-card">
                <div class="a-card__head"><h2>Logótipo</h2></div>
                <div class="a-card__body">
                    <x-admin.media name="logo_id" label="Logótipo (opcional)" :media="$partner->logo" folder="clientes-parceiros" help="Sem logótipo, o nome aparece em texto." />
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
