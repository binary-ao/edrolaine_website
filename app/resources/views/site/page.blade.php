{{--
    Página livre (ex.: política de privacidade) — estrutura da página "Blog Details" do template Trucker:
    breadcrumb › conteúdo (fast-box) + barra lateral.
--}}
@extends('site.layouts.app')

@section('content')
    <x-page-hero :title="$page->title" :image="$page->image" :crumbs="[$page->title => null]" />

    <!-- Start Blog Details Area -->
    <section class="trucker__blog-details-area">
        <div class="trucker__container">
            <div class="trucker__blog-details-wrapper">
                <article class="trucker__blog-details-left-site">
                    <div class="trucker__fast-box-blog-details">
                        @if ($page->subtitle)
                            <h2 class="trucker__fast-box-title ed-mt-0 trucker__fs-35 trucker__fw-700 trucker__deep-sea-blue">{{ $page->subtitle }}</h2>
                        @endif
                        @if ($page->excerpt)
                            <p class="trucker__fast-box-peragraph trucker__fs-18 trucker__fw-500 trucker__deep-sea-blue trucker__fm-jost">{{ $page->excerpt }}</p>
                        @endif
                        <div class="ed-prose trucker__fs-16 trucker__gray">{!! $page->body !!}</div>
                        <p class="ed-updated trucker__fs-15 trucker__gray"><i class="fa-light fa-calendar" aria-hidden="true"></i> Última actualização: {{ $page->updated_at->translatedFormat('d \d\e F \d\e Y') }}</p>
                    </div>
                </article>

                @include('site.partials.sidebar')
            </div>
        </div>
    </section>
    <!-- End Blog Details Area -->
@endsection
