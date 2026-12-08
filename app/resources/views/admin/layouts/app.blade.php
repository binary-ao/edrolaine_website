<!doctype html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Painel') · CMS EDROLAINE</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link rel="stylesheet" href="{{ asset('assets/trucker/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/trucker/css/font-awesome-pro.css') }}">
    <link rel="stylesheet" href="{{ asset_v('assets/css/admin.css') }}">
</head>
<body>
@php
    $user = auth()->user();
    $is = function (...$patterns) {
        $section = request()->route('section');
        foreach ($patterns as $p) {
            if (str_contains($p, ':')) { [$name, $sec] = explode(':', $p, 2); if (request()->routeIs($name) && $section === $sec) { return 'active'; } continue; }
            if (request()->routeIs($p) && ! ($p === 'admin.settings.*' && $section === 'sobre')) { return 'active'; }
        }
        return '';
    };
@endphp

<aside class="a-sidebar" aria-label="Menu do painel">
    <div class="a-brand">
        <img src="{{ asset('assets/img/logo-edrolaine-claro.png') }}" alt="EDROLAINE">
        <span>CMS</span>
    </div>
    <nav class="a-nav">
        <a href="{{ route('admin.dashboard') }}" class="{{ $is('admin.dashboard') }}"><i class="fas fa-th-large"></i>Painel</a>

        @php($contentLinks = [
            ['content.manage', 'admin.homepage.edit', 'admin.homepage.*', 'fas fa-home', 'Homepage'],
            ['content.manage', ['admin.settings.edit', 'sobre'], 'admin.settings.edit:sobre', 'fas fa-circle-info', 'Página Sobre nós'],
            ['pages.manage', 'admin.pages.index', 'admin.pages.*', 'far fa-file-alt', 'Páginas'],
            ['services.manage', 'admin.services.index', ['admin.services.*', 'admin.service-categories.*'], 'fas fa-truck-fast', 'Serviços'],
            ['projects.manage', 'admin.projects.index', ['admin.projects.*', 'admin.project-categories.*'], 'fas fa-briefcase', 'Projectos'],
            ['news.manage', 'admin.news.index', 'admin.news.*', 'far fa-newspaper', 'Notícias'],
            ['gallery.manage', 'admin.gallery.index', 'admin.gallery.*', 'far fa-images', 'Galeria'],
            ['clients.manage', 'admin.clients.index', 'admin.clients.*', 'fas fa-landmark', 'Clientes'],
            ['partners.manage', 'admin.partners.index', 'admin.partners.*', 'fas fa-handshake', 'Parceiros'],
            ['testimonials.manage', 'admin.testimonials.index', 'admin.testimonials.*', 'fas fa-quote-left', 'Testemunhos'],
            ['content.manage', 'admin.blocks.index', 'admin.blocks.*', 'fas fa-layer-group', 'Conteúdos institucionais'],
            ['media.manage', 'admin.media.index', 'admin.media.*', 'fas fa-photo-video', 'Biblioteca de media'],
            ['menus.manage', ['admin.menus.edit', 'header'], 'admin.menus.*', 'fas fa-bars', 'Menus'],
        ])
        @php($visible = collect($contentLinks)->filter(fn ($l) => $user->can($l[0])))
        @if ($visible->isNotEmpty())
            <div class="a-nav__label">Conteúdos</div>
            @foreach ($visible as [$ability, $route, $pattern, $icon, $label])
                <a href="{{ is_array($route) ? route($route[0], $route[1]) : route($route) }}" class="{{ $is(...(array) $pattern) }}"><i class="{{ $icon }}"></i>{{ $label }}</a>
            @endforeach
        @endif

        @if ($user->can('messages.manage') || $user->can('quotations.manage'))
            <div class="a-nav__label">Comunicação</div>
            @can('quotations.manage')
                <a href="{{ route('admin.quotations.index') }}" class="{{ $is('admin.quotations.*') }}">
                    <i class="fas fa-file-signature"></i>Pedidos de proposta
                    @if ($newQuotations > 0)<span class="badge rounded-pill" title="Novos pedidos">{{ $newQuotations }}</span>@endif
                </a>
            @endcan
            @can('messages.manage')
                <a href="{{ route('admin.messages.index') }}" class="{{ $is('admin.messages.*') }}">
                    <i class="fas fa-inbox"></i>Mensagens
                    @if ($unreadMessages > 0)<span class="badge rounded-pill" title="Não lidas">{{ $unreadMessages }}</span>@endif
                </a>
            @endcan
        @endif

        @if ($user->can('settings.manage') || $user->can('users.manage') || $user->can('roles.manage') || $user->can('activity.view'))
            <div class="a-nav__label">Administração</div>
            @can('settings.manage')
                <a href="{{ route('admin.settings.edit', 'institucional') }}" class="{{ $is('admin.settings.*') }}"><i class="fas fa-building"></i>Informação institucional</a>
                <a href="{{ route('admin.social.index') }}" class="{{ $is('admin.social.*') }}"><i class="fas fa-share-nodes"></i>Redes sociais</a>
            @endcan
            @can('users.manage')
                <a href="{{ route('admin.users.index') }}" class="{{ $is('admin.users.*') }}"><i class="fas fa-users"></i>Utilizadores</a>
            @endcan
            @can('roles.manage')
                <a href="{{ route('admin.roles.index') }}" class="{{ $is('admin.roles.*') }}"><i class="fas fa-user-shield"></i>Perfis e permissões</a>
            @endcan
            @can('activity.view')
                <a href="{{ route('admin.activity.index') }}" class="{{ $is('admin.activity.*') }}"><i class="fas fa-clock-rotate-left"></i>Registo de actividade</a>
            @endcan
        @endif

        <div class="a-nav__label">Website</div>
        <a href="{{ route('home') }}" target="_blank" rel="noopener"><i class="fas fa-external-link-alt"></i>Ver website</a>
    </nav>
</aside>
<div class="a-backdrop" data-nav-toggle></div>

<div class="a-main">
    <header class="a-topbar">
        <button class="a-toggle" type="button" data-nav-toggle aria-label="Abrir menu"><i class="fas fa-bars"></i></button>
        <div class="a-topbar__spacer"></div>
        <a href="{{ route('admin.profile.edit') }}" class="a-user text-reset" title="O meu perfil">
            <span class="a-avatar" aria-hidden="true">{{ $user->initials() }}</span>
            <span class="a-user__name">
                <strong class="d-block lh-1">{{ $user->name }}</strong>
                <small class="text-muted">{{ $user->roleLabel() }}</small>
            </span>
        </a>
        <form method="post" action="{{ route('admin.logout') }}" data-no-lock>
            @csrf
            <button class="btn btn-sm btn-outline-secondary" type="submit"><i class="fas fa-sign-out-alt"></i><span class="d-none d-sm-inline ms-1">Sair</span></button>
        </form>
    </header>

    <main class="a-content">
        <div class="a-pagehead">
            <div>
                <ol class="a-breadcrumb" aria-label="Navegação estrutural">
                    <li><a href="{{ route('admin.dashboard') }}">Painel</a></li>
                    @yield('breadcrumbs')
                </ol>
                <h1>@yield('title')</h1>
            </div>
            <div class="d-flex gap-2 flex-wrap">@yield('actions')</div>
        </div>

        @if (session('success'))
            <div class="alert alert-success d-flex gap-2 align-items-start" role="status"><i class="fas fa-check-circle mt-1"></i><div>{{ session('success') }}</div></div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger d-flex gap-2 align-items-start" role="alert"><i class="fas fa-exclamation-circle mt-1"></i><div>{{ session('error') }}</div></div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <strong><i class="fas fa-exclamation-triangle me-1"></i> Corrija os seguintes erros:</strong>
                <ul class="mb-0 mt-1">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        @yield('content')
    </main>
    <footer class="a-footer">CMS EDROLAINE · {{ date('Y') }}</footer>
</div>

{{-- Confirmação de operações destrutivas --}}
<div class="modal fade" id="a-confirm" tabindex="-1" aria-labelledby="a-confirm-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header"><h2 class="modal-title fs-5" id="a-confirm-title">Confirmar operação</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button></div>
            <div class="modal-body"><p id="a-confirm-text" class="mb-0"></p></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger" id="a-confirm-ok">Confirmar</button>
            </div>
        </div>
    </div>
</div>

{{-- Selector de imagens --}}
<div class="modal fade" id="a-media-picker" tabindex="-1" aria-labelledby="a-media-picker-title" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header"><h2 class="modal-title fs-5" id="a-media-picker-title">Seleccionar imagem</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button></div>
            <div class="modal-body" id="a-media-picker-body"></div>
        </div>
    </div>
</div>

<div id="a-toasts" class="position-fixed bottom-0 end-0 p-3" style="z-index:1090"></div>

<script src="{{ asset('assets/trucker/js/bootstrap.min.js') }}"></script>
<script src="{{ asset_v('assets/js/admin.js') }}"></script>
@stack('scripts')
</body>
</html>
