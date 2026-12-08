<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#1A1D26">
    <x-seo :seo="$seo ?? null" />

    {{-- Fontes do template (Jost e DM Sans), servidas localmente --}}
    <link rel="preload" href="{{ asset('assets/fonts/jost-latin-700-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('assets/fonts/dm-sans-latin-400-normal.woff2') }}" as="font" type="font/woff2" crossorigin>

    <!--Start css files (ordem original do Trucker)-->
    <link rel="stylesheet" href="{{ asset('assets/trucker/css/font-awesome-pro.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/trucker/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/trucker/css/swiper.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/trucker/css/nice-select.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/trucker/css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/trucker/css/odometer-theme-default.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/trucker/css/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset_v('assets/trucker/css/trucker-edrolaine.css') }}">
    <!-- Cores, tipografia e pequenos ajustes da EDROLAINE -->
    <link rel="stylesheet" href="{{ asset_v('assets/css/edrolaine.css') }}">
    @stack('head')

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">

    @include('site.partials.jsonld-organization')
</head>

<body class="@yield('body_class')">
    <a class="ed-skip" href="#conteudo">Saltar para o conteúdo</a>

    <!-- Start Site Preloader -->
    <div id="trucker__preloader" aria-hidden="true">
        <div id="trucker__circle_loader"></div>
        <div class="trucker__loader_logo"><img src="{{ asset('assets/img/simbolo-edrolaine.png') }}" alt="" width="130" height="130"></div>
    </div>
    <!-- End Site Preloader -->

    <!-- Start Scroll To Top Here -->
    <div class="scroll-up" role="button" tabindex="0" aria-label="Voltar ao topo">
        <svg class="scroll-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102" aria-hidden="true">
            <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
        </svg>
    </div>
    <!-- End Scroll To Top Here -->

    @include('site.partials.header')

    <main id="conteudo" tabindex="-1">
        @yield('content')
    </main>

    @include('site.partials.footer')

    @include('site.partials.mobile-menu')

    <!-- Start Overlay Add -->
    <div class="trucker__overlay"></div>
    <!-- End Overlay Add -->

    <!-- Start Search Popup -->
    <div class="search-popup" role="dialog" aria-modal="true" aria-label="Pesquisar no site">
        <button type="button" class="close-search" aria-label="Fechar pesquisa">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
        <div class="search-container">
            <form class="search-form" action="{{ route('search') }}" method="GET" role="search">
                <label for="ed-search-popup" class="visually-hidden">Pesquisar</label>
                <input type="search" id="ed-search-popup" name="q" class="search-input" placeholder="Pesquisar serviços, projectos…" autocomplete="off" required minlength="2" maxlength="80">
                <button type="submit" class="search-submit">Pesquisar</button>
            </form>
        </div>
    </div>
    <!-- End Search Popup -->

    @if ($wa = whatsapp_url('Olá EDROLAINE, gostaria de obter mais informações.'))
        <a href="{{ $wa }}" class="ed-whatsapp" target="_blank" rel="noopener" aria-label="Falar connosco pelo WhatsApp">
            <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
        </a>
    @endif

    <!--Start Js Files (ordem original do Trucker)-->
    <script defer src="{{ asset('assets/trucker/js/jquery.min.js') }}"></script>
    <script defer src="{{ asset('assets/trucker/js/bootstrap.min.js') }}"></script>
    <script defer src="{{ asset('assets/trucker/js/wow.js') }}"></script>
    <script defer src="{{ asset('assets/trucker/js/magnific-popup.js') }}"></script>
    <script defer src="{{ asset('assets/trucker/js/nice-select.js') }}"></script>
    <script defer src="{{ asset('assets/trucker/js/swiper.js') }}"></script>
    <script defer src="{{ asset('assets/trucker/js/odometer.min.js') }}"></script>
    <script defer src="{{ asset('assets/trucker/js/jarallax.min.js') }}"></script>
    <script defer src="{{ asset('assets/trucker/js/imagesloaded-pkgd.js') }}"></script>
    <script defer src="{{ asset('assets/trucker/js/script.js') }}"></script>
    <!-- Correcções e funcionalidades da EDROLAINE (depois do script do template) -->
    <script defer src="{{ asset_v('assets/js/edrolaine.js') }}"></script>
    @stack('scripts')
    <!-- End Js File -->
</body>
</html>
