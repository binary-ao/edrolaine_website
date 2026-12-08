{{--
    Listagem de clientes / parceiros — grelha "feature-area-home-2" do template (a mesma da página Serviços).
    Parâmetros: $eyebrow, $title, $intro, $cards (array de parâmetros para site.partials.org-card), $empty, $page.
--}}
<!-- Start Feature Area -->
<section class="trucker__feature-area-home-2">
    <div class="trucker__container">
        <div class="trucker__feature-wrapper">
            <div class="trucker__title-wrapper">
                <p class="trucker__align-center trucker__sub-titel wow img-custom-anim-left">{{ $eyebrow }}</p>
                <h2 class="trucker__main-title trucker__align-center wow img-custom-anim-right">{{ $title }}</h2>
                @if ($intro)
                    <p class="ed-section-intro trucker__fs-18 trucker__fw-400 trucker__gray wow img-custom-anim-top">{{ $intro }}</p>
                @endif
            </div>

            @if ($cards)
                <div class="trucker__feature-inner">
                    @foreach ($cards as $card)
                        @include('site.partials.org-card', $card + ['index' => $loop->index])
                    @endforeach
                </div>
            @else
                <p class="ed-empty trucker__fs-18 trucker__gray">{{ $empty }}</p>
            @endif

            @if ($page?->body)
                <div class="ed-prose ed-prose--center">{!! $page->body !!}</div>
            @endif

            <div class="ed-section-actions wow img-custom-anim-top">
                <a href="{{ route('contact') }}" class="trucker__btn-style-1">Fale connosco <i class="fa-light fa-arrow-up-right" aria-hidden="true"></i></a>
            </div>
        </div>
    </div>
</section>
<!-- End Feature Area -->
