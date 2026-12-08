{{--
    4. Áreas de actuação — Trucker Home 1 (trucker__transport-system-home-1).
    Três cartões = categorias de serviços de primeiro nível (Logística, Fornecimento, Serviços gerais).
--}}
@php
    $anims = ['img-custom-anim-left', 'img-custom-anim-right', 'img-custom-anim-top'];
@endphp
<!-- Start Transport System Area -->
<section class="trucker__transport-system-home-1" id="areas">
    <div class="trucker__container">
        <div class="trucker__transport-system-wrapper">
            <div class="trucker__title-wrapper">
                <p class="trucker__align-center trucker__sub-titel wow img-custom-anim-left">{{ setting('home.areas_eyebrow') }}</p>
                <h2 class="trucker__main-title trucker__align-center wow img-custom-anim-right">{{ setting('home.areas_title') }}</h2>
            </div>
            <div class="trucker__transport-system-inner">
                @foreach ($areas->take(3) as $area)
                    @php
                        $first = $area->publishedServices->first();
                        $image = $area->publishedServices->map->primaryImage()->filter()->first();
                        $url = $area->publishedServices->count() === 1 ? route('services.show', $first->slug) : route('services.index').'#'.$area->slug;
                        $text = $area->description ?: $area->publishedServices->pluck('title')->implode(' · ');
                    @endphp
                    <div class="trucker__transport-system-item">
                        <x-img :media="$image" variant="thumb" :alt="$area->name" sizes="(max-width: 767px) 100vw, 416px" class="wow {{ $anims[$loop->index % 3] }} ed-cover-img ed-cover-img--transport" />
                        @if ($image?->is_placeholder)<span class="ed-illustrative-tag">Imagem ilustrativa</span>@endif
                        <div class="trucker__transport-system-item-text-box">
                            <img src="{{ asset('assets/trucker/images/home-1/transport-shape.png') }}" alt="" class="trucker__transport-shep-hover" width="382" height="140" loading="lazy">
                            <img src="{{ asset('assets/trucker/images/home-1/transport-shape-1.png') }}" alt="" class="trucker__transport-shep" width="382" height="140" loading="lazy">
                            <div class="trucker__transport-system-item-text-info">
                                <h3 class="trucker__transport-system-title trucker__fs-24 trucker__fw-700 trucker__deep-sea-blue"><a href="{{ $url }}" class="trucker__deep-sea-blue">{{ $area->name }}</a></h3>
                                <p class="trucker__transport-system-peragraph trucker__fs-16 trucker__fw-400 trucker__gray">{{ \Illuminate\Support\Str::limit($text, 75) }}</p>
                                <span class="trucker__transport-system-icon"><i class="{{ $first->iconClass() }} ed-fa-icon" aria-hidden="true"></i></span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
<!-- End Transport System Area -->
