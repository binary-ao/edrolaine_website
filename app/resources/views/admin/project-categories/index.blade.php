@extends('admin.layouts.app')

@section('title', 'Categorias de projectos')
@section('breadcrumbs')<li><a href="{{ route('admin.projects.index') }}">Projectos</a></li><li>Categorias</li>@endsection
@section('actions')
    <a href="{{ route('admin.project-categories.create') }}" class="btn btn-primary"><i class="fas fa-plus me-1"></i>Nova categoria</a>
@endsection

@section('content')
<div class="a-card">
    @if ($categories->isEmpty())
        <div class="a-empty"><i class="fas fa-folder-open"></i>Nenhuma categoria.</div>
    @else
        <table class="table a-table a-table-responsive-stack">
            <thead><tr><th>Categoria</th><th>Projectos</th><th class="text-end">Acções</th></tr></thead>
            <tbody>
            @foreach ($categories as $category)
                <tr>
                    <td data-label="Categoria"><a href="{{ route('admin.project-categories.edit', $category) }}" class="a-title">{{ $category->name }}</a>
                        @if ($category->description)<div class="small text-muted">{{ \Illuminate\Support\Str::limit($category->description, 100) }}</div>@endif</td>
                    <td data-label="Projectos"><a href="{{ route('admin.projects.index', ['categoria' => $category->id]) }}">{{ $category->projects_count }}</a></td>
                    <td><div class="a-actions">
                        <a href="{{ route('admin.project-categories.edit', $category) }}" class="btn btn-sm btn-outline-primary" aria-label="Editar"><i class="fas fa-pen"></i></a>
                        <x-admin.delete :action="route('admin.project-categories.destroy', $category)" confirm="Eliminar a categoria «{{ $category->name }}»?" />
                    </div></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
