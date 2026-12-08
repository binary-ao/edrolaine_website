@extends('admin.layouts.app')

@section('title', 'Páginas')
@section('breadcrumbs')<li>Páginas</li>@endsection
@section('actions')
    <a href="{{ route('admin.pages.create') }}" class="btn btn-primary"><i class="fas fa-plus me-1"></i>Nova página</a>
@endsection

@section('content')
<div class="alert alert-info small"><i class="fas fa-info-circle me-1"></i>As <strong>páginas de sistema</strong> correspondem a páginas fixas do website (Sobre nós, Serviços, Contactos…): aqui define o título, a imagem de cabeçalho, a introdução e o SEO. As restantes são páginas livres (ex.: Política de Privacidade).</div>
<div class="a-card">
    <div class="table-responsive">
        <table class="table a-table a-table-responsive-stack">
            <thead><tr><th style="width:80px"></th><th>Página</th><th>Endereço</th><th>Estado</th><th class="text-end">Acções</th></tr></thead>
            <tbody>
            @foreach ($pages as $page)
                <tr>
                    <td>@if ($page->image)<img src="{{ $page->image->url('thumb') }}" alt="" class="a-thumb">@else<span class="a-thumb d-inline-block"></span>@endif</td>
                    <td data-label="Página">
                        <a href="{{ route('admin.pages.edit', $page) }}" class="a-title">{{ $page->title }}</a>
                        @if ($page->is_system)<span class="a-badge a-badge--info ms-1">Sistema</span>@endif
                        @if ($page->subtitle)<div class="small text-muted">{{ \Illuminate\Support\Str::limit($page->subtitle, 90) }}</div>@endif
                    </td>
                    <td data-label="Endereço" class="small text-muted">{{ parse_url($page->url(), PHP_URL_PATH) ?: '/' }}</td>
                    <td data-label="Estado"><x-admin.status :status="(bool) $page->is_published" /></td>
                    <td><div class="a-actions">
                        @if ($page->is_published)<a href="{{ $page->url() }}" class="btn btn-sm btn-light" target="_blank" aria-label="Ver no site"><i class="fas fa-external-link-alt"></i></a>@endif
                        <a href="{{ route('admin.pages.edit', $page) }}" class="btn btn-sm btn-outline-primary" aria-label="Editar"><i class="fas fa-pen"></i></a>
                        @unless ($page->is_system)
                            <x-admin.delete :action="route('admin.pages.destroy', $page)" confirm="Eliminar a página «{{ $page->title }}»? As ligações dos menus para esta página deixam de funcionar." />
                        @endunless
                    </div></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
