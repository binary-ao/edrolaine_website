{{--
    Perguntas frequentes — Trucker Home 1 (trucker__faq-area-home-1). Homepage e Sobre nós.
    Conteúdos › Perguntas frequentes. A primeira resposta começa aberta, como no template.
    Variáveis: $faqs, $title.
--}}
@php
    $faqImage = setting_media('home.faq_image');
    $phone = setting('contact.phone');
@endphp
<!-- Start Faq Area -->
<section class="trucker__faq-area-home-1">
    <div class="trucker__faq-wrapper">
        <div class="trucker__faq-left">
            <div class="trucker__faq-left-wrapper">
                <div class="trucker__faq-title">
                    <h2 class="trucker__fs-47 trucker__fw-700 trucker__deep-sea-blue wow img-custom-anim-left">{{ $title }}</h2>
                </div>
                <div class="trucker__faq-inner">
                    <div class="trucker__faq-style-1">
                        @foreach ($faqs as $faq)
                            <div class="trucker__faq-item wow {{ ['img-custom-anim-left', 'img-custom-anim-right', 'img-custom-anim-top'][$loop->index % 3] }}">
                                <div class="trucker__faq-question" role="button" tabindex="0" aria-expanded="{{ $loop->first ? 'true' : 'false' }}" aria-controls="faq-{{ $faq->id }}">
                                    <h3 class="trucker__fs-18 trucker__fw-700 trucker__deep-sea-blue">{{ $faq->title }}</h3>
                                    <span class="trucker__icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" @class(['trucker__eye-icon', 'trucker__hidden' => $loop->first]) viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                        <svg xmlns="http://www.w3.org/2000/svg" @class(['trucker__eye-off-icon', 'trucker__hidden' => ! $loop->first]) viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>
                                    </span>
                                </div>
                                <div class="trucker__faq-answer" id="faq-{{ $faq->id }}" @if ($loop->first) style="display: block;" @endif>
                                    <p class="trucker__fs-16 trucker__fw-500 trucker__gray">{!! nl2br(e($faq->body)) !!}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        <div class="trucker__faq-right">
            <x-img :media="$faqImage" fallback="assets/img/faq.jpg" alt="Equipa a preparar mercadorias para entrega" sizes="(max-width: 1199px) 100vw, 50vw" class="wow img-custom-anim-left ed-cover-img ed-cover-img--faq" />
            <div class="trucker__faq-contact wow img-custom-anim-top">
                <img src="{{ asset('assets/trucker/images/icon/faq-icon-home-1.png') }}" alt="" class="trucker__faq-icon" width="80" height="80" loading="lazy">
                <span class="trucker__support-text trucker__fs-24 trucker__fw-500 trucker__white">{{ setting('home.faq_box_title', 'Atendimento ao cliente') }}</span>
                @if ($phone)<a href="tel:{{ phone_href($phone) }}" class="trucker__faq-phone-number trucker__white trucker__fs-24 trucker__fw-500">{{ $phone }}</a>@endif
                <div class="trucker__faq-send-btn-wrapper">
                    <a href="{{ route('contact') }}" class="trucker__btn-style-1 trucker__faq-send-btn">Enviar mensagem <i class="fa-light fa-arrow-up-right" aria-hidden="true"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- End Faq Area -->
