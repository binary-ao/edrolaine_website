@extends('admin.layouts.app')

@php
    $editing = $role->exists;
    $checked = old('permissions', $editing ? $role->permissionKeys() : []);
@endphp
@section('title', $editing ? 'Editar perfil' : 'Novo perfil')
@section('breadcrumbs')<li><a href="{{ route('admin.roles.index') }}">Perfis e permissões</a></li><li>{{ $editing ? $role->name : 'Novo' }}</li>@endsection

@section('content')
<form method="post" action="{{ $editing ? route('admin.roles.update', $role) : route('admin.roles.store') }}" novalidate>
    @csrf
    @if ($editing) @method('PUT') @endif
    <div class="a-card" style="max-width:900px">
        <div class="a-card__body">
            <div class="row">
                <div class="col-md-5"><x-admin.input name="name" label="Nome do perfil" :value="$role->name" required maxlength="80" /></div>
                <div class="col-md-7"><x-admin.input name="description" label="Descrição" :value="$role->description" maxlength="255" /></div>
            </div>
            @foreach ($groups as $group => $permissions)
                <div class="a-perm-group">
                    <div class="a-section-title">{{ $group }}</div>
                    <div class="row">
                        @foreach ($permissions as $permission)
                            <div class="col-md-6">
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" name="permissions[]" value="{{ $permission->key }}" id="p-{{ $permission->id }}" @checked(in_array($permission->key, $checked, true))>
                                    <label class="form-check-label" for="p-{{ $permission->id }}">{{ $permission->label }}</label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
            <button type="submit" class="btn btn-primary mt-2"><i class="far fa-save me-1"></i>Guardar</button>
            <a href="{{ route('admin.roles.index') }}" class="btn btn-light mt-2">Cancelar</a>
        </div>
    </div>
</form>
@endsection
