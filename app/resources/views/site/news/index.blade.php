{{--
    Notícias — estrutura da página "Blog Standard" do template Trucker (blog-standard.html):
    breadcrumb › lista de entradas (fast-box-blog-standard) + barra lateral.
    Notícias: CMS › Notícias. Título, introdução e imagem do cabeçalho: Páginas › Notícias.
--}}
@extends('site.layouts.app')

@section('content')
    <x-page-hero :title="$page?->title ?? 'Notícias'" :image="$page?->image" :crumbs="['Notícias' => null]" />

    <!-- Start Blog Standard Area -->
    <section class="trucker__blog-details-area">
        <div class="trucker__container">
            <div class="trucker__blog-details-wrapper">
                <div class="trucker__blog-details-left-site">
                    @if ($page?->excerpt && $posts->onFirstPage())
                        <div class="trucker__blog-starndard-quets-wrapper">
                            <span class="trucker__blog-standard-quets-icon wow img-custom-anim-top">@include('site.svg.quote')</span>
                            <p class="trucker__fs-16 trucker__fw-400 trucker__fm-jost trucker__deep-sea-blue trucker__blog-standard-quets-pera wow img-custom-anim-left">{{ $page->excerpt }}</p>
                            <h2 class="trucker__blog-standard-quets-writer-name trucker__fs-24 trucker__fw-700 trucker__green"><span class="trucker__blog-standard-quets-name-line"></span>{{ setting('company.name', 'EDROLAINE') }}</h2>
                        </div>
                    @endif

                    @forelse ($posts as $post)
                        @php($cover = $post->primaryImage())
                        <article class="trucker__fast-box-blog-details trucker__fast-box-blog-standard">
                            @if ($cover)
                                <div class="trucker__img-blog-standard-wrapper ed-illustrative">
                                    <a href="{{ $post->url() }}" tabindex="-1" aria-hidden="true">
                                        <x-img :media="$cover" :alt="$post->title" sizes="(min-width: 992px) 830px, 100vw" class="ed-cover-img ed-cover-img--detail wow img-custom-anim-right" />
                                    </a>
                                    @if ($cover->is_placeholder)<span class="ed-illustrative-tag">Imagem ilustrativa</span>@endif
                                </div>
                            @endif
                            <div class="trucker__blog-standard-meta-wrapper">
                                <span class="trucker__blog-standard-meta trucker__fs-17 trucker__fw-400 trucker__deep-sea-blue"><time datetime="{{ $post->published_at?->toDateString() }}">{{ $post->dateLabel() }}</time></span>
                                <span class="trucker__blog-standard-meta trucker__fs-17 trucker__fw-400 trucker__deep-sea-blue" aria-hidden="true">/</span>
                                <span class="trucker__blog-standard-meta trucker__fs-17 trucker__fw-400 trucker__deep-sea-blue">Notícias</span>
                            </div>
                            <h2 class="trucker__fast-box-title trucker__fast-box-title-blog-standard wow img-custom-anim-left trucker__fs-35 trucker__fw-400 trucker__deep-sea-blue trucker__fm-jost">
                                <a href="{{ $post->url() }}" class="ed-link-inherit">{{ $post->title }}</a>
                            </h2>
                            @if ($post->excerpt)
                                <p class="trucker__fast-box-peragraph trucker__fs-16 trucker__fw-400 trucker__gray trucker__fm-jost">{{ $post->excerpt }}</p>
                            @endif
                            <div class="trucker__blog-standard-btn">
                                <a href="{{ $post->url() }}" class="trucker__btn-style-1">Ler notícia <i class="fa-light fa-arrow-up-right" aria-hidden="true"></i></a>
                            </div>
                        </article>
                    @empty
                        <div class="trucker__fast-box-blog-details ed-empty-box">
                            <span class="ed-empty-box__icon" aria-hidden="true"><i class="fa-light fa-newspaper"></i></span>
                            <h2 class="trucker__fast-box-title trucker__fs-35 trucker__fw-700 trucker__deep-sea-blue">Ainda sem notícias publicadas</h2>
                            <p class="trucker__fast-box-peragraph trucker__fs-16 trucker__fw-400 trucker__gray">As novidades e os comunicados da {{ setting('company.name', 'EDROLAINE') }} serão publicados aqui. Para qualquer informação, contacte-nos.</p>
                            <div class="ed-section-actions ed-section-actions--left">
                                <a href="{{ route('contact') }}" class="trucker__btn-style-1">Contactos <i class="fa-light fa-arrow-up-right" aria-hidden="true"></i></a>
                            </div>
                        </div>
                    @endforelse

                    {{ $posts->links('site.partials.pagination') }}

                    @if ($page?->body)
                        <div class="ed-prose trucker__fs-16 trucker__gray">{!! $page->body !!}</div>
                    @endif
                </div>

                @include('site.partials.sidebar', ['communication' => 'news'])
            </div>
        </div>
    </section>
    <!-- End Blog Standard Area -->
@endsection
