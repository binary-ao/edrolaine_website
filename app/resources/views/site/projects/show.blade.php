{{--
    Detalhe de projecto — estrutura da página "Blog Details" do template Trucker (blog-details.html):
    conteúdo (fast-box › ficha e galeria › outros projectos) + barra lateral.
    O cliente só aparece quando a publicação foi autorizada; as imagens ilustrativas são identificadas.
--}}
@extends('site.layouts.app')

@section('content')
    @php
        $cover = $project->primaryImage();
        $gallery = $project->gallery->filter(fn ($g) => $g->media && $g->media_id !== $project->cover_id)->values();
        $facts = array_filter([
            'Categoria' => $project->category?->name,
            'Serviço' => $project->service && $project->service->isPublished() ? $project->service : null,
            'Cliente' => $project->publicClient(),
            'Localização' => $project->location,
            'Período de execução' => $project->period(),
        ]);
    @endphp

    <x-page-hero :title="$project->title" :image="$cover" :crumbs="['Projectos' => route('projects.index'), $project->title => null]" />

    <!-- Start Blog Details Area -->
    <section class="trucker__blog-details-area">
        <div class="trucker__container">
            <div class="trucker__blog-details-wrapper">
                <div class="trucker__blog-details-left-site">
                    @if ($project->is_illustrative)
                        <div class="ed-alert ed-alert--info" role="note">
                            <i class="fa-light fa-circle-info" aria-hidden="true"></i>
                            <div>As imagens deste projecto são ilustrativas e não representam o fornecimento efectivamente realizado.</div>
                        </div>
                    @endif

                    <div class="trucker__fast-box-blog-details">
                        @if ($cover)
                            <figure class="ed-detail-cover wow img-custom-anim-right">
                                <x-img :media="$cover" :alt="$project->title" sizes="(min-width: 992px) 830px, 100vw" class="ed-cover-img ed-cover-img--detail" eager />
                                @if ($project->is_illustrative || $cover->is_placeholder)<span class="ed-illustrative-tag">Imagem ilustrativa</span>@endif
                            </figure>
                        @endif
                        <h2 class="trucker__fast-box-title wow img-custom-anim-left trucker__fs-45 trucker__fw-700 trucker__deep-sea-blue">{{ $project->title }}</h2>
                        @if ($project->excerpt)
                            <p class="trucker__fast-box-peragraph trucker__fs-18 trucker__fw-500 trucker__deep-sea-blue trucker__fm-jost">{{ $project->excerpt }}</p>
                        @endif
                        @if ($project->description)
                            <div class="ed-prose trucker__fs-16 trucker__gray">{!! $project->description !!}</div>
                        @endif
                    </div>

                    @if ($facts || $gallery->isNotEmpty())
                        <div class="trucker__second-box-blog-details" @if ($gallery->isNotEmpty()) data-gallery @endif>
                            @if ($facts)
                                <h3 class="trucker__third-box-title trucker__fs-24 trucker__fw-500 trucker__deep-sea-blue">Ficha do projecto</h3>
                                <dl class="ed-facts">
                                    @foreach ($facts as $label => $value)
                                        <div class="ed-facts__row">
                                            <dt class="trucker__fm-jost trucker__fs-18 trucker__fw-500 trucker__deep-sea-blue"><span class="trucker__second-box-link-icon">@include('site.svg.check')</span>{{ $label }}</dt>
                                            <dd class="trucker__fs-16 trucker__gray">
                                                @if ($value instanceof \App\Models\Service)
                                                    <a href="{{ route('services.show', $value->slug) }}">{{ $value->title }}</a>
                                                @else
                                                    {{ $value }}
                                                @endif
                                            </dd>
                                        </div>
                                    @endforeach
                                </dl>
                            @endif

                            @if ($gallery->isNotEmpty())
                                <div class="trucker__second-box-two-img-wrapper ed-two-img">
                                    @foreach ($gallery as $image)
                                        <a href="{{ $image->media->url() }}" data-gallery-item title="{{ $image->caption ?: $project->title }}" class="ed-illustrative wow {{ $loop->odd ? 'img-custom-anim-left' : 'img-custom-anim-right' }}">
                                            <x-img :media="$image->media" :alt="$image->caption ?: $project->title" sizes="(min-width: 992px) 400px, 50vw" class="ed-cover-img ed-cover-img--pair" />
                                            @if ($project->is_illustrative || $image->media->is_placeholder)<span class="ed-illustrative-tag">Imagem ilustrativa</span>@endif
                                        </a>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endif

                    <div class="trucker__third-box-blog-details">
                        @if ($related->isNotEmpty())
                            <div class="trucker__third-box-wrapper">
                                <h3 class="trucker__third-box-title trucker__fs-24 trucker__fw-500 trucker__deep-sea-blue">Outros projectos</h3>
                                <ul class="ed-related-list">
                                    @foreach ($related as $item)
                                        <li><a href="{{ route('projects.show', $item->slug) }}"><i class="fa-light fa-arrow-right" aria-hidden="true"></i> {{ $item->title }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <div class="trucker__third-box-wrapper">
                            <h3 class="trucker__third-box-title trucker__fs-24 trucker__fw-500 trucker__deep-sea-blue">Tem uma necessidade semelhante?</h3>
                            <p class="trucker__third-box-peragraph trucker__fs-16 trucker__fw-400 trucker__gray">Fale connosco e receba uma proposta adaptada à sua instituição.</p>
                            <a href="{{ route('quotation', array_filter(['servico' => $project->service?->isPublished() ? $project->service->slug : null])) }}" class="trucker__btn-style-1 ed-mt-20">Solicitar proposta <i class="fa-light fa-arrow-up-right" aria-hidden="true"></i></a>
                        </div>
                    </div>
                </div>

                @include('site.partials.sidebar')
            </div>
        </div>
    </section>
    <!-- End Blog Details Area -->
@endsection
