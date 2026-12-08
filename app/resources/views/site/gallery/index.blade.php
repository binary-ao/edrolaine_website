{{--
    Galeria — grelha de álbuns com a estrutura da página "Team" do template Trucker
    (trucker__team-area-home-1 trucker__team-area-inner-page): imagem, título e legenda; o cartão do meio inverte a ordem.
    Álbuns: CMS › Galeria. Título, introdução e imagem do cabeçalho: Páginas › Galeria.
--}}
@extends('site.layouts.app')

@section('content')
    <x-page-hero :title="$page?->title ?? 'Galeria'" :image="$page?->image" :crumbs="['Galeria' => null]" />

    <!-- Start Team Area (álbuns) -->
    <section class="trucker__team-area-home-1 trucker__team-area-inner-page ed-gallery-area">
        <div class="trucker__container">
            <div class="trucker__team-wrapper">
                <div class="trucker__title-wrapper">
                    <p class="trucker__align-center trucker__sub-titel wow img-custom-anim-left">Galeria</p>
                    <h2 class="trucker__main-title trucker__align-center wow img-custom-anim-right">{{ $page?->subtitle ?: 'As nossas actividades em imagens' }}</h2>
                    @if ($page?->excerpt)
                        <p class="ed-section-intro trucker__fs-18 trucker__fw-400 trucker__gray">{{ $page->excerpt }}</p>
                    @endif
                </div>

                @if ($albums->isEmpty())
                    <div class="trucker__fast-box-blog-details ed-empty-box ed-empty-box--center">
                        <span class="ed-empty-box__icon" aria-hidden="true"><i class="fa-light fa-images"></i></span>
                        <h2 class="trucker__fast-box-title trucker__fs-35 trucker__fw-700 trucker__deep-sea-blue">Galeria em preparação</h2>
                        <p class="trucker__fast-box-peragraph trucker__fs-16 trucker__fw-400 trucker__gray">Em breve publicaremos aqui fotografias das nossas actividades.</p>
                    </div>
                @else
                    <div class="trucker__team-inner">
                        @foreach ($albums as $album)
                            @php($mid = $loop->index % 3 === 1)
                            @php($cover = $album->primaryImage())
                            <div @class(['trucker__team-item', 'trucker__team-item-mid' => $mid, 'wow', 'fadeInUp'])>
                                @unless ($mid)@include('site.gallery.album-picture')@endunless
                                <div class="trucker__team-info">
                                    <div class="trucker__team-name-regi">
                                        <h3 class="trucker__team-member-name"><a href="{{ $album->url() }}" class="trucker__fs-24 trucker__fw-700 trucker__deep-sea-blue">{{ $album->title }}</a></h3>
                                        <span class="trucker__team-member-regi trucker__fs-16 trucker__fw-400 trucker__gray">{{ collect([$album->gallery_count.' '.($album->gallery_count === 1 ? 'fotografia' : 'fotografias'), $album->dateLabel()])->filter()->implode(' · ') }}</span>
                                    </div>
                                    <div class="trucker__team-member-info">
                                        <a href="{{ $album->url() }}" class="trucker__team-member-social-media-share-btn" aria-label="Ver o álbum {{ $album->title }}"><i class="fa-light fa-images" aria-hidden="true"></i></a>
                                    </div>
                                </div>
                                @if ($mid)@include('site.gallery.album-picture')@endif
                            </div>
                        @endforeach
                    </div>
                    {{ $albums->links('site.partials.pagination') }}
                @endif
            </div>
        </div>
    </section>
    <!-- End Team Area -->
@endsection
