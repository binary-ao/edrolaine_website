{{--
    Sobre nós — estrutura da página "About" do template Trucker (about.html):
    breadcrumb › apresentação (about-area-home-1) › missão e visão (skill-area-home-2) ›
    equipa › perguntas frequentes › testemunhos (testimonial-area-home-2).
    Textos: Configurações › Informação institucional e Configurações › Sobre nós; valores: Conteúdos › Valores.
--}}
@extends('site.layouts.app')

@section('content')
    <x-page-hero :title="$page?->title ?? 'Sobre nós'" :image="$page?->image" :crumbs="['Sobre nós' => null]" />

    @php
        $paragraphs = array_values(array_filter(array_map('trim', preg_split('/\R{2,}/', trim((string) setting('company.about'))))));
    @endphp

    @include('site.home.about', [
        'title' => setting('about.title'),
        'text' => $paragraphs[0] ?? null,
        'image' => setting_media('about.image'),
        'highlights' => [setting('about.highlight_1'), setting('about.highlight_2')],
        'points' => $values->map(fn ($value) => $value->title.($value->body ? ' — '.$value->body : ''))->all(),
        'signature' => true,
    ])

    @php
        $missionImage = setting_media('about.mission_image');
        $missionImage2 = setting_media('about.mission_image_2');
    @endphp
    <!-- Start Skill Area  -->
    <section class="trucker__skill-area-home-2">
        <div class="trucker__skill-bar-top">
            <div class="trucker__skill-bar-top-img wow img-custom-anim-right">
                <x-img :media="$missionImage" fallback="assets/img/about.jpg" alt="" sizes="(max-width: 991px) 100vw, 870px" class="ed-cover-img ed-cover-img--skill" />
                @if (! $missionImage || $missionImage->is_placeholder)<span class="ed-illustrative-tag">Imagem ilustrativa</span>@endif
            </div>
            <div class="trucker__container">
                <div class="trucker__skill-bar-top-bar-wrapper">
                    <h2 class="trucker__skill-bar-title trucker__deep-sea-blue trucker__fs-45 trucker__fw-700 wow img-custom-anim-left">{{ setting('about.mission_title') }}</h2>
                    <div class="trucker__skill-bar-sub-title trucker__fs-18 trucker__fw-400 trucker__gray wow img-custom-anim-top">
                        @if (setting('company.mission'))<p><strong class="trucker__deep-sea-blue">Missão.</strong> {{ setting('company.mission') }}</p>@endif
                        @if (setting('company.vision'))<p><strong class="trucker__deep-sea-blue">Visão.</strong> {{ setting('company.vision') }}</p>@endif
                        @foreach (array_slice($paragraphs, 1) as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        @if ($progress->isNotEmpty())
        <div class="trucker__skill-bar-bottom">
            <div class="trucker__skill-bar-bottom-bar-wrapper">
                @foreach ($progress as $item)
                    @php
                        $number = (int) preg_replace('/\D/', '', (string) $item->value);
                    @endphp
                    <div class="trucker__progress-item wow {{ $loop->first ? 'img-custom-anim-top' : 'img-custom-anim-left' }}">
                        <div class="trucker__circular-progress" data-value="{{ min(100, $number) }}">
                            <div class="trucker__progress-inner-text">
                                <span class="trucker__progress-icon">@include($loop->first ? 'site.svg.skill-users' : 'site.svg.skill-star')</span>
                                <span class="trucker__progress-value">{{ $item->value }}{{ $item->subtitle }}</span>
                            </div>
                        </div>
                        <div class="trucker__progress-text-wrapper">
                            <h3 class="trucker__progress-name trucker__fs-30 trucker__fw-500 trucker__deep-sea-blue">{{ $item->title }}</h3>
                            @if ($item->body)<p class="trucker__progress-short-info trucker__gray-3 trucker__fs-20 trucker__fw-400">{{ $item->body }}</p>@endif
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="trucker__skill-bar-bottom-img wow img-custom-anim-right">
                <x-img :media="$missionImage2" fallback="assets/img/cta.jpg" alt="" sizes="(max-width: 991px) 100vw, 870px" class="ed-cover-img ed-cover-img--skill" />
                @if (! $missionImage2 || $missionImage2->is_placeholder)<span class="ed-illustrative-tag">Imagem ilustrativa</span>@endif
            </div>
        </div>
        @endif
    </section>
    <!-- End Skill Bar Area -->

    @if ($team->isNotEmpty())
        @include('site.partials.team', ['eyebrow' => setting('home.team_eyebrow'), 'title' => setting('home.team_title'), 'extraClass' => 'trucker__team-area-inner-about-page'])
    @endif

    @if ($faqs->isNotEmpty())
        @include('site.partials.faq', ['title' => setting('home.faq_title')])
    @endif

    @if ($testimonials->isNotEmpty())
        <!-- Start Testimonial Area -->
        <section class="trucker__testimonial-area-home-2 trucker__testimonial-area-about-inner-page">
            <div class="trucker__container">
                <div class="trucker__warpper-testimonial">
                    <div class="trucker__title-wrapper">
                        @if (setting('home.testimonials_eyebrow'))<p class="trucker__align-center trucker__sub-titel wow img-custom-anim-left">{{ setting('home.testimonials_eyebrow') }}</p>@endif
                        <h2 class="trucker__main-title trucker__align-center wow img-custom-anim-right">{{ setting('home.testimonials_title') }}</h2>
                    </div>
                    <div class="trucker__testimonial-inner">
                        <div class="swiper trucker__testimonial-home-2">
                            <div class="swiper-wrapper">
                                @foreach ($testimonials as $testimonial)
                                    <div class="swiper-slide">
                                        <figure class="trucker__testimonial-item">
                                            <figcaption class="trucker__testimonial-items-wrapper">
                                                <div class="trucker__testimonial-img-inner">
                                                    <x-img :media="$testimonial->photo" fallback="assets/img/equipa-exemplo.png" alt="" variant="thumb" sizes="80px" class="ed-cover-img ed-cover-img--client-lg" />
                                                    <div class="trucker__testimonial-img-text">
                                                        <p class="trucker__testimonial-client-name trucker__fs-20 trucker__fw-500 trucker__deep-sea-blue">{{ $testimonial->author_name }}</p>
                                                        <span class="trucker__testimonial-regi trucker__fs-16 trucker__fw-400 trucker__green">{{ collect([$testimonial->author_role, $testimonial->organization])->filter()->implode(', ') }}</span>
                                                    </div>
                                                </div>
                                                <span class="trucker__testimonial-quets">@include('site.svg.quote')</span>
                                            </figcaption>
                                            <blockquote class="trucker__testimonial-peragraph trucker__fs-18 trucker__fw-400 trucker__gray">{{ $testimonial->quote }}</blockquote>
                                        </figure>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- End Testimonial Area -->
    @endif
@endsection
