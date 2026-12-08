{{--
    2. Quem somos — Trucker Home 1 (trucker__about-area-home-1).
    Variáveis: $title, $text, $image (Media|null), $highlights (array), $points (array), $signature (bool).
--}}
<!-- Start About Area -->
<section class="trucker__about-area-home-1">
    <div class="trucker__container">
        <div class="trucker__about-wrapper">
            <div @class(['trucker__about-left-site wow img-custom-anim-left', 'ed-illustrative' => $image?->is_placeholder || ! $image])>
                <x-img :media="$image" fallback="assets/img/about.jpg" alt="Armazém com mercadorias preparadas para entrega" sizes="(max-width: 991px) 100vw, 665px" />
                @if ($image?->is_placeholder || ! $image)<span class="ed-illustrative-tag">Imagem ilustrativa</span>@endif
            </div>
            <div class="trucker__about-right-site wow img-custom-anim-right">
                <h2 class="trucker__about-title trucker__fs-35 trucker__fw-700 trucker__deep-sea-blue">{{ $title }}</h2>
                @if ($text)
                    <p class="trucker__about-sub-titel trucker__fs-16 trucker__fw-400 trucker__gray">{{ $text }}</p>
                @endif
                @if (array_filter($highlights))
                    <div class="trucker__about-some-info-wrapper">
                        @foreach (array_filter($highlights) as $i => $highlight)
                            <div class="trucker__about-some-info-item">
                                <span class="trucker__about-some-info-icon">
                                    <img src="{{ asset('assets/trucker/images/icon/home-1-about-icon-'.($loop->odd ? 1 : 2).'.png') }}" alt="" width="102" height="105" loading="lazy">
                                </span>
                                <h3 class="trucker__about-some-info-title trucker__fs-20 trucker__fw-700 trucker__deep-sea-blue">{{ $highlight }}</h3>
                            </div>
                        @endforeach
                    </div>
                @endif
                @if ($points)
                    <ul class="trucker__about-info-point">
                        @foreach ($points as $point)
                            <li>
                                <span class="trucker__about-info-point-icon"><i class="fa-light fa-check" aria-hidden="true"></i></span>
                                <span class="trucker__about-info-point-text trucker__fs-16 trucker__fw-500 trucker__deep-sea-blue">{{ $point }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
                @if ($signature)
                    <div class="trucker__about-writer-info-wrapper">
                        <div class="trucker__about-writer-info-inner">
                            <img src="{{ ($symbol = setting_media('branding.symbol')) ? $symbol->url() : asset('assets/img/simbolo-edrolaine.png') }}" alt="" width="70" height="70" loading="lazy" class="ed-about-symbol">
                            <div class="trucker__about-writer-info-name-regi">
                                <p class="trucker__about-writer-info-name trucker__fs-20 trucker__fw-700 trucker__deep-sea-blue">{{ setting('home.about_signature_name', 'EDROLAINE') }}</p>
                                <p class="trucker__about-writer-info-regi trucker__fs-16 trucker__fw-400 trucker__gray">{{ setting('home.about_signature_role') }}</p>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
<!-- End About Area -->
