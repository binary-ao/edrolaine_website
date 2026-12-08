{{--
    5. Pedido de proposta — Trucker Home 1 (trucker__booking-system-area).
    Esquerda: diferenciais (Conteúdos › Diferenciais). Direita: o formulário com separadores do template,
    um separador por área; cada um envia um pedido de proposta real (mesmo tratamento da página
    "Solicitar proposta": validação, anti-spam, registo no CMS e notificação por e-mail).
--}}
@php
    $tabs = $areas->take(3);
    $tabIcons = ['site.svg.tab-truck', 'site.svg.tab-plane', 'site.svg.tab-ship'];
    $activeTab = old('_tab', $tabs->first()?->slug);
    $isHomeForm = old('_form') === 'home';
@endphp
<!-- Start Booking System Area -->
<section class="trucker__booking-system-area jarallax" id="pedido-rapido" data-background="{{ asset('assets/trucker/images/home-1/booking-bg.jpg') }}">
    <div class="trucker__container">
        <div class="trucker__booking-system-wrapper">
            <div class="trucker__booking-info">
                <p class="trucker__booking-sub-title trucker__fs-24 trucker__fw-500 trucker__white wow img-custom-anim-left">{{ setting('home.booking_eyebrow') }}</p>
                <h2 class="trucker__booking-title trucker__fs-45 trucker__fw-700 trucker__white wow img-custom-anim-right">{{ setting('home.booking_title') }}</h2>
                @if (setting('home.booking_text'))
                    <p class="trucker__booking-peragraph trucker__fs-16 trucker__fw-400 trucker__white wow img-custom-anim-top">{{ setting('home.booking_text') }}</p>
                @endif
                @if ($differentials->isNotEmpty())
                    <ul class="trucker__booking-faselity wow img-custom-anim-right">
                        @foreach ($differentials->take(6) as $item)
                            <li>
                                <span class="trucker__booking-faselity-icon"><i class="fa-regular fa-check" aria-hidden="true"></i></span>
                                <span class="trucker__booking-system-feselity-text trucker__fs-16 trucker__fw-500 trucker__white">{{ $item->title }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
                @if (setting('home.booking_button') && ($btnUrl = link_href(setting('home.booking_button_url'))))
                    <div class="trucker__application-download-btn wow img-custom-anim-top">
                        <a href="{{ $btnUrl }}" class="trucker__btn-style-1">{{ setting('home.booking_button') }} <i class="fa-light fa-arrow-up-right" aria-hidden="true"></i></a>
                    </div>
                @endif
            </div>
            <div class="trucker__booking-form wow fadeInRight ed-on-dark">
                @if ($tabs->count() > 1)
                    <ul class="nav nav-pills" id="pills-tab" role="tablist">
                        @foreach ($tabs as $tab)
                            <li class="nav-item" role="presentation">
                                <button @class(['nav-link', 'active' => $tab->slug === $activeTab]) id="tab-{{ $tab->slug }}" data-bs-toggle="pill" data-bs-target="#pane-{{ $tab->slug }}"
                                        type="button" role="tab" aria-controls="pane-{{ $tab->slug }}" aria-selected="{{ $tab->slug === $activeTab ? 'true' : 'false' }}">
                                    <span class="trucker__booking-system-tab-btn-icon"><i class="{{ $tab->publishedServices->first()->iconClass() }} ed-fa-icon" aria-hidden="true"></i></span>
                                    {{ $tab->name }}
                                </button>
                            </li>
                        @endforeach
                    </ul>
                @endif
                <div class="tab-content" id="pills-tabContent">
                    @foreach ($tabs as $tab)
                        @php($own = $isHomeForm && old('_tab') === $tab->slug)
                        <div @class(['tab-pane fade', 'show active' => $tab->slug === $activeTab]) id="pane-{{ $tab->slug }}" role="tabpanel" aria-labelledby="tab-{{ $tab->slug }}">
                            <div class="trucker__booking-form-wrapper">
                                @if ($own && $errors->any())
                                    <div class="ed-alert ed-alert--error" role="alert" tabindex="-1" data-focus>
                                        <i class="fa-light fa-circle-exclamation" aria-hidden="true"></i>
                                        <div>Verifique os campos assinalados e tente novamente.</div>
                                    </div>
                                @endif
                                <form action="{{ route('quotation.store') }}" method="POST" data-submit-lock novalidate>
                                    @csrf
                                    <input type="hidden" name="_form" value="home">
                                    <input type="hidden" name="_tab" value="{{ $tab->slug }}">
                                    <div class="ed-hp" aria-hidden="true">
                                        <label for="hp-{{ $tab->slug }}">Deixe este campo vazio</label>
                                        <input type="text" id="hp-{{ $tab->slug }}" name="website" tabindex="-1" autocomplete="off">
                                    </div>
                                    <div @class(['trucker__booking-form-full-width-input-field', 'has-error' => $own && $errors->has('name')])>
                                        <label for="name-{{ $tab->slug }}" class="trucker__fs-14 trucker__fw-500 trucker__white">Nome:</label>
                                        <input type="text" id="name-{{ $tab->slug }}" name="name" value="{{ $own ? old('name') : '' }}" required maxlength="120" autocomplete="name">
                                        @if ($own)@error('name')<span class="ed-field-error">{{ $message }}</span>@enderror @endif
                                    </div>
                                    <div class="trucker__booking-from-colums-input-field">
                                        <div @class(['trucker__booking-from-colums-input-item', 'has-error' => $own && $errors->has('email')])>
                                            <label for="email-{{ $tab->slug }}" class="trucker__fs-14 trucker__fw-500 trucker__white">E-mail:</label>
                                            <input type="email" id="email-{{ $tab->slug }}" name="email" value="{{ $own ? old('email') : '' }}" required maxlength="150" autocomplete="email">
                                            @if ($own)@error('email')<span class="ed-field-error">{{ $message }}</span>@enderror @endif
                                        </div>
                                        <div @class(['trucker__booking-from-colums-input-item', 'has-error' => $own && $errors->has('phone')])>
                                            <label for="phone-{{ $tab->slug }}" class="trucker__fs-14 trucker__fw-500 trucker__white">Telefone:</label>
                                            <input type="tel" id="phone-{{ $tab->slug }}" name="phone" value="{{ $own ? old('phone') : '' }}" required maxlength="30" autocomplete="tel">
                                            @if ($own)@error('phone')<span class="ed-field-error">{{ $message }}</span>@enderror @endif
                                        </div>
                                    </div>
                                    <div @class(['trucker__booking-form-full-width-input-field', 'has-error' => $own && $errors->has('organization')])>
                                        <label for="org-{{ $tab->slug }}" class="trucker__fs-14 trucker__fw-500 trucker__white">Instituição / empresa:</label>
                                        <input type="text" id="org-{{ $tab->slug }}" name="organization" value="{{ $own ? old('organization') : '' }}" required maxlength="150" autocomplete="organization">
                                        @if ($own)@error('organization')<span class="ed-field-error">{{ $message }}</span>@enderror @endif
                                    </div>
                                    <div class="trucker__booking-select-box-wrapper">
                                        <div class="trucker__booking-select-box-item">
                                            <label for="service-{{ $tab->slug }}" class="trucker__fs-14 trucker__fw-500 trucker__white trucker__booking-system-select-title">Serviço:</label>
                                            <select class="trucker__booking-type-one" id="service-{{ $tab->slug }}" name="service_id">
                                                @foreach ($tab->publishedServices as $service)
                                                    <option value="{{ $service->id }}" @selected($own && (string) old('service_id') === (string) $service->id)>{{ $service->title }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div @class(['trucker__booking-form-full-width-input-field', 'has-error' => $own && $errors->has('description')])>
                                        <label for="desc-{{ $tab->slug }}" class="trucker__fs-14 trucker__fw-500 trucker__white">O que precisa:</label>
                                        <textarea id="desc-{{ $tab->slug }}" name="description" required minlength="20" maxlength="6000" placeholder="Produtos ou serviço, quantidades, local e prazo pretendido.">{{ $own ? old('description') : '' }}</textarea>
                                        @if ($own)@error('description')<span class="ed-field-error">{{ $message }}</span>@enderror @endif
                                    </div>
                                    <div @class(['ed-consent', 'has-error' => $own && $errors->has('consent')])>
                                        <input type="checkbox" id="consent-{{ $tab->slug }}" name="consent" value="1" @checked($own && old('consent')) required>
                                        <label for="consent-{{ $tab->slug }}">Autorizo o tratamento destes dados para resposta ao pedido @if ($privacy) nos termos da <a href="{{ route('pages.show', $privacy) }}" target="_blank" rel="noopener">política de privacidade</a>@endif.</label>
                                        @if ($own)@error('consent')<span class="ed-field-error">{{ $message }}</span>@enderror @endif
                                    </div>
                                    <div class="trucker__booking-submit-btn">
                                        <button type="submit" class="trucker__btn-style-1 trucker__booking-submit-button">Enviar pedido <i class="fa-light fa-arrow-up-right" aria-hidden="true"></i></button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
<!-- End Booking System Area -->
