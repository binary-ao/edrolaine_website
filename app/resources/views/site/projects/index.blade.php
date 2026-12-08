{{--
    Projectos — estrutura da página "Blog Standard" do template Trucker (blog-standard.html):
    breadcrumb › lista de entradas (fast-box-blog-standard) + barra lateral com as categorias.
    Os projectos marcados como ilustrativos são sempre identificados.
--}}
@extends('site.layouts.app')

@section('content')
    <x-page-hero :title="$page?->title ?? 'Projectos'" :image="$page?->image" :crumbs="$current ? ['Projectos' => route('projects.index'), $current->name => null] : ['Projectos' => null]" />

    <!-- Start Blog Standard Area -->
    <section class="trucker__blog-details-area">
        <div class="trucker__container">
            <div class="trucker__blog-details-wrapper">
                <div class="trucker__blog-details-left-site">
                    @if ($page?->excerpt && ! $current && $projects->onFirstPage())
                        <div class="trucker__blog-starndard-quets-wrapper">
                            <span class="trucker__blog-standard-quets-icon wow img-custom-anim-top">@include('site.svg.quote')</span>
                            <p class="trucker__fs-16 trucker__fw-400 trucker__fm-jost trucker__deep-sea-blue trucker__blog-standard-quets-pera wow img-custom-anim-left">{{ $page->excerpt }}</p>
                            <h2 class="trucker__blog-standard-quets-writer-name trucker__fs-24 trucker__fw-700 trucker__green"><span class="trucker__blog-standard-quets-name-line"></span>{{ setting('company.name', 'EDROLAINE') }}</h2>
                        </div>
                    @endif

                    @forelse ($projects as $project)
                        @php($cover = $project->primaryImage())
                        <article class="trucker__fast-box-blog-details trucker__fast-box-blog-standard">
                            @if ($cover)
                                <div class="trucker__img-blog-standard-wrapper ed-illustrative">
                                    <a href="{{ route('projects.show', $project->slug) }}" tabindex="-1" aria-hidden="true">
                                        <x-img :media="$cover" :alt="$project->title" sizes="(min-width: 992px) 830px, 100vw" class="ed-cover-img ed-cover-img--detail wow img-custom-anim-right" />
                                    </a>
                                    @if ($project->is_illustrative || $cover->is_placeholder)<span class="ed-illustrative-tag">Imagem ilustrativa</span>@endif
                                </div>
                            @endif
                            <div class="trucker__blog-standard-meta-wrapper">
                                @foreach (array_values(array_filter([$project->category?->name, $project->period(), $project->location])) as $meta)
                                    @if (! $loop->first)<span class="trucker__blog-standard-meta trucker__fs-17 trucker__fw-400 trucker__deep-sea-blue" aria-hidden="true">/</span>@endif
                                    <span class="trucker__blog-standard-meta trucker__fs-17 trucker__fw-400 trucker__deep-sea-blue">{{ $meta }}</span>
                                @endforeach
                            </div>
                            <h2 class="trucker__fast-box-title trucker__fast-box-title-blog-standard wow img-custom-anim-left trucker__fs-35 trucker__fw-400 trucker__deep-sea-blue trucker__fm-jost">
                                <a href="{{ route('projects.show', $project->slug) }}" class="ed-link-inherit">{{ $project->title }}</a>
                            </h2>
                            @if ($project->excerpt)
                                <p class="trucker__fast-box-peragraph trucker__fs-16 trucker__fw-400 trucker__gray trucker__fm-jost">{{ $project->excerpt }}</p>
                            @endif
                            <div class="trucker__blog-standard-btn">
                                <a href="{{ route('projects.show', $project->slug) }}" class="trucker__btn-style-1">Ver projecto <i class="fa-light fa-arrow-up-right" aria-hidden="true"></i></a>
                            </div>
                        </article>
                    @empty
                        <div class="trucker__fast-box-blog-details ed-empty-box">
                            <span class="ed-empty-box__icon" aria-hidden="true"><i class="fa-light fa-folder-open"></i></span>
                            <h2 class="trucker__fast-box-title trucker__fs-35 trucker__fw-700 trucker__deep-sea-blue">Portfólio em preparação</h2>
                            <p class="trucker__fast-box-peragraph trucker__fs-16 trucker__fw-400 trucker__gray">Estamos a reunir a documentação e as fotografias dos fornecimentos e serviços realizados. Entretanto, conheça os nossos serviços ou peça uma proposta.</p>
                            <div class="ed-section-actions ed-section-actions--left">
                                <a href="{{ route('services.index') }}" class="trucker__btn-style-1">Ver serviços <i class="fa-light fa-arrow-up-right" aria-hidden="true"></i></a>
                            </div>
                        </div>
                    @endforelse

                    {{ $projects->links('site.partials.pagination') }}

                    @if ($page?->body)
                        <div class="ed-prose trucker__fs-16 trucker__gray">{!! $page->body !!}</div>
                    @endif
                </div>

                @include('site.partials.sidebar', ['projectCategories' => $categories, 'currentCategory' => $current])
            </div>
        </div>
    </section>
    <!-- End Blog Standard Area -->
@endsection
