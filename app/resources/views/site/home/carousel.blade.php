{{--
    7. Carrossel — Trucker (trucker__delivary-system-home-1).
    Projectos publicados; enquanto não existirem, os serviços. Imagens de banco identificadas como ilustrativas.
--}}
<!-- Start Delivary System -->
<section class="trucker__delivary-system trucker__delivary-system-home-1" aria-label="Serviços e projectos">
    <div class="trucker__delivary-wrapper">
        <div class="swiper trucker__delivary-way">
            <div class="swiper-wrapper">
                @foreach ($carousel as $card)
                    <div class="swiper-slide">
                        <div class="trucker__delivary-items">
                            <x-img :media="$card['image']" :alt="$card['title']" sizes="(max-width: 767px) 100vw, 480px" class="ed-cover-img ed-cover-img--delivery" />
                            @if ($card['illustrative'])<span class="ed-illustrative-tag ed-illustrative-tag--top">Imagem ilustrativa</span>@endif
                            <div class="trucker__delivary-item-hover">
                                <div class="tucker__delivary-item-text">
                                    <h3 class="trucker__delivary-title trucker__white trucker__fs-24 trucker__fw-700">{{ $card['title'] }}</h3>
                                    @if ($card['text'])<p class="trucker__delivary-sub-title trucker__white trucker__fs-16 trucker__fw-400">{{ \Illuminate\Support\Str::limit($card['text'], 110) }}</p>@endif
                                    <a href="{{ $card['url'] }}" class="trucker__delivary-btn" aria-label="Ver: {{ $card['title'] }}"><i class="fa-light fa-arrow-right" aria-hidden="true"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="trucker__delivary-bullet-point"></div>
        </div>
    </div>
</section>
<!-- End Delivary System -->
