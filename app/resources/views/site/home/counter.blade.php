{{--
    3. Faixa de contacto e indicadores — Trucker Home 1 (trucker__counter-area-home-1).
    A faixa usa os contactos do CMS; o botão de vídeo só aparece com um vídeo institucional definido.
    Os contadores vêm de Conteúdos › Indicadores e só aparecem quando a opção estiver activa.
--}}
@php
    $bannerBg = setting_media('home.banner_image');
    $phone = setting('contact.phone');
    $video = setting('home.banner_video_url');
@endphp
<!-- Start Counter Area -->
<section class="trucker__counter-area-home-1" aria-label="Contacto">
    @if ($show('banner'))
        <div class="trucker__banner-counter-home-1-wrapper jarallax" data-background="{{ $bannerBg ? $bannerBg->url() : asset('assets/img/cta.jpg') }}">
            <div class="trucker__container">
                <div class="trucker__counter-banner-wrapper">
                    <div class="trucker__counter-banner-info">
                        <div class="trucker__counter-banner-title-area wow img-custom-anim-left">
                            <span class="trucker__counter-title-icon">
                                <img src="{{ asset('assets/trucker/images/icon/counter-banner-icon-home-1.png') }}" alt="" width="80" height="80" loading="lazy">
                            </span>
                            <div class="trucker__counter-title-wrapper">
                                <h2 class="trucker__counter-banner-title trucker__fs-45 trucker__fw-700 trucker__white">{{ setting('home.banner_title') }}</h2>
                            </div>
                        </div>
                        @if (setting('home.banner_text'))
                            <p class="trukcer__counter-banner-peragraph trucker__fs-20 trucker__fw-500 trucker__white wow img-custom-anim-right">{{ setting('home.banner_text') }}</p>
                        @endif
                        <div class="trucker__counter-banner-contact-info wow img-custom-anim-top">
                            @if ($phone)
                                <a href="tel:{{ phone_href($phone) }}">
                                    <span class="trucker__counter-banner-contact-icon">@include('site.svg.banner-phone')</span>
                                    <span class="trucker__counter-banner-contact-number trucker__fs-18 trucker__fw-600 trucker__green">{{ $phone }}</span>
                                </a>
                            @else
                                <a href="{{ route('contact') }}">
                                    <span class="trucker__counter-banner-contact-number trucker__fs-18 trucker__fw-600 trucker__green">Fale connosco</span>
                                </a>
                            @endif
                        </div>
                    </div>
                    @if ($video)
                        <div class="trucker__counter-play-button wow img-custom-anim-right">
                            <a href="{{ $video }}" class="trucker__counter-banner-btn trucker__popup-video" aria-label="Ver o vídeo institucional">Play</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif
    @if ($stats->isNotEmpty())
        <div class="trucker__counter-wrapper-home-1 wow fadeInUp">
            <div class="trucker__container">
                <div class="trucker__counter-items">
                    <span class="trucker__counter-shep-1"><img src="{{ asset('assets/trucker/images/home-1/counter-shep-1.png') }}" alt="" width="231" height="152" loading="lazy"></span>
                    <span class="trucker__counter-shep-2"><img src="{{ asset('assets/trucker/images/home-1/counter-shep-2.png') }}" alt="" width="231" height="152" loading="lazy"></span>
                    @foreach ($stats as $stat)
                        @php
                            preg_match('/^(\D*?)([\d.,\s]+)(.*)$/u', (string) $stat->value, $m);
                            $suffix = trim($m[3] ?? '') ?: (string) $stat->subtitle;
                        @endphp
                        <div class="trucker__counter-item">
                            @if ($loop->index === 1)<span class="trucker__counter-item-shep-1"></span>@endif
                            <div class="trucker__counter-item-number-wrapper">
                                <h3 class="trucker__counter-item-number odometer trucker__fs-65 trucker__fw-700 trucker__green" data-count="{{ isset($m[2]) ? (int) preg_replace('/\D/', '', $m[2]) : 0 }}">0</h3>
                                @if ($suffix !== '')<span class="trucker__counter-item-text trucker__fs-65 trucker__fw-700 trucker__green">{{ $suffix }}</span>@endif
                            </div>
                            <p class="trucker__counter-item-name trucker__fs-16 trucker__fw-500 trucker__deep-sea-blue">{{ $stat->title }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
</section>
<!-- End Counter Area -->
