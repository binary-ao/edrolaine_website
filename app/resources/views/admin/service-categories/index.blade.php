@extends('admin.layouts.app')

@section('title', 'Categorias de serviços')
@section('breadcrumbs')<li><a href="{{ route('admin.services.index') }}">Serviços</a></li><li>Categorias</li>@endsection
@section('actions')
    <a href="{{ route('admin.service-categories.create') }}" class="btn btn-primary"><i class="fas fa-plus me-1"></i>Nova categoria</a>
@endsection

@section('content')
<div class="alert alert-info small"><i class="fas fa-info-circle me-1"></i>As categorias de primeiro nível são as <strong>Áreas de actuação</strong> da homepage (até três) e os separadores do formulário de pedido de proposta.</div>
<div class="a-card">
    @if ($roots->isEmpty())
        <div class="a-empty"><i class="fas fa-folder-open"></i>Nenhuma categoria.</div>
    @else
        <table class="table a-table a-table-responsive-stack">
            <thead><tr><th>Categoria</th><th>Serviços</th><th>Estado</th><th class="text-end">Acções</th></tr></thead>
            <tbody>
            @foreach ($roots as $category)
                @foreach (collect([$category])->concat($children->get($category->id, collect())) as $row)
                    <tr>
                        <td data-label="Categoria">
                            @if ($row->parent_id)<span class="text-muted me-1">—</span>@endif
                            <a href="{{ route('admin.service-categories.edit', $row) }}" class="a-title">{{ $row->name }}</a>
                            @if ($row->description)<div class="small text-muted">{{ \Illuminate\Support\Str::limit($row->description, 100) }}</div>@endif
                        </td>
                        <td data-label="Serviços"><a href="{{ route('admin.services.index', ['categoria' => $row->id]) }}">{{ $row->services_count }}</a></td>
                        <td data-label="Estado"><x-admin.status :status="(bool) $row->is_published" /></td>
                        <td><div class="a-actions">
                            <a href="{{ route('admin.service-categories.edit', $row) }}" class="btn btn-sm btn-outline-primary" aria-label="Editar"><i class="fas fa-pen"></i></a>
                            <x-admin.delete :action="route('admin.service-categories.destroy', $row)" confirm="Eliminar a categoria «{{ $row->name }}»?" />
                        </div></td>
                    </tr>
                @endforeach
            @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
