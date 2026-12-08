{{--
    Detalhe de serviço — estrutura da página "Service Details" do template Trucker (service-details.html):
    breadcrumb › conteúdo (fast-box › second-box › third-box) + barra lateral (trucker__main-sitebar).
--}}
@extends('site.layouts.app')

@section('content')
    <x-page-hero :title="$service->title" :image="$service->image" :crumbs="['Serviços' => route('services.index'), $service->title => null]" />

    @php
        $items = $service->itemList();
        $gallery = $service->gallery->filter(fn ($g) => $g->media)->values();
        $sideImage = $gallery->first();
        $pair = $gallery->slice(1, 2);
        $hasPlaceholder = ($service->image?->is_placeholder) || $gallery->contains(fn ($g) => $g->media->is_placeholder);
    @endphp

    <!-- Start Blog Details Area -->
    <section class="trucker__blog-details-area">
        <div class="trucker__container">
            <div class="trucker__blog-details-wrapper">
                <div class="trucker__blog-details-left-site">
                    <div class="trucker__fast-box-blog-details">
                        @if ($service->image)
                            <figure class="ed-detail-cover wow img-custom-anim-right">
                                <x-img :media="$service->image" :alt="$service->title" sizes="(min-width: 992px) 830px, 100vw" class="ed-cover-img ed-cover-img--detail" eager />
                                @if ($service->image->is_placeholder)<span class="ed-illustrative-tag">Imagem ilustrativa</span>@endif
                            </figure>
                        @endif
                        <h2 class="trucker__fast-box-title wow img-custom-anim-left trucker__fs-45 trucker__fw-700 trucker__deep-sea-blue">{{ $service->title }}</h2>
                        @if ($service->excerpt)
                            <p class="trucker__fast-box-peragraph trucker__fs-18 trucker__fw-500 trucker__deep-sea-blue trucker__fm-jost wow img-custom-anim-top">{{ $service->excerpt }}</p>
                        @endif
                        @if ($service->body)
                            <div class="ed-prose trucker__fs-16 trucker__gray">{!! $service->body !!}</div>
                        @endif
                    </div>

                    @if ($items || $gallery->isNotEmpty())
                        <div class="trucker__second-box-blog-details" @if ($gallery->isNotEmpty()) data-gallery @endif>
                            @if ($items)
                                <h3 class="trucker__third-box-title trucker__fs-24 trucker__fw-500 trucker__deep-sea-blue">Produtos e actividades</h3>
                                <div class="trucker__second-box-img-link-wrapper {{ $sideImage ? '' : 'ed-no-image' }}">
                                    @if ($sideImage)
                                        <div class="trucker__second-box-img wow img-custom-anim-left">
                                            <a href="{{ $sideImage->media->url() }}" data-gallery-item title="{{ $sideImage->caption ?: $service->title }}" class="ed-illustrative">
                                                <x-img :media="$sideImage->media" :alt="$sideImage->caption ?: $service->title" sizes="(min-width: 1100px) 400px, 100vw" class="ed-cover-img ed-cover-img--second" />
                                                @if ($sideImage->media->is_placeholder)<span class="ed-illustrative-tag">Imagem ilustrativa</span>@endif
                                            </a>
                                        </div>
                                    @endif
                                    <ul class="trucker__second-box-link-inner wow img-custom-anim-right">
                                        @foreach ($items as $item)
                                            <li class="trucker__second-box-link trucker__fm-jost trucker__fs-18 trucker__fw-500 trucker__deep-sea-blue trucker__second-box-link-no-hover">
                                                <span class="trucker__second-box-link-icon">@include('site.svg.check')</span>{{ $item }}
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            @php($pairImages = $items ? $pair : $gallery->take(4))
                            @if ($pairImages->isNotEmpty())
                                <div class="trucker__second-box-two-img-wrapper ed-two-img">
                                    @foreach ($pairImages as $image)
                                        <a href="{{ $image->media->url() }}" data-gallery-item title="{{ $image->caption ?: $service->title }}" class="ed-illustrative wow {{ $loop->odd ? 'img-custom-anim-left' : 'img-custom-anim-right' }}">
                                            <x-img :media="$image->media" :alt="$image->caption ?: $service->title" sizes="(min-width: 992px) 400px, 50vw" class="ed-cover-img ed-cover-img--pair" />
                                            @if ($image->media->is_placeholder)<span class="ed-illustrative-tag">Imagem ilustrativa</span>@endif
                                        </a>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endif

                    <div class="trucker__third-box-blog-details">
                        @if ($projects->isNotEmpty())
                            <div class="trucker__third-box-wrapper">
                                <h3 class="trucker__third-box-title trucker__fs-24 trucker__fw-500 trucker__deep-sea-blue wow img-custom-anim-right">Projectos relacionados</h3>
                                <ul class="ed-related-list">
                                    @foreach ($projects as $project)
                                        <li><a href="{{ route('projects.show', $project->slug) }}"><i class="fa-light fa-arrow-right" aria-hidden="true"></i> {{ $project->title }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <div class="trucker__third-box-wrapper">
                            <h3 class="trucker__third-box-title trucker__fs-24 trucker__fw-500 trucker__deep-sea-blue wow img-custom-anim-right">Como pedir este serviço</h3>
                            <p class="trucker__third-box-peragraph trucker__fs-16 trucker__fw-400 trucker__gray wow img-custom-anim-top">
                                Envie-nos um pedido de proposta com a descrição da necessidade, as quantidades aproximadas, o local e o prazo de entrega.
                                Analisamos o pedido e respondemos com uma proposta adaptada à sua instituição.
                            </p>
                            <a href="{{ route('quotation', ['servico' => $service->slug]) }}" class="trucker__btn-style-1 ed-mt-20">Solicitar proposta <i class="fa-light fa-arrow-up-right" aria-hidden="true"></i></a>
                        </div>
                        @if ($hasPlaceholder)
                            <p class="ed-illustrative-note">As imagens identificadas como ilustrativas não representam fornecimentos realizados pela {{ setting('company.name', 'EDROLAINE') }}.</p>
                        @endif
                    </div>
                </div>

                @include('site.partials.sidebar', ['current' => $service->slug, 'ctaService' => $service->slug])
            </div>
        </div>
    </section>
    <!-- End Blog Details Area -->
@endsection
