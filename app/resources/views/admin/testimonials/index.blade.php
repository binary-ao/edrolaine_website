@extends('admin.layouts.app')

@section('title', 'Testemunhos')
@section('breadcrumbs')<li>Testemunhos</li>@endsection
@section('actions')
    <a href="{{ route('admin.testimonials.create') }}" class="btn btn-primary"><i class="fas fa-plus me-1"></i>Novo testemunho</a>
@endsection

@section('content')
<div class="alert alert-warning small"><i class="fas fa-exclamation-triangle me-1"></i>Um testemunho só aparece no website se estiver publicado <strong>e</strong> tiver autorização escrita do autor. Os testemunhos de exemplo servem apenas para pré-visualizar a secção: substitua-os ou elimine-os antes de a activar (Homepage › Testemunhos).</div>
<div class="a-card">
    @if ($testimonials->isEmpty())
        <div class="a-empty"><i class="fas fa-quote-left"></i>Nenhum testemunho.</div>
    @else
        <table class="table a-table a-table-responsive-stack">
            <thead><tr><th>Autor</th><th>Testemunho</th><th>Estado</th><th class="text-end">Acções</th></tr></thead>
            <tbody>
            @foreach ($testimonials as $t)
                <tr>
                    <td data-label="Autor"><a href="{{ route('admin.testimonials.edit', $t) }}" class="a-title">{{ $t->author_name }}</a>
                        <div class="small text-muted">{{ collect([$t->author_role, $t->organization])->filter()->implode(', ') }}</div></td>
                    <td data-label="Testemunho" class="small">{{ \Illuminate\Support\Str::limit($t->quote, 110) }}</td>
                    <td data-label="Estado">
                        <x-admin.status :status="(bool) $t->is_published" />
                        @if ($t->is_example)<span class="a-badge a-badge--placeholder">Exemplo</span>@endif
                        @if ($t->is_authorized)<span class="a-badge a-badge--published"><i class="fas fa-check"></i>Autorizado</span>@else<span class="a-badge a-badge--danger">Sem autorização</span>@endif
                    </td>
                    <td><div class="a-actions">
                        <a href="{{ route('admin.testimonials.edit', $t) }}" class="btn btn-sm btn-outline-primary" aria-label="Editar"><i class="fas fa-pen"></i></a>
                        <x-admin.delete :action="route('admin.testimonials.destroy', $t)" confirm="Eliminar o testemunho de {{ $t->author_name }}?" />
                    </div></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
