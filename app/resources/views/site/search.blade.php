{{--
    Pesquisa — estrutura da página "Blog Standard" do template Trucker:
    breadcrumb › resultados (fast-box-blog-standard, versão compacta) + barra lateral.
--}}
@extends('site.layouts.app')

@section('content')
    <x-page-hero title="Pesquisa" :crumbs="['Pesquisa' => null]" />

    <!-- Start Blog Standard Area -->
    <section class="trucker__blog-details-area">
        <div class="trucker__container">
            <div class="trucker__blog-details-wrapper">
                <div class="trucker__blog-details-left-site">
                    <form action="{{ route('search') }}" method="get" role="search" class="ed-search-form">
                        <label for="search-page-q" class="visually-hidden">Termo de pesquisa</label>
                        <input type="search" id="search-page-q" name="q" value="{{ $term }}" placeholder="Pesquisar serviços, projectos e páginas" minlength="2" maxlength="80" required>
                        <button type="submit" class="trucker__btn-style-1">Pesquisar <i class="fa-light fa-magnifying-glass" aria-hidden="true"></i></button>
                    </form>

                    @if ($term === '')
                        <p class="ed-search-summary trucker__fs-18 trucker__gray">Indique um termo para pesquisar no site.</p>
                    @elseif (mb_strlen($term) < 2)
                        <p class="ed-search-summary trucker__fs-18 trucker__gray">Indique pelo menos 2 caracteres.</p>
                    @else
                        <p class="ed-search-summary trucker__fs-18 trucker__gray" role="status">
                            {{ $results->count() === 1 ? '1 resultado' : $results->count().' resultados' }} para <strong class="trucker__deep-sea-blue">«{{ $term }}»</strong>
                        </p>
                    @endif

                    @foreach ($results as $result)
                        <article class="ed-search-result {{ $result['image'] ? '' : 'ed-search-result--no-image' }}">
                            @if ($result['image'])
                                <a href="{{ $result['url'] }}" class="ed-search-result__img" tabindex="-1" aria-hidden="true">
                                    <x-img :media="$result['image']" alt="" variant="thumb" sizes="220px" class="ed-cover-img" />
                                </a>
                            @endif
                            <div>
                                <div class="trucker__blog-standard-meta-wrapper">
                                    <span class="trucker__blog-standard-meta trucker__fs-15 trucker__fw-500 trucker__green">{{ $result['type'] }}</span>
                                </div>
                                <h2 class="trucker__fs-24 trucker__fw-600 trucker__deep-sea-blue trucker__fm-jost"><a href="{{ $result['url'] }}" class="ed-link-inherit">{{ $result['title'] }}</a></h2>
                                @if ($result['excerpt'])<p class="trucker__fs-16 trucker__gray">{{ \Illuminate\Support\Str::limit($result['excerpt'], 180) }}</p>@endif
                            </div>
                        </article>
                    @endforeach

                    @if (mb_strlen($term) >= 2 && $results->isEmpty())
                        <div class="trucker__fast-box-blog-details ed-empty-box">
                            <span class="ed-empty-box__icon" aria-hidden="true"><i class="fa-light fa-magnifying-glass"></i></span>
                            <h2 class="trucker__fast-box-title trucker__fs-35 trucker__fw-700 trucker__deep-sea-blue">Sem resultados</h2>
                            <p class="trucker__fast-box-peragraph trucker__fs-16 trucker__gray">Experimente outro termo, consulte a lista de serviços ou contacte-nos directamente.</p>
                            <div class="ed-section-actions ed-section-actions--left">
                                <a href="{{ route('services.index') }}" class="trucker__btn-style-1">Ver serviços <i class="fa-light fa-arrow-up-right" aria-hidden="true"></i></a>
                            </div>
                        </div>
                    @endif
                </div>

                @include('site.partials.sidebar')
            </div>
        </div>
    </section>
    <!-- End Blog Standard Area -->
@endsection
