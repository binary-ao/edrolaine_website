{{--
    Contactos — estrutura da página "Contact" do template Trucker (contact.html):
    breadcrumb › cartões de contacto (all-contact-area) › formulário (contact-form-area) › mapa (office-map-area).
    Dados: Configurações › Contactos. Título do formulário: Páginas › Contactos (subtítulo e resumo).
--}}
@extends('site.layouts.app')

@section('content')
    <x-page-hero :title="$page?->title ?? 'Contactos'" :image="$page?->image" :crumbs="['Contactos' => null]" />

    @php
        $phone = setting('contact.phone');
        $email = setting('contact.email');
        $address = setting('contact.address');
        $hours = setting('contact.hours');
        $anim = ['img-custom-anim-left', 'img-custom-anim-top', 'img-custom-anim-right', 'img-custom-anim-top'];
        $i = 0;
    @endphp

    <!-- Start All Contact Info Area -->
    <div class="trucker__all-contact-area">
        <div class="trucker__container">
            <div class="trucker__all-contact-wrapper">
                @if ($phone)
                    <div class="trucker__all-contact-item wow {{ $anim[$i++ % 4] }}">
                        <img src="{{ asset('assets/trucker/images/icon/contact-1.png') }}" alt="" width="120" height="120">
                        <h2 class="trucker__all-contact-title trucker__fs-24 trucker__fw-600 trucker__deep-sea-blue">Telefone</h2>
                        <a href="tel:{{ phone_href($phone) }}" class="trucker__contact-text trucker__fs-18 trucker__fw-400 trucker__gray">{{ $phone }}</a>
                        @if (setting('contact.phone_secondary'))
                            <a href="tel:{{ phone_href(setting('contact.phone_secondary')) }}" class="trucker__contact-text trucker__fs-18 trucker__fw-400 trucker__gray">{{ setting('contact.phone_secondary') }}</a>
                        @elseif ($wa = whatsapp_url())
                            <a href="{{ $wa }}" class="trucker__contact-text trucker__fs-18 trucker__fw-400 trucker__gray" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp</a>
                        @endif
                    </div>
                @endif
                @if ($email)
                    <div class="trucker__all-contact-item wow {{ $anim[$i++ % 4] }}">
                        <img src="{{ asset('assets/trucker/images/icon/contact-2.png') }}" alt="" width="120" height="120">
                        <h2 class="trucker__all-contact-title trucker__fs-24 trucker__fw-600 trucker__deep-sea-blue">E-mail</h2>
                        <a href="mailto:{{ $email }}" class="trucker__contact-text trucker__fs-18 trucker__fw-400 trucker__gray">{{ $email }}</a>
                        @if (setting('contact.website'))
                            <a href="{{ link_url('https://'.preg_replace('#^https?://#', '', setting('contact.website'))) }}" class="trucker__contact-text trucker__fs-18 trucker__fw-400 trucker__gray">{{ setting('contact.website') }}</a>
                        @endif
                    </div>
                @endif
                @if ($address)
                    <div class="trucker__all-contact-item wow {{ $anim[$i++ % 4] }}">
                        <img src="{{ asset('assets/trucker/images/icon/contact-3.png') }}" alt="" width="120" height="120">
                        <h2 class="trucker__all-contact-title trucker__fs-24 trucker__fw-600 trucker__deep-sea-blue">Endereço</h2>
                        <address class="trucker__contact-text-adress trucker__fs-18 trucker__fw-400 trucker__gray text-center">{!! nl2br(e($address)) !!}</address>
                    </div>
                @endif
                <div class="trucker__all-contact-item wow {{ $anim[$i++ % 4] }}">
                    <img src="{{ asset('assets/trucker/images/icon/contact-4.png') }}" alt="" width="120" height="120">
                    <h2 class="trucker__all-contact-title trucker__fs-24 trucker__fw-600 trucker__deep-sea-blue">Horário</h2>
                    @if ($hours)
                        <span class="trucker__contact-text-day trucker__fs-18 trucker__fw-400 trucker__gray text-center">{{ $hours }}</span>
                    @else
                        <span class="trucker__contact-text-day trucker__fs-18 trucker__fw-400 trucker__gray text-center">Contacte-nos por telefone ou e-mail</span>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <!-- End All Contact Info Area -->

    <!-- Start Contact Form Area -->
    <section class="trucker__contact-form-area" id="formulario">
        <div class="trucker__container">
            <div class="trucker__contact-form-wrapper">
                <div class="trucker__title-wrapper">
                    <h2 class="trucker__main-title trucker__align-center wow img-custom-anim-right">{{ $page?->subtitle ?: 'Envie-nos uma mensagem' }}</h2>
                    <p class="ed-section-intro trucker__fs-18 trucker__fw-400 trucker__gray">
                        @if ($page?->excerpt)
                            {{ $page->excerpt }}
                        @else
                            Para pedidos comerciais, use o formulário de <a href="{{ route('quotation') }}" class="ed-text-link">pedido de proposta</a>.
                        @endif
                    </p>
                    <div class="trucker__contact-form-inner">
                        @include('site.partials.form-alerts', ['successTitle' => 'Mensagem enviada.', 'successText' => 'Obrigado pelo contacto. A nossa equipa responderá em breve.'])

                        <form action="{{ route('contact.store') }}#formulario" method="post" novalidate data-submit-lock>
                            @csrf
                            <div class="trucker__input-flexing">
                                <x-site.field name="name" label="Nome" required autocomplete="name" placeholder="O seu nome" />
                                <x-site.field name="organization" label="Instituição / empresa" autocomplete="organization" placeholder="Opcional" />
                            </div>
                            <div class="trucker__input-flexing">
                                <x-site.field name="email" type="email" label="E-mail" required autocomplete="email" placeholder="nome@exemplo.ao" />
                                <x-site.field name="phone" type="tel" label="Telefone" autocomplete="tel" placeholder="+244 9XX XXX XXX" />
                            </div>
                            <div class="trucker__input-flexing">
                                <x-site.field name="subject" label="Assunto" required placeholder="Assunto da mensagem" />
                            </div>
                            <div class="trucker__input-textarea">
                                <x-site.field name="message" type="textarea" label="Mensagem" required placeholder="Escreva a sua mensagem" />
                            </div>
                            @include('site.partials.form-extras')
                            <div class="trucker__input-form-submit text-center">
                                <button type="submit" class="trucker__btn-style-1">Enviar mensagem <i class="fa-light fa-arrow-up-right" aria-hidden="true"></i></button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Contact Form Area -->

    @if (setting('contact.map_query'))
        <!-- Start Map Area -->
        <div class="trucker__office-map-area">
            <iframe class="trucker__contact-map" title="Localização da {{ setting('company.name', 'EDROLAINE') }} no mapa" style="border:0;" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen
                    src="https://maps.google.com/maps?q={{ rawurlencode(setting('contact.map_query')) }}&t=&z=14&ie=UTF8&iwloc=&output=embed"></iframe>
        </div>
        <!-- End Map Area -->
    @endif
@endsection
