{{-- Página 404 — estrutura da página "404" do template Trucker (breadcrumb › trucker__404-area com pesquisa). --}}
@extends('site.layouts.app', ['seo' => new \App\Support\Seo('Página não encontrada', null, null, null, false)])

@section('content')
    <x-page-hero title="Página não encontrada" :crumbs="['Erro 404' => null]" />

    <!-- Start 404 Area -->
    <section class="trucker__404-area">
        <div class="trucker__container">
            <div class="trucker__404-img-part wow img-custom-anim-left">
                <p class="ed-404-code" aria-hidden="true">404</p>
            </div>
            <div class="trucker__404-text-content ed-404-text">
                <h2 class="trucker__404-title trucker__fs-48 trucker__fw-700 trucker__deep-sea-blue text-center wow img-custom-anim-left">Não encontrámos esta página</h2>
                <p class="trucker__404-sub-title trucker__fs-16 trucker__fw-400 trucker__gray-2 text-center wow img-custom-anim-right">O endereço pode ter mudado ou o conteúdo já não está publicado. Pesquise no site ou volte ao início.</p>
                <form action="{{ route('search') }}" method="get" role="search">
                    <div class="trucker__input-wrapper wow img-custom-anim-top">
                        <label for="q404" class="visually-hidden">Termo de pesquisa</label>
                        <input type="text" id="q404" name="q" placeholder="Palavras-chave" minlength="2" maxlength="80" required>
                        <button type="submit" class="trucker__btn-style-1">Pesquisar <i class="fa-light fa-angle-right" aria-hidden="true"></i></button>
                    </div>
                </form>
                <p class="text-center ed-404-links">
                    <a href="{{ route('home') }}">Início</a> · <a href="{{ route('services.index') }}">Serviços</a> · <a href="{{ route('contact') }}">Contactos</a>
                </p>
            </div>
        </div>
    </section>
    <!-- End 404 Area -->
@endsection
