{{-- Separadores de estado e pesquisa das listagens. Variáveis: $route, $filters, $tabs (valor => rótulo), $trashCount, $categories (opcional) --}}
@php($current = $filters['estado'] ?? '')
<div class="a-toolbar">
    <nav class="a-tabs mb-0" aria-label="Filtrar por estado">
        @foreach ($tabs as $key => $label)
            <a href="{{ route($route, array_filter(['estado' => $key, 'q' => $filters['q'] ?? null])) }}" class="{{ (string) $current === (string) $key ? 'active' : '' }}">{{ $label }}</a>
        @endforeach
        @if (($trashCount ?? 0) > 0)
            <a href="{{ route($route, ['estado' => 'lixo']) }}" class="{{ $current === 'lixo' ? 'active' : '' }}"><i class="far fa-trash-alt me-1"></i>Lixo ({{ $trashCount }})</a>
        @endif
    </nav>
    <form method="get" action="{{ route($route) }}" class="d-flex gap-2 flex-wrap" role="search">
        @if ($current)<input type="hidden" name="estado" value="{{ $current }}">@endif
        @if (! empty($categories))
            <label class="visually-hidden" for="f-categoria">Categoria</label>
            <select name="categoria" id="f-categoria" class="form-select form-select-sm" style="width:auto" onchange="this.form.submit()">
                <option value="">Todas as categorias</option>
                @foreach ($categories as $id => $name)
                    <option value="{{ $id }}" @selected((string) ($filters['categoria'] ?? '') === (string) $id)>{{ $name }}</option>
                @endforeach
            </select>
        @endif
        <label class="visually-hidden" for="f-q">Pesquisar</label>
        <input type="search" name="q" id="f-q" value="{{ $filters['q'] ?? '' }}" class="form-control form-control-sm" placeholder="Pesquisar…" style="width:200px">
        <button class="btn btn-sm btn-outline-secondary" type="submit"><i class="fas fa-search"></i><span class="visually-hidden">Pesquisar</span></button>
    </form>
</div>
