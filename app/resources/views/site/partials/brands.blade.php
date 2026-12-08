{{--
    Faixa de marcas — Trucker Home 1 (trucker__brand-area-home-1, carrossel Swiper "trucker__barnd-item-home").
    Parceiros e clientes em destaque. Sem logótipo oficial aparece o nome em texto (nunca um logótipo inventado).
    O carrossel do template usa loop com 5 por vista: a lista repete-se até ter itens suficientes.
--}}
@php
    $slidesList = $brands->values();
    while ($slidesList->isNotEmpty() && $slidesList->count() < 10) {
        $slidesList = $slidesList->concat($brands);
    }
@endphp
<!-- Start Brand Area -->
<div class="trucker__brand-area-home-1" role="region" aria-label="Parceiros e clientes">
    <div class="trucker__container">
        <div class="swiper trucker__barnd-item-home">
            <div class="swiper-wrapper">
                @foreach ($slidesList as $brand)
                    <div class="swiper-slide" @if ($loop->index >= $brands->count()) aria-hidden="true" @endif>
                        <div class="trucker__brand-item">
                            @if ($brand['logo'])
                                <img src="{{ $brand['logo']->url() }}" alt="{{ $brand['name'] }}" loading="lazy" class="ed-brand-logo">
                            @else
                                <span class="ed-brand-name">{{ $brand['name'] }}</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
<!-- End Brand Area -->
