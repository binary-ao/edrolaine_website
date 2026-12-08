{{--
    8. Como trabalhamos — Trucker Home 1 (trucker__work-system-home-1). Quatro etapas de Conteúdos › Como trabalhamos.
    Os ícones são os do template (recoloridos com a cor da marca).
--}}
<!-- Start Work System -->
<section class="trucker__work-system-home-1">
    <div class="trucker__container">
        <div class="trucker__work-system-wrapper">
            <div class="trucker__title-wrapper">
                <p class="trucker__align-center trucker__sub-titel wow img-custom-anim-left">{{ setting('home.process_eyebrow') }}</p>
                <h2 class="trucker__main-title trucker__align-center wow img-custom-anim-right">{{ setting('home.process_title') }}</h2>
            </div>
            <div class="trucker__work-system-main-wrapper">
                <span class="trucker__work-system-shep" aria-hidden="true">@include('site.svg.work-shape')</span>
                <div class="trucker__work-system-inner">
                    @foreach ($process as $step)
                        <div class="trucker__work-system-item">
                            <div class="trucker__work-system-icon-box">
                                <img src="{{ asset('assets/trucker/images/icon/work-system-'.(($loop->index % 4) + 1).'-home-1.png') }}" alt="" width="55" height="52" loading="lazy">
                            </div>
                            <h3 class="trucker__work-system-title"><a href="{{ $step->href() ?? route('quotation') }}" class="trucker__fs-24 trucker__fw-700 trucker__deep-sea-blue">{{ $step->title }}</a></h3>
                            @if ($step->body)<p class="trucker__work-system-peragraph trucker__gray trucker__fs-16 trucker__fw-400">{{ $step->body }}</p>@endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
<!-- End Work System -->
