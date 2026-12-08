{{--
    Cabeçalho — estrutura original do Trucker (Home 1: trucker__header-area-home-1).
    Menu gerido no CMS (Menus › Menu principal); contactos e redes sociais em Configurações.
--}}
@php
    $companyName = setting('company.name', 'EDROLAINE');
    $logo = setting_media('branding.logo');
    $logoUrl = $logo ? $logo->url() : asset('assets/img/logo-edrolaine.png');
    $phone = setting('contact.phone');
    $email = setting('contact.email');
@endphp
<!-- Start Header Area -->
<header class="trucker__header-area-home-1">
    <div class="trucker__header-topbar">
        <div class="trucker__container">
            <div class="trucker__header-wrapper">
                <div class="trucker__topbar-left">
                    @if ($email)
                        <a href="mailto:{{ $email }}" class="trucker__header-topbar-info trucker__fs-15 trucker__fw-400 trucker__white"><i class="fa-sharp fa-light fa-envelope" aria-hidden="true"></i> {{ $email }}</a>
                    @endif
                    @if ($phone)
                        <a href="tel:{{ phone_href($phone) }}" class="trucker__header-topbar-info trucker__fs-15 trucker__fw-400 trucker__white"><i class="fa-light fa-phone" aria-hidden="true"></i> {{ $phone }}</a>
                    @endif
                </div>
                <div class="trucker__topbar-right">
                    @if ($hours = setting('contact.hours'))
                        <span class="trucker__header-topbar-info trucker__fs-15 trucker__fw-400 trucker__white"><i class="fa-light fa-clock" aria-hidden="true"></i> {{ $hours }}</span>
                    @endif
                    @if (count($socialLinks))
                        <div class="trucker__topbar-social-media">
                            @foreach ($socialLinks as $social)
                                <a href="{{ $social['url'] }}" class="trucker__white" target="_blank" rel="noopener" aria-label="{{ $social['label'] }}"><i class="{{ $social['icon'] }}" aria-hidden="true"></i></a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <div class="trucker__header-menu">
        <div class="trucker__container">
            <div class="trucker__menu-wrapper">
                <div class="trucker__logo">
                    <a href="{{ route('home') }}" aria-label="{{ $companyName }} — página inicial">
                        <img src="{{ $logoUrl }}" alt="{{ setting('company.legal_name', $companyName) }}" width="220" height="45">
                    </a>
                </div>
                <div class="trucker__menu__inner">
                    <nav aria-label="Menu principal">
                        <ul class="trucker__menu">
                            @foreach ($headerMenu as $item)
                                @php($children = $item->children->where('is_active', true)->filter(fn ($c) => $c->href()))
                                @continue(! $item->href() && $children->isEmpty())
                                @php($current = $item->isCurrent() || $children->contains(fn ($c) => $c->isCurrent()))
                                <li @class(['ed-current' => $current])>
                                    <a href="{{ $item->href() ?? $children->first()->href() }}" @if ($item->open_in_new_tab) target="_blank" rel="noopener" @endif
                                       class="trucker__fs-16 trucker__fw-500 trucker__deep-sea-blue {{ $children->isNotEmpty() ? 'trucker__submenu-open-here' : '' }}"
                                       @if ($item->isCurrent()) aria-current="page" @endif>{{ $item->label }}</a>
                                    @if ($children->isNotEmpty())
                                        <ul class="trucker__sub-menu">
                                            @foreach ($children as $child)
                                                <li><a href="{{ $child->href() }}" class="trucker__fs-16 trucker__fw-500 trucker__deep-sea-blue" @if ($child->open_in_new_tab) target="_blank" rel="noopener" @endif @if ($child->isCurrent()) aria-current="page" @endif>{{ $child->label }}</a></li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </nav>
                </div>
                <div class="trucker__header-menu-right">
                    <div class="trucker-search-mobile-menu-btn">
                        <button type="button" class="trucker__search-icon trucker__deep-sea-blue search-trigger" aria-label="Abrir pesquisa"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i></button>
                        <button type="button" class="trucker__mobile-menu-bar" aria-label="Abrir menu" aria-controls="ed-mobile-menu" aria-expanded="false">
                            @include('site.svg.menu-dots')
                        </button>
                    </div>
                    <div class="trucker__header-btn">
                        <a href="{{ route('quotation') }}" class="trucker__btn-style-1">Pedir proposta <i class="fa-light fa-arrow-up-right" aria-hidden="true"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
<!-- End Header Area -->
