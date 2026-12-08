{{--
    Detalhe de notícia — estrutura da página "Blog Details" do template Trucker (blog-details.html):
    conteúdo (fast-box › galeria › outras notícias) + barra lateral.
--}}
@extends('site.layouts.app')

@section('content')
    @php
        $cover = $post->primaryImage();
        $gallery = $post->gallery->filter(fn ($g) => $g->media && $g->media_id !== $cover?->id)->values();
    @endphp

    <x-page-hero :title="$post->title" :image="$cover" :crumbs="['Notícias' => route('news.index'), $post->title => null]" />

    <!-- Start Blog Details Area -->
    <section class="trucker__blog-details-area">
        <div class="trucker__container">
            <div class="trucker__blog-details-wrapper">
                <article class="trucker__blog-details-left-site">
                    <div class="trucker__fast-box-blog-details">
                        @if ($cover)
                            <figure class="ed-detail-cover wow img-custom-anim-right">
                                <x-img :media="$cover" :alt="$post->title" sizes="(min-width: 992px) 830px, 100vw" class="ed-cover-img ed-cover-img--detail" eager />
                                @if ($cover->is_placeholder)<span class="ed-illustrative-tag">Imagem ilustrativa</span>@endif
                            </figure>
                        @endif
                        <div class="trucker__blog-standard-meta-wrapper">
                            <span class="trucker__blog-standard-meta trucker__fs-17 trucker__fw-400 trucker__deep-sea-blue"><time datetime="{{ $post->published_at?->toDateString() }}">{{ $post->dateLabel() }}</time></span>
                            <span class="trucker__blog-standard-meta trucker__fs-17 trucker__fw-400 trucker__deep-sea-blue" aria-hidden="true">/</span>
                            <span class="trucker__blog-standard-meta trucker__fs-17 trucker__fw-400 trucker__deep-sea-blue">Notícias</span>
                        </div>
                        <h2 class="trucker__fast-box-title wow img-custom-anim-left trucker__fs-45 trucker__fw-700 trucker__deep-sea-blue">{{ $post->title }}</h2>
                        @if ($post->excerpt)
                            <p class="trucker__fast-box-peragraph trucker__fs-18 trucker__fw-500 trucker__deep-sea-blue trucker__fm-jost">{{ $post->excerpt }}</p>
                        @endif
                        @if ($post->body)
                            <div class="ed-prose trucker__fs-16 trucker__gray">{!! $post->body !!}</div>
                        @endif
                    </div>

                    @if ($gallery->isNotEmpty())
                        <div class="trucker__second-box-blog-details" data-gallery>
                            <h3 class="trucker__third-box-title trucker__fs-24 trucker__fw-500 trucker__deep-sea-blue">Imagens</h3>
                            <div class="trucker__second-box-two-img-wrapper ed-two-img">
                                @foreach ($gallery as $image)
                                    <a href="{{ $image->media->url() }}" data-gallery-item title="{{ $image->caption ?: $post->title }}" class="ed-illustrative wow {{ $loop->odd ? 'img-custom-anim-left' : 'img-custom-anim-right' }}">
                                        <x-img :media="$image->media" :alt="$image->caption ?: $post->title" sizes="(min-width: 992px) 400px, 50vw" class="ed-cover-img ed-cover-img--pair" />
                                        @if ($image->media->is_placeholder)<span class="ed-illustrative-tag">Imagem ilustrativa</span>@endif
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="trucker__third-box-blog-details">
                        @if ($recent->isNotEmpty())
                            <div class="trucker__third-box-wrapper">
                                <h3 class="trucker__third-box-title trucker__fs-24 trucker__fw-500 trucker__deep-sea-blue">Outras notícias</h3>
                                <ul class="ed-related-list">
                                    @foreach ($recent as $item)
                                        <li><a href="{{ $item->url() }}"><i class="fa-light fa-arrow-right" aria-hidden="true"></i> {{ $item->title }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <div class="trucker__third-box-wrapper">
                            <h3 class="trucker__third-box-title trucker__fs-24 trucker__fw-500 trucker__deep-sea-blue">Pretende mais informações?</h3>
                            <p class="trucker__third-box-peragraph trucker__fs-16 trucker__fw-400 trucker__gray">Contacte a nossa equipa ou peça uma proposta para a sua instituição.</p>
                            <a href="{{ route('contact') }}" class="trucker__btn-style-1 ed-mt-20">Contactos <i class="fa-light fa-arrow-up-right" aria-hidden="true"></i></a>
                        </div>
                    </div>
                </article>

                @include('site.partials.sidebar', ['communication' => 'news', 'currentNews' => $post->id])
            </div>
        </div>
    </section>
    <!-- End Blog Details Area -->
@endsection
