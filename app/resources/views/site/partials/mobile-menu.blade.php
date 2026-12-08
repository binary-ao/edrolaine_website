{{-- Menu móvel — estrutura original do Trucker (trucker__mobile-menu). --}}
@php
    $companyName = setting('company.name', 'EDROLAINE');
    $logo = setting_media('branding.logo');
    $logoUrl = $logo ? $logo->url() : asset('assets/img/logo-edrolaine.png');
    $phone = setting('contact.phone');
    $email = setting('contact.email');
@endphp
<!-- Start Mobile Menu -->
<div class="trucker__mobile-menu" id="ed-mobile-menu" role="dialog" aria-modal="true" aria-label="Menu">
    <div class="trucker__menu-header">
        <div class="trucker__logo">
            <a href="{{ route('home') }}"><img src="{{ $logoUrl }}" alt="{{ $companyName }}" width="180" height="37"></a>
        </div>
        <button type="button" class="trucker__close-btn" aria-label="Fechar menu"><i class="fa-sharp fa-light fa-xmark" aria-hidden="true"></i></button>
    </div>

    <div class="trucker__mobile-menu-search">
        <form action="{{ route('search') }}" method="GET" role="search">
            <label for="ed-search-mobile" class="visually-hidden">Pesquisar</label>
            <input type="search" id="ed-search-mobile" name="q" placeholder="Pesquisar" required minlength="2" maxlength="80">
            <button type="submit" aria-label="Pesquisar"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i></button>
        </form>
    </div>

    <div class="trucker__mobile-menu-btn">
        <a href="{{ route('quotation') }}" class="trucker__btn-style-1">Pedir proposta <i class="fa-light fa-arrow-up-right" aria-hidden="true"></i></a>
    </div>

    <nav aria-label="Menu móvel">
        <ul class="trucker__nav-list">
            @foreach ($headerMenu as $item)
                @php($children = $item->children->where('is_active', true)->filter(fn ($c) => $c->href()))
                @continue(! $item->href() && $children->isEmpty())
                <li class="trucker__nav-item">
                    @if ($children->isNotEmpty())
                        <a href="{{ $item->href() ?? $children->first()->href() }}" class="trucker__nav-link" data-submenu-toggle aria-expanded="false">
                            {{ $item->label }}
                            <span class="trucker__toggle-btn"></span>
                        </a>
                        <ul class="trucker__submenu">
                            @if ($item->href() && ! $children->contains(fn ($c) => $c->href() === $item->href()))
                                <li class="trucker__submenu-item"><a href="{{ $item->href() }}" class="trucker__submenu-link">{{ $item->label }}: visão geral</a></li>
                            @endif
                            @foreach ($children as $child)
                                <li class="trucker__submenu-item"><a href="{{ $child->href() }}" class="trucker__submenu-link" @if ($child->open_in_new_tab) target="_blank" rel="noopener" @endif>{{ $child->label }}</a></li>
                            @endforeach
                        </ul>
                    @else
                        <a href="{{ $item->href() }}" class="trucker__nav-link" @if ($item->open_in_new_tab) target="_blank" rel="noopener" @endif>{{ $item->label }}</a>
                    @endif
                </li>
            @endforeach
        </ul>
    </nav>
    <div class="mobile-menu-contact-info">
        @if ($email)<a href="mailto:{{ $email }}" class="trucker__header-topbar-info trucker__fs-15 trucker__fw-400 trucker__white"><i class="fa-sharp fa-light fa-envelope" aria-hidden="true"></i> {{ $email }}</a>@endif
        @if ($phone)<a href="tel:{{ phone_href($phone) }}" class="trucker__header-topbar-info trucker__fs-15 trucker__fw-400 trucker__white"><i class="fa-light fa-phone" aria-hidden="true"></i> {{ $phone }}</a>@endif
    </div>
    @if (count($socialLinks))
        <div class="mobile-menu-social-media">
            @foreach ($socialLinks as $social)
                <a href="{{ $social['url'] }}" target="_blank" rel="noopener" aria-label="{{ $social['label'] }}"><i class="{{ $social['icon'] }}" aria-hidden="true"></i></a>
            @endforeach
        </div>
    @endif
    <div class="trucker__mobile-menu-copyright">
        <p class="trucker__mobile-menu-copyright-text">© {{ date('Y') }} <a href="{{ route('home') }}">{{ $companyName }}</a>. Todos os direitos reservados.</p>
    </div>
</div>
<!-- End Mobile Menu -->
