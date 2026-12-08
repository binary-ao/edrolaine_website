{{--
    12. Notícias — Trucker Home 1 (trucker__blog-area-home-1). CMS › Notícias (as marcadas «Mostrar na homepage»);
    sem notícias publicadas, usa Conteúdos › Notícias. Cada item: title, date, text, image, url, label.
    Disposição do template: dois cartões à esquerda (o segundo com a imagem depois do texto) e um maior à direita.
--}}
@php($items = collect($news)->take(3)->values())
<!-- Start Blog Area -->
<section class="trucker__blog-area-home-1">
    <div class="trucker__container">
        <div class="trucker__blog-wrapper">
            <div class="trucker__title-wrapper">
                <p class="trucker__align-center trucker__sub-titel wow img-custom-anim-left">{{ setting('home.news_eyebrow') }}</p>
                <h2 class="trucker__main-title trucker__align-center wow img-custom-anim-right">{{ setting('home.news_title') }}</h2>
            </div>
            <div class="trucker__blog-inner">
                <div class="trucker__blog-left-items">
                    @foreach ($items->take(2) as $item)
                        <div class="trucker__blog-left-item wow {{ $loop->first ? 'fadeInLeft' : 'fadeInRight' }}">
                            @if ($loop->first)
                                <x-img :media="$item['image']" :alt="$item['title']" variant="thumb" sizes="426px" class="wow img-custom-anim-right ed-cover-img ed-cover-img--blog" />
                            @endif
                            <div class="trucker__blog-info-box">
                                @if ($item['date'])
                                    <div class="trucker__blog-publish-date wow img-custom-anim-right">
                                        @include('site.svg.calendar')
                                        <span class="trucker__blog-publish-date-text trucker__gray-5 trucker__fm-jost trucker__fs-16 trucker__fw-400">{{ $item['date'] }}</span>
                                    </div>
                                @endif
                                <h3 class="trucker__blog-title wow img-custom-anim-left">
                                    @if ($item['url'])<a href="{{ $item['url'] }}" class="trucker__fm-jost trucker__deep-sea-blue turcker__fs-26 trucker__fw-500">{{ $item['title'] }}</a>@else<span class="trucker__fm-jost trucker__deep-sea-blue turcker__fs-26 trucker__fw-500">{{ $item['title'] }}</span>@endif
                                </h3>
                                @if ($item['url'])
                                    <a href="{{ $item['url'] }}" class="trucker__blog-btn trucker__fm-jost trucker__fs-18 trucker__fw-500 wow img-custom-anim-top">{{ $item['label'] }} <i class="fa-light fa-arrow-right" aria-hidden="true"></i></a>
                                @endif
                            </div>
                            @unless ($loop->first)
                                <x-img :media="$item['image']" :alt="$item['title']" variant="thumb" sizes="426px" class="wow img-custom-anim-left ed-cover-img ed-cover-img--blog" />
                            @endunless
                        </div>
                    @endforeach
                </div>
                @if ($big = $items->get(2))
                    <div class="trucker__blog-right-item wow fadeInUp">
                        <x-img :media="$big['image']" :alt="$big['title']" sizes="(max-width: 991px) 100vw, 410px" class="wow img-custom-anim-top ed-cover-img ed-cover-img--blog-big" />
                        <div class="trucker__blog-info-box">
                            @if ($big['date'])
                                <div class="trucker__blog-publish-date wow img-custom-anim-top">
                                    @include('site.svg.calendar')
                                    <span class="trucker__blog-publish-date-text trucker__gray-5 trucker__fm-jost trucker__fs-16 trucker__fw-400">{{ $big['date'] }}</span>
                                </div>
                            @endif
                            <h3 class="trucker__blog-title wow img-custom-anim-left">
                                @if ($big['url'])<a href="{{ $big['url'] }}" class="trucker__fm-jost trucker__deep-sea-blue turcker__fs-26 trucker__fw-500">{{ $big['title'] }}</a>@else<span class="trucker__fm-jost trucker__deep-sea-blue turcker__fs-26 trucker__fw-500">{{ $big['title'] }}</span>@endif
                            </h3>
                            @if ($big['text'])<p class="trucker__blog-peragraph trucker__fs-16 trucker__fw-400 trucker__gray wow img-custom-anim-right">{{ \Illuminate\Support\Str::limit($big['text'], 120) }}</p>@endif
                            @if ($big['url'])
                                <a href="{{ $big['url'] }}" class="trucker__blog-btn trucker__fm-jost trucker__fs-18 trucker__fw-500 wow img-custom-anim-top">{{ $big['label'] }} <i class="fa-light fa-arrow-right" aria-hidden="true"></i></a>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
<!-- End Blog Area -->
