{{--
    13. Mapa e contactos — Trucker Home 1 (trucker__map-area-home-1). Usa APENAS o endereço público
    de contacto (Configurações › Contactos); a sede legal nunca aparece aqui.
--}}
@php
    $address = setting('contact.address');
    $phones = array_filter([setting('contact.phone'), setting('contact.phone_secondary')]);
    $email = setting('contact.email');
    $hours = setting('contact.hours');
    $whatsapp = setting('contact.whatsapp');
    $website = setting('contact.website');
    $mapQuery = setting('contact.map_query');
@endphp
<!-- Start Map Area -->
<section class="trucker__map-area-home-1" aria-label="Localização e contactos">
    <div class="trucker__map-wrapper">
        @if ($mapQuery)
            <iframe class="trucker__office-map" title="Mapa: {{ $mapQuery }}"
                src="https://maps.google.com/maps?q={{ rawurlencode($mapQuery) }}&t=&z=14&ie=UTF8&iwloc=&output=embed"
                style="border:0;" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        @endif
        <div class="trucker__office-location-text-wrapper wow fadeInLeft">
            <div class="trucker__container">
                <div class="trucker__office-location-text-inner">
                    <div class="trucker__office-location-item wow img-custom-anim-top">
                        <h2 class="trucker__office-location-title trucker__white trucker__fs-24 trucker__fw-700">Escritório</h2>
                        <ul class="trucker__branch-wrapper">
                            @if ($address)
                                <li class="trucker__branch-map">
                                    <span class="trucker__branch-map-icon"><i class="fa-light fa-location-dot" aria-hidden="true"></i></span>
                                    <span class="trucker__branch-map-text trucker__fs-14 trucker__fw-400 trucker__white">{{ $address }}</span>
                                </li>
                            @endif
                            @if ($phones)
                                <li class="trucker__branch-info">
                                    <span class="trucker__branch-map-icon"><i class="fa-light fa-phone-volume" aria-hidden="true"></i></span>
                                    <div class="trucker__branch-number">
                                        @foreach ($phones as $p)<a href="tel:{{ phone_href($p) }}" class="trucker__fs-14 trucker__fw-400 trucker__white">{{ $p }}</a>@endforeach
                                    </div>
                                </li>
                            @endif
                            @if ($email)
                                <li class="trucker__branch-info">
                                    <span class="trucker__branch-map-icon"><i class="fa-light fa-envelope" aria-hidden="true"></i></span>
                                    <div class="trucker__branch-number"><a href="mailto:{{ $email }}" class="trucker__fs-14 trucker__fw-400 trucker__white">{{ $email }}</a></div>
                                </li>
                            @endif
                        </ul>
                    </div>
                    <div class="trucker__office-location-item wow img-custom-anim-left">
                        <h2 class="trucker__office-location-title trucker__white trucker__fs-24 trucker__fw-700">Atendimento</h2>
                        <ul class="trucker__branch-wrapper">
                            @if ($hours)
                                <li class="trucker__branch-map">
                                    <span class="trucker__branch-map-icon"><i class="fa-light fa-clock" aria-hidden="true"></i></span>
                                    <span class="trucker__branch-map-text trucker__fs-14 trucker__fw-400 trucker__white">{{ $hours }}</span>
                                </li>
                            @endif
                            @if ($wa = whatsapp_url())
                                <li class="trucker__branch-info">
                                    <span class="trucker__branch-map-icon"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i></span>
                                    <div class="trucker__branch-number"><a href="{{ $wa }}" target="_blank" rel="noopener" class="trucker__fs-14 trucker__fw-400 trucker__white">WhatsApp: {{ $whatsapp }}</a></div>
                                </li>
                            @endif
                            <li class="trucker__branch-info">
                                <span class="trucker__branch-map-icon"><i class="fa-light fa-file-signature" aria-hidden="true"></i></span>
                                <div class="trucker__branch-number"><a href="{{ route('quotation') }}" class="trucker__fs-14 trucker__fw-400 trucker__white">Solicitar proposta</a></div>
                            </li>
                            <li class="trucker__branch-info">
                                <span class="trucker__branch-map-icon"><i class="fa-light fa-message-lines" aria-hidden="true"></i></span>
                                <div class="trucker__branch-number"><a href="{{ route('contact') }}" class="trucker__fs-14 trucker__fw-400 trucker__white">Enviar mensagem</a></div>
                            </li>
                        </ul>
                    </div>
                    @if ($website || count($socialLinks))
                        <div class="trucker__office-location-item wow img-custom-anim-right">
                            <h2 class="trucker__office-location-title trucker__white trucker__fs-24 trucker__fw-700">Online</h2>
                            <ul class="trucker__branch-wrapper">
                                @if ($website)
                                    <li class="trucker__branch-info">
                                        <span class="trucker__branch-map-icon"><i class="fa-light fa-globe" aria-hidden="true"></i></span>
                                        <div class="trucker__branch-number"><a href="{{ route('home') }}" class="trucker__fs-14 trucker__fw-400 trucker__white">{{ $website }}</a></div>
                                    </li>
                                @endif
                                @foreach ($socialLinks as $social)
                                    <li class="trucker__branch-info">
                                        <span class="trucker__branch-map-icon"><i class="{{ $social['icon'] }}" aria-hidden="true"></i></span>
                                        <div class="trucker__branch-number"><a href="{{ $social['url'] }}" target="_blank" rel="noopener" class="trucker__fs-14 trucker__fw-400 trucker__white">{{ $social['label'] }}</a></div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
<!-- End Map Area -->
