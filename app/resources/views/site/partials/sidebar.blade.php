{{--
    Barra lateral das páginas de detalhe — estrutura original do Trucker (trucker__main-sitebar):
    pesquisa › lista de serviços (categorias) › destaque de pedido de proposta › etiquetas.
    Parâmetros: $current (slug do serviço activo, opcional), $ctaService (slug para pré-seleccionar no pedido, opcional),
    $communication ('news' | 'gallery': mostra o bloco Comunicação), $currentNews (id da notícia aberta, opcional).
--}}
@php
    $sidebarServices = \App\Models\Service::published()->ordered()->get(['id', 'title', 'slug', 'category_id']);
    $sidebarCategories = \App\Models\ServiceCategory::query()->where('is_published', true)
        ->whereHas('services', fn ($q) => $q->published())->ordered()->get(['id', 'name', 'slug']);
@endphp
<aside class="trucker__blog-details-right-site trucker__main-sitebar" aria-label="Barra lateral">
    <div class="trucker__search-field wow img-custom-anim-top">
        <form action="{{ route('search') }}" method="get" role="search">
            <label for="sidebar-search" class="visually-hidden">Pesquisar no site</label>
            <input type="text" id="sidebar-search" name="q" placeholder="Pesquisar" minlength="2" maxlength="80" required>
            <button type="submit" aria-label="Pesquisar">@include('site.svg.search')</button>
        </form>
    </div>

    @if (! empty($communication))
        @php
            $sidebarComm = ['news' => [route('news.index'), 'Notícias'], 'gallery' => [route('gallery.index'), 'Galeria'], 'contact' => [route('contact'), 'Contactos']];
            $sidebarNews = $communication === 'news'
                ? \App\Models\NewsPost::published()->when($currentNews ?? null, fn ($q, $id) => $q->whereKeyNot($id))->latestFirst()->take(4)->get(['id', 'title', 'slug', 'published_at'])
                : collect();
        @endphp
        <nav class="trucker__category-wrapper wow img-custom-anim-left" aria-label="Comunicação">
            <h2 class="trucker__blog-details-under-line-title trucker__fs-24 trucker__fw-700 trucker__deep-sea-blue">Comunicação</h2>
            @foreach ($sidebarComm as $key => [$url, $label])
                <a href="{{ $url }}" class="trucker__category-text trucker__fs-17 trucker__fw-700 trucker__black {{ $communication === $key ? 'is-active' : '' }}" @if ($communication === $key) aria-current="true" @endif>{{ $label }}<i class="fa-light fa-angle-right" aria-hidden="true"></i></a>
            @endforeach
        </nav>
        @if ($sidebarNews->isNotEmpty())
            <nav class="trucker__category-wrapper wow img-custom-anim-left" aria-label="Notícias recentes">
                <h2 class="trucker__blog-details-under-line-title trucker__fs-24 trucker__fw-700 trucker__deep-sea-blue">Notícias recentes</h2>
                @foreach ($sidebarNews as $item)
                    <a href="{{ $item->url() }}" class="trucker__category-text trucker__fs-17 trucker__fw-700 trucker__black ed-sidebar-post">
                        <span>{{ $item->title }}<small class="ed-sidebar-post__date trucker__gray">{{ $item->dateLabel() }}</small></span><i class="fa-light fa-angle-right" aria-hidden="true"></i>
                    </a>
                @endforeach
            </nav>
        @endif
    @endif

    @if (! empty($projectCategories) && $projectCategories->count() > 1)
        <nav class="trucker__category-wrapper wow img-custom-anim-left" aria-label="Categorias de projectos">
            <h2 class="trucker__blog-details-under-line-title trucker__fs-24 trucker__fw-700 trucker__deep-sea-blue">Categorias</h2>
            <a href="{{ route('projects.index') }}" class="trucker__category-text trucker__fs-17 trucker__fw-700 trucker__black {{ empty($currentCategory) ? 'is-active' : '' }}" @if (empty($currentCategory)) aria-current="true" @endif>Todos os projectos<i class="fa-light fa-angle-right" aria-hidden="true"></i></a>
            @foreach ($projectCategories as $category)
                @php($active = ($currentCategory ?? null)?->id === $category->id)
                <a href="{{ route('projects.index', ['categoria' => $category->slug]) }}" class="trucker__category-text trucker__fs-17 trucker__fw-700 trucker__black {{ $active ? 'is-active' : '' }}" @if ($active) aria-current="true" @endif>{{ $category->name }}<i class="fa-light fa-angle-right" aria-hidden="true"></i></a>
            @endforeach
        </nav>
    @endif

    @if ($sidebarServices->isNotEmpty())
        <nav class="trucker__category-wrapper wow img-custom-anim-left" aria-label="Serviços">
            <h2 class="trucker__blog-details-under-line-title trucker__fs-24 trucker__fw-700 trucker__deep-sea-blue">Serviços</h2>
            @foreach ($sidebarServices as $item)
                <a href="{{ route('services.show', $item->slug) }}"
                   class="trucker__category-text trucker__fs-17 trucker__fw-700 trucker__black {{ ($current ?? null) === $item->slug ? 'is-active' : '' }}"
                   @if (($current ?? null) === $item->slug) aria-current="page" @endif>{{ $item->title }}<i class="fa-light fa-angle-right" aria-hidden="true"></i></a>
            @endforeach
        </nav>
    @endif

    <div class="trucker__sitebar-banner ed-sitebar-cta wow img-custom-anim-right">
        <span class="ed-sitebar-cta__icon" aria-hidden="true"><i class="fa-light fa-file-signature"></i></span>
        <h2 class="trucker__fs-24 trucker__fw-700 trucker__white">Precisa de uma proposta?</h2>
        <p>Descreva a necessidade da sua instituição e enviamos uma proposta adaptada.</p>
        <a href="{{ route('quotation', array_filter(['servico' => $ctaService ?? null])) }}" class="trucker__btn-style-1">Solicitar proposta <i class="fa-light fa-arrow-up-right" aria-hidden="true"></i></a>
        @if (setting('contact.phone'))
            <a href="tel:{{ phone_href(setting('contact.phone')) }}" class="ed-sitebar-cta__phone"><i class="fa-light fa-phone-volume" aria-hidden="true"></i> {{ setting('contact.phone') }}</a>
        @endif
    </div>

    @if ($sidebarCategories->isNotEmpty())
        <div class="trucker__sitebar-tags-wrapper">
            <h2 class="trucker__blog-details-under-line-title trucker__fs-24 trucker__fw-700 trucker__deep-sea-blue">Áreas de actuação</h2>
            <div class="trucker__sitebar-tag-inner">
                @foreach ($sidebarCategories as $category)
                    @php($first = $sidebarServices->firstWhere('category_id', $category->id))
                    <a href="{{ $first ? route('services.show', $first->slug) : route('services.index') }}" class="trucker__fs-15 trucker__fw-500 trucker__black">{{ $category->name }}</a>
                @endforeach
            </div>
        </div>
    @endif
</aside>
