{{-- Paginação pública (o template não tem um componente próprio; segue os botões circulares do tema). --}}
@if ($paginator->hasPages())
    <nav class="ed-pagination" aria-label="Paginação">
        @if ($paginator->onFirstPage())
            <span class="ed-pagination__item is-disabled" aria-hidden="true"><i class="fa-light fa-angle-left"></i></span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="ed-pagination__item" rel="prev" aria-label="Página anterior"><i class="fa-light fa-angle-left" aria-hidden="true"></i></a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="ed-pagination__item is-disabled">{{ $element }}</span>
            @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="ed-pagination__item is-active" aria-current="page">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="ed-pagination__item" aria-label="Página {{ $page }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="ed-pagination__item" rel="next" aria-label="Página seguinte"><i class="fa-light fa-angle-right" aria-hidden="true"></i></a>
        @else
            <span class="ed-pagination__item is-disabled" aria-hidden="true"><i class="fa-light fa-angle-right"></i></span>
        @endif
    </nav>
@endif
