{{--
    Testemunhos — Trucker Home 1 (trucker__testimonial-area-home-1). Homepage e Sobre nós.
    Só aparecem testemunhos publicados com autorização do autor (ou os textos de exemplo, enquanto existirem).
    Variáveis: $testimonials, $eyebrow, $title.
--}}
@php($anim = ['img-custom-anim-left', 'img-custom-anim-right', 'img-custom-anim-top'])
<!-- Start Testimonial Area -->
<section class="trucker__testimonial-area-home-1">
    <div class="trucker__container">
        <div class="trucker__testimonial-wrapper">
            <div class="trucker__title-wrapper">
                @if ($eyebrow)<p class="trucker__align-center trucker__sub-titel wow img-custom-anim-left">{{ $eyebrow }}</p>@endif
                <h2 class="trucker__main-title trucker__align-center wow img-custom-anim-right">{{ $title }}</h2>
            </div>
            <div class="trucker__testimonial-inner">
                @foreach ($testimonials as $testimonial)
                    <figure class="trucker__testimonial-item wow {{ $anim[$loop->index % 3] }}">
                        <blockquote class="trucker__client-comment trucker__fs-16 trucker__fw-400 trucker__gray">{{ $testimonial->quote }}</blockquote>
                        <figcaption class="trucker__client-info">
                            <div class="trucker__client-picture">
                                <x-img :media="$testimonial->photo" fallback="assets/img/equipa-exemplo.png" alt="" variant="thumb" sizes="60px" class="ed-cover-img ed-cover-img--client" />
                                <div class="trucker__client-name-regi">
                                    <p class="trucker__client-name trucker__glow-black trucker__fs-24 trucker__fw-700">{{ $testimonial->author_name }}</p>
                                    <span class="trucker__client-regi trucker__fs-16 trucker__fw-500 trucker__gray">{{ collect([$testimonial->author_role, $testimonial->organization])->filter()->implode(', ') }}</span>
                                </div>
                            </div>
                            <span class="turcker__client-quets">@include('site.svg.quote')</span>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </div>
</section>
<!-- End Testimonial Area -->
