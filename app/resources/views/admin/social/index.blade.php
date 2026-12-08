@extends('admin.layouts.app')

@section('title', 'Redes sociais')
@section('breadcrumbs')<li>Redes sociais</li>@endsection
@section('actions')
    <a href="{{ route('admin.social.create') }}" class="btn btn-primary"><i class="fas fa-plus me-1"></i>Adicionar rede</a>
@endsection

@section('content')
<div class="alert alert-info small"><i class="fas fa-info-circle me-1"></i>Só as redes activas aparecem no cabeçalho, no rodapé e na página de contactos. Não publique páginas pessoais.</div>
<div class="a-card">
    @if ($links->isEmpty())
        <div class="a-empty"><i class="fas fa-share-nodes"></i>Nenhuma rede social configurada. O website não mostra ícones de redes sociais enquanto a lista estiver vazia.</div>
    @else
        <table class="table a-table a-table-responsive-stack">
            <thead><tr><th style="width:30px"></th><th>Rede</th><th>Endereço</th><th>Estado</th><th class="text-end">Acções</th></tr></thead>
            <tbody data-sortable-url="{{ route('admin.social.sort') }}">
            @foreach ($links as $link)
                <tr data-id="{{ $link->id }}">
                    <td><i class="fas fa-grip-vertical a-drag"></i></td>
                    <td data-label="Rede"><i class="{{ $link->icon() }} me-2"></i><a href="{{ route('admin.social.edit', $link) }}" class="a-title">{{ $link->label ?: (\App\Models\SocialLink::NETWORKS[$link->network][0] ?? $link->network) }}</a></td>
                    <td data-label="Endereço" class="small"><a href="{{ $link->url }}" target="_blank" rel="noopener">{{ \Illuminate\Support\Str::limit($link->url, 60) }}</a></td>
                    <td data-label="Estado"><x-admin.status :status="(bool) $link->is_active" /></td>
                    <td><div class="a-actions">
                        <a href="{{ route('admin.social.edit', $link) }}" class="btn btn-sm btn-outline-primary" aria-label="Editar"><i class="fas fa-pen"></i></a>
                        <x-admin.delete :action="route('admin.social.destroy', $link)" confirm="Remover esta rede social?" />
                    </div></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
