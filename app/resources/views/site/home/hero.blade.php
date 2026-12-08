{{--
    1. Hero — Trucker Home 1 (trucker__hero-area). O template tem uma imagem fixa;
    aqui cada slide publicado em Conteúdos › Slides do hero tem imagem, textos e botão.
--}}
@php
    $items = $slides->isNotEmpty()
        ? $slides->map(fn ($s) => ['eyebrow' => $s->subtitle, 'title' => $s->title, 'text' => $s->body, 'image' => $s->media, 'url' => $s->href(), 'label' => $s->link_label ?: 'Saiba mais'])
        : collect([['eyebrow' => setting('home.hero_fallback_eyebrow'), 'title' => setting('home.hero_fallback_title'), 'text' => null, 'image' => null, 'url' => route('services.index'), 'label' => 'Conheça os nossos serviços']]);
    $bg = fn ($media) => $media ? $media->url(isset($media->variants['large']) ? 'large' : 'original') : asset('assets/img/hero.jpg');
    $multiple = $items->count() > 1;
@endphp
<!-- Start Hero Area -->
<section class="trucker__hero-area ed-hero" aria-label="Apresentação">
    <div class="ed-hero-slides" aria-hidden="true">
        @foreach ($items as $item)
            <div @class(['ed-hero-slides__bg', 'is-active' => $loop->first]) style="background-image:url('{{ $bg($item['image']) }}')"></div>
        @endforeach
    </div>
    <div class="trucker__container">
        <div class="trucker__hero-wrapper">
            @if ($multiple)
                <div class="swiper ed-hero-text">
                    <div class="swiper-wrapper">
            @endif
            @foreach ($items as $item)
                @if ($multiple)<div class="swiper-slide">@endif
                <div class="trucker__hero-text-content trucker__align-center">
                    @if ($item['eyebrow'])
                        <p class="trucker__hero-sub-title trucker__white trucker__fs-24 trucker__fw-500 wow img-custom-anim-left">{{ $item['eyebrow'] }}</p>
                    @endif
                    @if ($loop->first)
                        <h1 class="trucker__hero-title trucker__white trucker__fs-70 trucker__fw-700 wow img-custom-anim-right">{{ $item['title'] }}</h1>
                    @else
                        <h2 class="trucker__hero-title trucker__white trucker__fs-70 trucker__fw-700 wow img-custom-anim-right">{{ $item['title'] }}</h2>
                    @endif
                    @if ($item['url'])
                        <a href="{{ $item['url'] }}" class="trucker__btn-style-1 wow img-custom-anim-top">{{ $item['label'] }} <i class="fa-light fa-arrow-up-right" aria-hidden="true"></i></a>
                    @endif
                </div>
                @if ($multiple)</div>@endif
            @endforeach
            @if ($multiple)
                    </div>
                </div>
                <div class="ed-hero-dots" role="group" aria-label="Escolher slide">
                    @foreach ($items as $item)
                        <button type="button" aria-label="Slide {{ $loop->iteration }}: {{ $item['title'] }}" aria-current="{{ $loop->first ? 'true' : 'false' }}"></button>
                    @endforeach
                </div>
            @endif

            @if ($show('hero_features') && $services->isNotEmpty())
                <div class="trucker__hero-features-wrapper">
                    @foreach ($services->take(6) as $service)
                        @if (! $loop->first)<div class="trucker__hero-item-border-line trucker__white"></div>@endif
                        <div class="trucker__hero-features-item wow img-custom-anim-top">
                            <a href="{{ route('services.show', $service->slug) }}">
                                <span class="ed-hero-feature-icon"><i class="{{ $service->iconClass() }}" aria-hidden="true"></i></span>
                                <p class="trucker__hero-features-item-name trucker__white trucker__fs-22 trucker__fw-700">{{ $service->title }}</p>
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</section>
<!-- End Hero Area -->
