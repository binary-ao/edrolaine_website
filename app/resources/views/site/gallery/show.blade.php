{{--
    Álbum da galeria — estrutura da página "Blog Details" do template Trucker (blog-details.html):
    descrição (fast-box) › fotografias com ampliação (second-box) › outros álbuns (third-box) + barra lateral.
--}}
@extends('site.layouts.app')

@section('content')
    @php($photos = $album->gallery->filter(fn ($g) => $g->media)->values())

    <x-page-hero :title="$album->title" :image="$album->primaryImage()" :crumbs="['Galeria' => route('gallery.index'), $album->title => null]" />

    <!-- Start Blog Details Area -->
    <section class="trucker__blog-details-area">
        <div class="trucker__container">
            <div class="trucker__blog-details-wrapper">
                <div class="trucker__blog-details-left-site">
                    <div class="trucker__fast-box-blog-details">
                        <div class="trucker__blog-standard-meta-wrapper">
                            @foreach (array_values(array_filter([$photos->count().' '.($photos->count() === 1 ? 'fotografia' : 'fotografias'), $album->dateLabel(), $album->location])) as $meta)
                                @if (! $loop->first)<span class="trucker__blog-standard-meta trucker__fs-17 trucker__fw-400 trucker__deep-sea-blue" aria-hidden="true">/</span>@endif
                                <span class="trucker__blog-standard-meta trucker__fs-17 trucker__fw-400 trucker__deep-sea-blue">{{ $meta }}</span>
                            @endforeach
                        </div>
                        <h2 class="trucker__fast-box-title wow img-custom-anim-left trucker__fs-45 trucker__fw-700 trucker__deep-sea-blue">{{ $album->title }}</h2>
                        @if ($album->description)
                            <p class="trucker__fast-box-peragraph trucker__fs-16 trucker__fw-400 trucker__gray trucker__fm-jost">{!! nl2br(e($album->description)) !!}</p>
                        @endif
                    </div>

                    <div class="trucker__second-box-blog-details" data-gallery>
                        <div class="trucker__second-box-two-img-wrapper ed-two-img">
                            @foreach ($photos as $image)
                                <a href="{{ $image->media->url() }}" data-gallery-item title="{{ $image->caption ?: $album->title }}" class="ed-illustrative wow {{ $loop->odd ? 'img-custom-anim-left' : 'img-custom-anim-right' }}">
                                    <x-img :media="$image->media" :alt="$image->caption ?: $image->media->alt ?: $album->title" sizes="(min-width: 992px) 400px, 50vw" class="ed-cover-img ed-cover-img--pair" />
                                    @if ($image->media->is_placeholder)<span class="ed-illustrative-tag">Imagem ilustrativa</span>@endif
                                </a>
                            @endforeach
                        </div>
                        <p class="ed-gallery-hint trucker__fs-15 trucker__gray"><i class="fa-light fa-magnifying-glass-plus" aria-hidden="true"></i> Clique numa fotografia para a ampliar.</p>
                    </div>

                    <div class="trucker__third-box-blog-details">
                        @if ($others->isNotEmpty())
                            <div class="trucker__third-box-wrapper">
                                <h3 class="trucker__third-box-title trucker__fs-24 trucker__fw-500 trucker__deep-sea-blue">Outros álbuns</h3>
                                <ul class="ed-related-list">
                                    @foreach ($others as $item)
                                        <li><a href="{{ $item->url() }}"><i class="fa-light fa-arrow-right" aria-hidden="true"></i> {{ $item->title }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <div class="trucker__third-box-wrapper">
                            <h3 class="trucker__third-box-title trucker__fs-24 trucker__fw-500 trucker__deep-sea-blue">Fale connosco</h3>
                            <p class="trucker__third-box-peragraph trucker__fs-16 trucker__fw-400 trucker__gray">Saiba como podemos apoiar a sua instituição.</p>
                            <a href="{{ route('contact') }}" class="trucker__btn-style-1 ed-mt-20">Contactos <i class="fa-light fa-arrow-up-right" aria-hidden="true"></i></a>
                        </div>
                    </div>
                </div>

                @include('site.partials.sidebar', ['communication' => 'gallery'])
            </div>
        </div>
    </section>
    <!-- End Blog Details Area -->
@endsection
