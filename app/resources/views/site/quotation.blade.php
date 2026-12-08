{{--
    Solicitar proposta — o template não tem esta página; usa a mesma estrutura do formulário de "Contact"
    (contact-form-area), com os passos do processo por cima do formulário e a área de anexos.
    Textos: Páginas › Solicitar proposta (subtítulo e resumo).
--}}
@extends('site.layouts.app')

@section('content')
    @php
        $maxMb = round(\App\Services\AttachmentService::maxKb() / 1024);
        $prefillEmail = filter_var(request()->query('email'), FILTER_VALIDATE_EMAIL) ?: null;
        $steps = [
            ['fa-light fa-comments', 'Consulta inicial', 'Identificamos as necessidades específicas da sua instituição.'],
            ['fa-light fa-file-signature', 'Elaboração da proposta', 'Preparamos uma solução à medida, com eficiência e custo-benefício.'],
            ['fa-light fa-handshake', 'Acompanhamento', 'Acompanhamos a execução, com a qualidade e os ajustes necessários.'],
        ];
    @endphp

    <x-page-hero :title="$page?->title ?? 'Solicitar proposta'" :image="$page?->image" :crumbs="['Solicitar proposta' => null]" />

    <!-- Start Contact Form Area -->
    <section class="trucker__contact-form-area ed-quote-area" id="formulario">
        <div class="trucker__container">
            <div class="trucker__contact-form-wrapper">
                <div class="trucker__title-wrapper">
                    <p class="trucker__align-center trucker__sub-titel wow img-custom-anim-left">Pedido de proposta</p>
                    <h2 class="trucker__main-title trucker__align-center wow img-custom-anim-right">{{ $page?->subtitle ?: 'Diga-nos o que a sua instituição precisa' }}</h2>
                    @if ($page?->excerpt)
                        <p class="ed-section-intro trucker__fs-18 trucker__fw-400 trucker__gray">{{ $page->excerpt }}</p>
                    @endif

                    <ol class="ed-steps">
                        @foreach ($steps as [$icon, $title, $text])
                            <li class="ed-steps__item wow fadeInUp">
                                <span class="ed-steps__icon" aria-hidden="true"><i class="{{ $icon }}"></i></span>
                                <span class="ed-steps__num" aria-hidden="true">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                <h3 class="trucker__fs-20 trucker__fw-600 trucker__deep-sea-blue">{{ $title }}</h3>
                                <p class="trucker__fs-16 trucker__gray">{{ $text }}</p>
                            </li>
                        @endforeach
                    </ol>

                    <div class="trucker__contact-form-inner">
                        @include('site.partials.form-alerts', ['successTitle' => 'Pedido recebido.', 'successText' => 'Entraremos em contacto brevemente.'])

                        <form action="{{ route('quotation.store') }}#formulario" method="post" enctype="multipart/form-data" novalidate data-submit-lock>
                            @csrf
                            <div class="trucker__input-flexing">
                                <x-site.field name="name" label="Nome" required autocomplete="name" placeholder="O seu nome" />
                                <x-site.field name="organization" label="Instituição / empresa" required autocomplete="organization" placeholder="Nome da instituição" />
                            </div>
                            <div class="trucker__input-flexing">
                                <x-site.field name="email" type="email" label="E-mail" required autocomplete="email" placeholder="nome@exemplo.ao" :value="$prefillEmail" />
                                <x-site.field name="phone" type="tel" label="Telefone" required autocomplete="tel" placeholder="+244 9XX XXX XXX" />
                            </div>
                            <div class="trucker__input-flexing">
                                <x-site.field name="service_id" type="select" label="Serviço pretendido" placeholder="Seleccione o serviço (opcional)"
                                    :options="$services->pluck('title', 'id')->all()" :value="$services->firstWhere('slug', $selected)?->id" />
                            </div>
                            <div class="trucker__input-textarea">
                                <x-site.field name="description" type="textarea" label="Descrição da necessidade" required rows="7"
                                    placeholder="Indique os bens ou serviços, quantidades aproximadas, local e prazo de entrega…" />
                            </div>
                            <div class="ed-field ed-upload {{ $errors->has('attachments') || $errors->has('attachments.*') ? 'has-error' : '' }}">
                                <label for="f_attachments" class="trucker__input-field-name trucker__fs-17 trucker__fw-600 trucker__deep-sea-blue">Anexar documentos <span class="ed-optional">(opcional)</span></label>
                                <input type="file" id="f_attachments" name="attachments[]" multiple accept="{{ \App\Services\AttachmentService::acceptAttribute() }}" aria-describedby="f_attachments_help" data-max-files="{{ \App\Services\AttachmentService::maxFiles() }}" data-max-kb="{{ \App\Services\AttachmentService::maxKb() }}">
                                <small class="ed-upload__help" id="f_attachments_help">Até {{ \App\Services\AttachmentService::maxFiles() }} ficheiros, máx. {{ $maxMb }} MB cada. Formatos: PDF, JPG, PNG, WEBP, DOCX, XLSX (ex.: caderno de encargos, lista de produtos).</small>
                                <ul class="ed-upload__list" aria-live="polite"></ul>
                                @foreach ($errors->get('attachments.*') as $messages)
                                    @foreach ($messages as $message)<small class="ed-field-error">{{ $message }}</small>@endforeach
                                @endforeach
                            </div>
                            @include('site.partials.form-extras')
                            <div class="trucker__input-form-submit text-center">
                                <button type="submit" class="trucker__btn-style-1">Enviar pedido de proposta <i class="fa-light fa-arrow-up-right" aria-hidden="true"></i></button>
                            </div>
                        </form>

                        @if (setting('contact.phone'))
                            <p class="ed-form-aside-contact">Prefere falar connosco? Ligue <a href="tel:{{ phone_href(setting('contact.phone')) }}">{{ setting('contact.phone') }}</a>@if (setting('contact.email')) ou escreva para <a href="mailto:{{ setting('contact.email') }}">{{ setting('contact.email') }}</a>@endif.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Contact Form Area -->
@endsection
