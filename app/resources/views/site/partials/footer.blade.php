{{--
    Rodapé — estrutura original do Trucker (trucker__footer-area-home-2, usado em todas as páginas do template).
    O bloco "Newsletter" do template é usado para um pedido rápido de proposta (não existe serviço de newsletter).
--}}
@php
    $companyName = setting('company.name', 'EDROLAINE');
    $logoLight = setting_media('branding.logo_light');
    $privacy = \App\Models\Page::published()->where('slug', 'politica-de-privacidade')->first(['slug', 'title']);
    $email = setting('contact.email');
    $phone = setting('contact.phone');
@endphp
<!-- Star Footer Area -->
<section class="trucker__footer-area-home-2" data-background="{{ asset('assets/trucker/images/inner/footer-bg.jpg') }}">
    <div class="trucker__container">
        <div class="trucker__footer-wrapper">
            <div class="trucker__footer-logo wow fadeInLeft">
                <a href="{{ route('home') }}" class="trucker__footer-logo">
                    <img src="{{ $logoLight ? $logoLight->url() : asset('assets/img/logo-edrolaine-claro.png') }}" alt="{{ $companyName }}" width="220" height="45" loading="lazy">
                </a>
                @if (setting('company.short_description'))
                    <p class="trucker__footer-logo-bottom-text">{{ setting('company.short_description') }}</p>
                @endif
                @if (setting('contact.address'))
                    <div class="trucker__footer-location">
                        <span class="trucker__footer-location-icon">@include('site.svg.footer-location')</span>
                        <span class="trucker__footer-location-text">{{ setting('contact.address') }}</span>
                    </div>
                @endif
                @if ($email || $phone)
                    <div class="trucker__footer-email-phone">
                        <span class="trucker__footer-email-phone-icon">@include('site.svg.footer-mail-phone')</span>
                        <div class="trucker__footer-email-phone-text">
                            @if ($email)<a href="mailto:{{ $email }}" class="trucker__footer-email-text">{{ $email }}</a>@endif
                            @if ($phone)<a href="tel:{{ phone_href($phone) }}" class="trucker__footer-phone-text">{{ $phone }}</a>@endif
                        </div>
                    </div>
                @endif
            </div>
            <div class="trucker__footer-menu-wrapper wow fadeInUp">
                <div class="trucker__footer-menu">
                    <h2 class="trucker__footer-menu-title">Serviços</h2>
                    <ul class="trucker__footer-menu-list">
                        @foreach ($navServices->take(6) as $navService)
                            <li><a href="{{ route('services.show', $navService->slug) }}">@include('site.svg.footer-arrow') {{ $navService->title }}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div class="trucker__footer-menu">
                    <h2 class="trucker__footer-menu-title">Ligações úteis</h2>
                    <ul class="trucker__footer-menu-list">
                        @foreach ($footerMenu as $item)
                            @continue(! $item->href())
                            <li><a href="{{ $item->href() }}" @if ($item->open_in_new_tab) target="_blank" rel="noopener" @endif>@include('site.svg.footer-arrow') {{ $item->label }}</a></li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <div class="trucker__footer-newslatter wow fadeInRight">
                <h2 class="trucker__footer-newlatter-title">Pedido rápido</h2>
                <div class="trucker__footer-newslatter-wrapper">
                    <form method="GET" action="{{ route('quotation') }}" id="ed-footer-email-form">
                        <label for="ed-footer-email" class="visually-hidden">O seu e-mail</label>
                        <input type="email" id="ed-footer-email" name="email" placeholder="Indique o seu e-mail" required maxlength="150" autocomplete="email">
                        <button type="submit" aria-label="Continuar para o pedido de proposta"><i class="fa-regular fa-arrow-up" aria-hidden="true"></i></button>
                    </form>
                    <div class="trucker__footer-input-text-point">
                        <label class="trucker__agreement-container" for="ed-footer-agree">
                            <input type="checkbox" id="ed-footer-agree" class="visually-hidden" form="ed-footer-email-form" required>
                            <span class="trucker__checkbox" aria-hidden="true"></span>
                            <span class="trucker__text">Concordo com a @if ($privacy)<a href="{{ route('pages.show', $privacy->slug) }}">política de privacidade</a>@else política de privacidade @endif</span>
                        </label>
                    </div>
                    @if (count($socialLinks))
                        <div class="trucker__footer-newslatter-icons">
                            @foreach ($socialLinks as $social)
                                <a href="{{ $social['url'] }}" target="_blank" rel="noopener" aria-label="{{ $social['label'] }}"><i class="{{ $social['icon'] }}" aria-hidden="true"></i></a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="trucker__footer-info-hilight wow fadeInUp">
            <div class="trucker__footer-info-left">
                <img src="{{ asset('assets/trucker/images/icon/footer-icon-1.png') }}" alt="" class="trucker__footer-icon-1" width="61" height="60" loading="lazy">
                @if ($email)
                    <div class="trucker__footer-info-email-text-wrapper">
                        <span class="trucker__footer-info-icon">@include('site.svg.footer-info-mail')</span>
                        <span class="trucker__footer-info-email-text">
                            Escreva-nos
                            <a href="mailto:{{ $email }}">{{ $email }}</a>
                        </span>
                    </div>
                @endif
            </div>
            @if ($phone)
                <div class="trucker__footer-info-right">
                    <div class="trucker__footer-info-right-wrapper">
                        <span class="trucker__footer-info-headset">@include('site.svg.footer-headset')</span>
                        <div class="trucker__footer-info-headset-text">
                            <span class="trucker__footer-info-color-text">SOLUÇÕES DE FORNECIMENTO <span class="trucker__footer-info-green-text">para a sua instituição</span></span><br>
                            <a href="tel:{{ phone_href($phone) }}" class="trucker__footer-info-number">{{ $phone }}</a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
        <div class="trucker__footer-copyright-text-wrapper wow fadeInRight">
            <p class="trucker__footer-copyright-text"><span class="trucker__copyright-text-highlight">© {{ date('Y') }}</span>
                {{ rtrim(setting('company.legal_name', $companyName), '.') }}. Todos os direitos reservados.@if (setting('company.nif')) NIF {{ setting('company.nif') }}.@endif
                @if (setting('legal.show_registered_office') === '1' && setting('legal.registered_office'))
                    Sede: {{ setting('legal.registered_office') }}.
                @endif
            </p>
            @if (count($socialLinks))
                <div class="trucker__footer-copyright-icons">
                    @foreach ($socialLinks as $social)
                        <a href="{{ $social['url'] }}" target="_blank" rel="noopener" aria-label="{{ $social['label'] }}"><i class="{{ $social['icon'] }}" aria-hidden="true"></i></a>
                    @endforeach
                </div>
            @endif
            <div class="trucker__footer-copyright-menu">
                @if ($privacy)<a href="{{ route('pages.show', $privacy->slug) }}">{{ $privacy->title }}</a>@endif
                <a href="{{ route('contact') }}">Contactos</a>
            </div>
        </div>
    </div>
</section>
<!-- End Footer Area -->
