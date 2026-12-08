@extends('admin.layouts.app')

@section('title', 'Menus')
@section('breadcrumbs')<li>Menus</li><li>{{ $menu->name }}</li>@endsection
@section('actions')
    <a href="{{ route('home') }}" target="_blank" class="btn btn-light"><i class="fas fa-external-link-alt me-1"></i>Ver website</a>
@endsection

@section('content')
<nav class="a-tabs" aria-label="Menus">
    @foreach ($menus as $m)
        <a href="{{ route('admin.menus.edit', $m) }}" class="{{ $m->id === $menu->id ? 'active' : '' }}">{{ $m->name }}</a>
    @endforeach
</nav>

<div class="a-form-grid">
    <div class="a-card">
        <div class="a-card__head"><h2>Ligações do menu</h2><span class="small text-muted">Arraste para ordenar</span></div>
        <div class="a-card__body">
            @if ($menu->tree->isEmpty())
                <div class="a-empty py-3"><i class="fas fa-bars"></i>O menu está vazio.</div>
            @else
                <div data-sortable-url="{{ route('admin.menus.sort', $menu) }}">
                    @foreach ($menu->tree as $item)
                        <div class="a-menu-item" data-id="{{ $item->id }}">
                            <div class="a-menu-item__body">
                                <i class="fas fa-grip-vertical a-drag a-menu-item__handle"></i>
                                <div class="flex-grow-1">
                                    <strong>{{ $item->label }}</strong> @unless ($item->is_active)<span class="a-badge a-badge--draft">Oculto</span>@endunless
                                    <div class="small text-muted">{{ $item->targetLabel() }}@if ($item->open_in_new_tab) · nova janela @endif</div>
                                </div>
                                <div class="a-actions">
                                    <a href="{{ route('admin.menus.edit', [$menu, 'item' => $item->id]) }}#form" class="btn btn-sm btn-outline-primary" aria-label="Editar"><i class="fas fa-pen"></i></a>
                                    <x-admin.delete :action="route('admin.menus.items.destroy', [$menu, $item])" confirm="Remover «{{ $item->label }}» do menu{{ $item->children->isNotEmpty() ? ' (e os respectivos submenus)' : '' }}?" />
                                </div>
                            </div>
                            @if ($item->children->isNotEmpty())
                                <div class="a-tree-child" data-sortable-url="{{ route('admin.menus.sort', $menu) }}">
                                    @foreach ($item->children as $child)
                                        <div class="a-menu-item" data-id="{{ $child->id }}">
                                            <div class="a-menu-item__body">
                                                <i class="fas fa-grip-vertical a-drag a-menu-item__handle"></i>
                                                <div class="flex-grow-1">
                                                    {{ $child->label }} @unless ($child->is_active)<span class="a-badge a-badge--draft">Oculto</span>@endunless
                                                    <div class="small text-muted">{{ $child->targetLabel() }}</div>
                                                </div>
                                                <div class="a-actions">
                                                    <a href="{{ route('admin.menus.edit', [$menu, 'item' => $child->id]) }}#form" class="btn btn-sm btn-outline-primary" aria-label="Editar"><i class="fas fa-pen"></i></a>
                                                    <x-admin.delete :action="route('admin.menus.items.destroy', [$menu, $child])" confirm="Remover «{{ $child->label }}» do menu?" />
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <div class="a-sticky" id="form">
        @php($i = $editing ?? new \App\Models\MenuItem(['type' => 'route', 'is_active' => true]))
        <div class="a-card">
            <div class="a-card__head"><h2>{{ $editing ? 'Editar ligação' : 'Adicionar ligação' }}</h2></div>
            <div class="a-card__body">
                <form method="post" action="{{ $editing ? route('admin.menus.items.update', [$menu, $editing]) : route('admin.menus.items.store', $menu) }}" novalidate>
                    @csrf
                    @if ($editing) @method('PUT') @endif
                    <x-admin.input name="label" label="Texto" :value="$i->label" required maxlength="80" />
                    <x-admin.select name="type" label="Destino" :options="['route' => 'Página fixa do website', 'page' => 'Página do CMS', 'service' => 'Serviço', 'url' => 'Endereço (URL)']" :value="$i->type" id="menu-type" />
                    <div data-menu-target="route"><x-admin.select name="route_name" label="Página fixa" :options="\App\Models\MenuItem::ROUTES" :value="$i->route_name" placeholder="— Escolha —" /></div>
                    <div data-menu-target="page"><x-admin.select name="page_id" label="Página" :options="$pages" :value="$i->page_id" placeholder="— Escolha —" /></div>
                    <div data-menu-target="service"><x-admin.select name="service_id" label="Serviço" :options="$services" :value="$i->service_id" placeholder="— Escolha —" /></div>
                    <div data-menu-target="url"><x-admin.input name="url" label="Endereço" :value="$i->url" placeholder="/caminho ou https://…" /></div>
                    <x-admin.select name="parent_id" label="Dentro de (submenu)" :options="collect($parents)->except($editing?->id)->all()" :value="$i->parent_id" placeholder="— Nível principal —" />
                    <x-admin.switch name="open_in_new_tab" label="Abrir numa nova janela" :checked="$i->open_in_new_tab" />
                    <x-admin.switch name="is_active" label="Visível" :checked="$i->is_active" />
                    <button type="submit" class="btn btn-primary"><i class="far fa-save me-1"></i>{{ $editing ? 'Guardar' : 'Adicionar' }}</button>
                    @if ($editing)<a href="{{ route('admin.menus.edit', $menu) }}" class="btn btn-light">Cancelar</a>@endif
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    var select = document.getElementById('menu-type');
    if (!select) { return; }
    var update = function () {
        document.querySelectorAll('[data-menu-target]').forEach(function (el) { el.classList.toggle('d-none', el.dataset.menuTarget !== select.value); });
    };
    select.addEventListener('change', update);
    update();
})();
</script>
@endpush
