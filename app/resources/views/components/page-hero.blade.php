{{--
    Cabeçalho das páginas interiores — estrutura original do Trucker (Breadcrumb Area).
    A imagem de fundo é a imagem da página no CMS (Páginas); sem imagem, usa a de recurso.
    O subtítulo da página não é mostrado (o template não o tem); é usado na descrição SEO.
--}}
@props(['title', 'image' => null, 'fallback' => 'assets/img/page-hero.jpg', 'crumbs' => []])
@php
    $bg = $image ? $image->url(isset($image->variants['medium']) ? 'medium' : 'original') : asset($fallback);
@endphp
<!-- Start Breadcrumb Area  -->
<section class="trucker__hero-area trucker__breadcrumb-area" data-background="{{ $bg }}">
    <div class="trucker__container">
        <div class="trucker__hero-wrapper trucker__breadcrumb-wrapper">
            <h1 class="trucker__breadcrumb-title trucker__fs-65 trucker__fw-500 trucker__white wow img-custom-anim-left text-center">{{ $title }}</h1>
            <nav class="trucker__breadcrumb-menu wow img-custom-anim-right" aria-label="Localização">
                <a href="{{ route('home') }}">Início</a>
                @foreach ($crumbs as $label => $url)
                    <span class="trucker__breadcrumb-icon" aria-hidden="true"><i class="fa-light fa-angle-right"></i></span>
                    <a href="{{ $url ?: request()->url() }}" @if (! $url || $loop->last) aria-current="page" @endif>{{ $label }}</a>
                @endforeach
            </nav>
        </div>
    </div>
</section>
<!-- End Breadcrumb Area -->
