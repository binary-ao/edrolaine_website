{{--
    10. Planos — Trucker Home 1 (trucker__pricing-area-home-1). Conteúdos › Planos (EXEMPLO até ser validado).
    Nome (título), preço (valor), período (subtítulo), características (corpo, uma por linha), botão.
--}}
@php($anim = ['img-custom-anim-left', 'img-custom-anim-top', 'img-custom-anim-right'])
<!-- Start Pricing Area -->
<section class="trucker__pricing-area-home-1">
    <div class="trucker__container">
        <div class="trucker__pricing-wrapper">
            <div class="trucker__title-wrapper">
                <p class="trucker__align-center trucker__sub-titel wow img-custom-anim-left">{{ setting('home.pricing_eyebrow') }}</p>
                <h2 class="trucker__main-title trucker__align-center wow img-custom-anim-right">{{ setting('home.pricing_title') }}</h2>
            </div>
            <div class="trucker__pricing-inner wow fadeInRight">
                @foreach ($plans as $plan)
                    <div class="trucker__pricing-itme">
                        <x-img :media="$plan->media ?? $services->get($loop->index)?->primaryImage()" :alt="$plan->title" variant="thumb" sizes="380px" class="wow img-custom-anim-top ed-cover-img ed-cover-img--price" />
                        <h3 class="trucker__pricng-title trucker__fs-35 trucker__fw-700 {{ $loop->first ? 'trucker__deep-sea-blue' : 'trucker__green' }} wow {{ $anim[$loop->index % 3] }}">{{ $plan->title }}</h3>
                        @if ($plan->value)
                            <p class="trucker__price trucker__fs-44 trucker__fw-700 trucker__deep-sea-blue wow img-custom-anim-right">{{ $plan->value }}@if ($plan->subtitle) <span class="trucker__item-date trucker__fs-20 trucker__fw-400 trucker__fm-jost trucker__deep-sea-blue">{{ $plan->subtitle }}</span>@endif</p>
                        @endif
                        @if ($plan->bodyLines())
                            <ul class="trucker__price-plan-option-wrapper wow img-custom-anim-top">
                                @foreach ($plan->bodyLines() as $line)
                                    <li class="trucker__price-plan-option">
                                        <span class="turcker__price-plan-icon">@include('site.svg.price-check')</span>
                                        <span class="trucker__price-plan-option-name">{{ $line }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                        <div class="trucker__pricing-btn wow img-custom-anim-right">
                            <a href="{{ $plan->href() ?? route('quotation') }}" class="trucker__btn-style-1 trucker__item-order-btn">{{ $plan->link_label ?: 'Pedir proposta' }}</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
<!-- End Pricing Area -->
