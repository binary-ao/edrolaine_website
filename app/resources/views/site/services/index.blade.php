{{--
    Serviços — estrutura da página "Service" do template Trucker (service.html):
    breadcrumb › grelha de serviços (feature-area-home-2).
    Conteúdo: Serviços (CMS); título da secção: Páginas › Serviços (subtítulo); introdução: resumo; texto final: corpo.
--}}
@extends('site.layouts.app')

@section('content')
    <x-page-hero :title="$page?->title ?? 'Serviços'" :image="$page?->image" :crumbs="['Serviços' => null]" />

    <!-- Start Feature Area -->
    <section class="trucker__feature-area-home-2">
        <div class="trucker__container">
            <div class="trucker__feature-wrapper">
                <div class="trucker__title-wrapper">
                    <p class="trucker__align-center trucker__sub-titel wow img-custom-anim-left">O que fazemos</p>
                    <h2 class="trucker__main-title trucker__align-center wow img-custom-anim-right">{{ $page?->subtitle ?: 'Soluções integradas para a sua organização' }}</h2>
                    @if ($intro = $page?->excerpt)
                        <p class="ed-section-intro trucker__fs-18 trucker__fw-400 trucker__gray wow img-custom-anim-top">{{ $intro }}</p>
                    @endif
                </div>

                @if ($services->isNotEmpty())
                    <div class="trucker__feature-inner">
                        @foreach ($services as $service)
                            <article class="trucker__feature-items wow {{ ['fadeInLeft', 'fadeInRight', 'fadeInUp'][$loop->index % 3] }}">
                                <div class="trucker__feature-icons-btn-wrapper">
                                    <span class="trucker__feature-icon"><i class="{{ $service->iconClass() }} ed-fa-icon" aria-hidden="true"></i></span>
                                    <a href="{{ route('services.show', $service->slug) }}" class="trucker__feature-btn trucker__white trucker__fs-18 trucker__fw-500" aria-label="Saber mais sobre {{ $service->title }}">Saber mais</a>
                                </div>
                                <h3 class="trucker__feature-item-title trucker__fs-24 trucker__fw-700 trucker__deep-sea-blue">
                                    <a href="{{ route('services.show', $service->slug) }}" class="ed-link-inherit">{{ $service->title }}</a>
                                </h3>
                                <span class="trucker__feature-item-shep-line">
                                    <img src="{{ asset('assets/trucker/images/shep/home-2-feature-item-line-shep.png') }}" alt="" width="57" height="3">
                                </span>
                                @if ($service->excerpt)
                                    <p class="trucker__feature-item-discriptiions trucker__gray trucker__fs-16 trucker__fw-400">{{ $service->excerpt }}</p>
                                @endif
                            </article>
                        @endforeach
                    </div>
                @else
                    <p class="ed-empty trucker__fs-18 trucker__gray">Os serviços serão publicados em breve.</p>
                @endif

                @if ($page?->body)
                    <div class="ed-prose ed-prose--center">{!! $page->body !!}</div>
                @endif

                <div class="ed-section-actions wow img-custom-anim-top">
                    <a href="{{ route('quotation') }}" class="trucker__btn-style-1">Solicitar proposta <i class="fa-light fa-arrow-up-right" aria-hidden="true"></i></a>
                </div>
            </div>
        </div>
    </section>
    <!-- End Feature Area -->
@endsection
