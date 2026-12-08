@extends('admin.layouts.app')

@section('title', 'Perfis e permissões')
@section('breadcrumbs')<li>Perfis e permissões</li>@endsection
@section('actions')
    <a href="{{ route('admin.roles.create') }}" class="btn btn-primary"><i class="fas fa-plus me-1"></i>Novo perfil</a>
@endsection

@section('content')
<div class="a-card">
    <table class="table a-table a-table-responsive-stack">
        <thead><tr><th>Perfil</th><th>Permissões</th><th>Utilizadores</th><th class="text-end">Acções</th></tr></thead>
        <tbody>
        @foreach ($roles as $role)
            <tr>
                <td data-label="Perfil"><span class="a-title">{{ $role->name }}</span>@if ($role->is_system) <span class="a-badge a-badge--info">Sistema</span>@endif
                    @if ($role->description)<div class="small text-muted">{{ $role->description }}</div>@endif</td>
                <td data-label="Permissões">{{ $role->isSuperAdmin() ? 'Todas' : $role->permissions_count }}</td>
                <td data-label="Utilizadores">{{ $role->users_count }}</td>
                <td><div class="a-actions">
                    @if ($role->isSuperAdmin())
                        <span class="small text-muted">Acesso total (não editável)</span>
                    @else
                        <a href="{{ route('admin.roles.edit', $role) }}" class="btn btn-sm btn-outline-primary" aria-label="Editar"><i class="fas fa-pen"></i></a>
                        @unless ($role->is_system)
                            <x-admin.delete :action="route('admin.roles.destroy', $role)" confirm="Eliminar o perfil «{{ $role->name }}»?" />
                        @endunless
                    @endif
                </div></td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
