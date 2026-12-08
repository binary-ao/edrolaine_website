@extends('admin.layouts.app')

@section('title', 'Conteúdos institucionais')
@section('breadcrumbs')<li>Conteúdos institucionais</li>@endsection
@section('actions')
    <a href="{{ route('admin.blocks.create', ['grupo' => $group->value]) }}" class="btn btn-primary"><i class="fas fa-plus me-1"></i>Adicionar a «{{ $group->label() }}»</a>
@endsection

@section('content')
<nav class="a-tabs" aria-label="Grupos de conteúdos">
    @foreach (\App\Enums\BlockGroup::cases() as $g)
        <a href="{{ route('admin.blocks.index', ['grupo' => $g->value]) }}" class="{{ $g === $group ? 'active' : '' }}">{{ $g->label() }} <span class="text-muted small">({{ $counts[$g->value] ?? 0 }})</span></a>
    @endforeach
</nav>

<div class="alert alert-info small"><i class="fas fa-info-circle me-1"></i>{{ $group->help() }}</div>

<div class="a-card">
    @if ($blocks->isEmpty())
        <div class="a-empty"><i class="fas fa-layer-group"></i>Ainda não há conteúdos neste grupo.</div>
    @else
        <table class="table a-table a-table-responsive-stack">
            <thead><tr><th style="width:30px"></th><th style="width:80px"></th><th>Conteúdo</th><th>Estado</th><th class="text-end">Acções</th></tr></thead>
            <tbody data-sortable-url="{{ route('admin.blocks.sort') }}">
            @foreach ($blocks as $block)
                <tr data-id="{{ $block->id }}">
                    <td><i class="fas fa-grip-vertical a-drag" title="Arrastar para ordenar"></i></td>
                    <td>
                        @if ($block->media)<img src="{{ $block->media->url('thumb') }}" alt="" class="a-thumb" draggable="false">
                        @elseif ($block->icon)<span class="a-thumb d-inline-flex align-items-center justify-content-center"><i class="{{ $block->icon }} fa-lg"></i></span>
                        @elseif ($block->value)<span class="a-thumb d-inline-flex align-items-center justify-content-center fw-bold">{{ $block->value }}{{ $block->subtitle }}</span>
                        @else<span class="a-thumb d-inline-block"></span>@endif
                    </td>
                    <td data-label="Conteúdo">
                        <a href="{{ route('admin.blocks.edit', $block) }}" class="a-title">{{ $block->title }}</a>
                        <div class="small text-muted">{{ \Illuminate\Support\Str::limit(collect([$block->subtitle, $block->body])->filter()->implode(' · '), 110) }}</div>
                        @if ($block->notes)<div class="small text-warning-emphasis"><i class="fas fa-sticky-note me-1"></i>{{ $block->notes }}</div>@endif
                    </td>
                    <td data-label="Estado">
                        <x-admin.status :status="(bool) $block->is_published" />
                        @if ($block->is_example)<span class="a-badge a-badge--placeholder">Exemplo</span>@endif
                    </td>
                    <td><div class="a-actions">
                        <a href="{{ route('admin.blocks.edit', $block) }}" class="btn btn-sm btn-outline-primary" aria-label="Editar"><i class="fas fa-pen"></i></a>
                        <x-admin.delete :action="route('admin.blocks.destroy', $block)" confirm="Eliminar «{{ $block->title }}»?" />
                    </div></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif
</div>
<p class="small text-muted mt-2"><i class="fas fa-info-circle me-1"></i>Arraste as linhas para definir a ordem. A secção da homepage correspondente activa-se em <a href="{{ route('admin.homepage.edit') }}">Homepage</a>.</p>
@endsection
