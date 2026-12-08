{{--
    Homepage — estrutura e ordem do template Trucker, Home 1 (index.html):
    hero › quem somos › faixa de contacto/indicadores › áreas › pedido de proposta › equipa ›
    carrossel › como trabalhamos › perguntas frequentes › planos › testemunhos › notícias ›
    mapa › marcas. Cada secção pode ser escondida no CMS (Homepage).
--}}
@extends('site.layouts.app')

@section('content')
    @include('site.home.hero')

    @if ($show('about'))
        @include('site.home.about', [
            'title' => setting('home.about_title'),
            'text' => setting('home.about_text'),
            'image' => setting_media('home.about_image'),
            'highlights' => [setting('home.about_highlight_1'), setting('home.about_highlight_2')],
            'points' => lines_to_array(setting('home.about_points')),
            'signature' => $show('about_signature'),
        ])
    @endif

    @if ($show('banner') || $stats->isNotEmpty())
        @include('site.home.counter')
    @endif

    @if ($show('areas') && $areas->isNotEmpty())
        @include('site.home.areas')
    @endif

    @if ($show('booking') && $areas->isNotEmpty())
        @include('site.home.booking')
    @endif

    @if ($team->isNotEmpty())
        @include('site.partials.team', ['eyebrow' => setting('home.team_eyebrow'), 'title' => setting('home.team_title')])
    @endif

    @if ($carousel->isNotEmpty())
        @include('site.home.carousel')
    @endif

    @if ($process->isNotEmpty())
        @include('site.home.process')
    @endif

    @if ($faqs->isNotEmpty())
        @include('site.partials.faq', ['title' => setting('home.faq_title')])
    @endif

    @if ($plans->isNotEmpty())
        @include('site.home.pricing')
    @endif

    @if ($testimonials->isNotEmpty())
        @include('site.partials.testimonials', ['eyebrow' => setting('home.testimonials_eyebrow'), 'title' => setting('home.testimonials_title')])
    @endif

    @if ($news->isNotEmpty())
        @include('site.home.news')
    @endif

    @if ($show('map'))
        @include('site.home.map')
    @endif

    @if ($brands->isNotEmpty())
        @include('site.partials.brands')
    @endif
@endsection
