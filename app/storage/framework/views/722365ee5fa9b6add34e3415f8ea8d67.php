<!doctype html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <meta name="robots" content="noindex, nofollow">
    <title><?php echo $__env->yieldContent('title', 'Painel'); ?> · CMS EDROLAINE</title>
    <link rel="icon" href="<?php echo e(asset('favicon.ico')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/trucker/css/bootstrap.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/trucker/css/font-awesome-pro.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset_v('assets/css/admin.css')); ?>">
</head>
<body>
<?php
    $user = auth()->user();
    $is = function (...$patterns) {
        $section = request()->route('section');
        foreach ($patterns as $p) {
            if (str_contains($p, ':')) { [$name, $sec] = explode(':', $p, 2); if (request()->routeIs($name) && $section === $sec) { return 'active'; } continue; }
            if (request()->routeIs($p) && ! ($p === 'admin.settings.*' && $section === 'sobre')) { return 'active'; }
        }
        return '';
    };
?>

<aside class="a-sidebar" aria-label="Menu do painel">
    <div class="a-brand">
        <img src="<?php echo e(asset('assets/img/logo-edrolaine-claro.png')); ?>" alt="EDROLAINE">
        <span>CMS</span>
    </div>
    <nav class="a-nav">
        <a href="<?php echo e(route('admin.dashboard')); ?>" class="<?php echo e($is('admin.dashboard')); ?>"><i class="fas fa-th-large"></i>Painel</a>

        <?php ($contentLinks = [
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
        ]); ?>
        <?php ($visible = collect($contentLinks)->filter(fn ($l) => $user->can($l[0]))); ?>
        <?php if($visible->isNotEmpty()): ?>
            <div class="a-nav__label">Conteúdos</div>
            <?php $__currentLoopData = $visible; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$ability, $route, $pattern, $icon, $label]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(is_array($route) ? route($route[0], $route[1]) : route($route)); ?>" class="<?php echo e($is(...(array) $pattern)); ?>"><i class="<?php echo e($icon); ?>"></i><?php echo e($label); ?></a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endif; ?>

        <?php if($user->can('messages.manage') || $user->can('quotations.manage')): ?>
            <div class="a-nav__label">Comunicação</div>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('quotations.manage')): ?>
                <a href="<?php echo e(route('admin.quotations.index')); ?>" class="<?php echo e($is('admin.quotations.*')); ?>">
                    <i class="fas fa-file-signature"></i>Pedidos de proposta
                    <?php if($newQuotations > 0): ?><span class="badge rounded-pill" title="Novos pedidos"><?php echo e($newQuotations); ?></span><?php endif; ?>
                </a>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('messages.manage')): ?>
                <a href="<?php echo e(route('admin.messages.index')); ?>" class="<?php echo e($is('admin.messages.*')); ?>">
                    <i class="fas fa-inbox"></i>Mensagens
                    <?php if($unreadMessages > 0): ?><span class="badge rounded-pill" title="Não lidas"><?php echo e($unreadMessages); ?></span><?php endif; ?>
                </a>
            <?php endif; ?>
        <?php endif; ?>

        <?php if($user->can('settings.manage') || $user->can('users.manage') || $user->can('roles.manage') || $user->can('activity.view')): ?>
            <div class="a-nav__label">Administração</div>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('settings.manage')): ?>
                <a href="<?php echo e(route('admin.settings.edit', 'institucional')); ?>" class="<?php echo e($is('admin.settings.*')); ?>"><i class="fas fa-building"></i>Informação institucional</a>
                <a href="<?php echo e(route('admin.social.index')); ?>" class="<?php echo e($is('admin.social.*')); ?>"><i class="fas fa-share-nodes"></i>Redes sociais</a>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('users.manage')): ?>
                <a href="<?php echo e(route('admin.users.index')); ?>" class="<?php echo e($is('admin.users.*')); ?>"><i class="fas fa-users"></i>Utilizadores</a>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('roles.manage')): ?>
                <a href="<?php echo e(route('admin.roles.index')); ?>" class="<?php echo e($is('admin.roles.*')); ?>"><i class="fas fa-user-shield"></i>Perfis e permissões</a>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('activity.view')): ?>
                <a href="<?php echo e(route('admin.activity.index')); ?>" class="<?php echo e($is('admin.activity.*')); ?>"><i class="fas fa-clock-rotate-left"></i>Registo de actividade</a>
            <?php endif; ?>
        <?php endif; ?>

        <div class="a-nav__label">Website</div>
        <a href="<?php echo e(route('home')); ?>" target="_blank" rel="noopener"><i class="fas fa-external-link-alt"></i>Ver website</a>
    </nav>
</aside>
<div class="a-backdrop" data-nav-toggle></div>

<div class="a-main">
    <header class="a-topbar">
        <button class="a-toggle" type="button" data-nav-toggle aria-label="Abrir menu"><i class="fas fa-bars"></i></button>
        <div class="a-topbar__spacer"></div>
        <a href="<?php echo e(route('admin.profile.edit')); ?>" class="a-user text-reset" title="O meu perfil">
            <span class="a-avatar" aria-hidden="true"><?php echo e($user->initials()); ?></span>
            <span class="a-user__name">
                <strong class="d-block lh-1"><?php echo e($user->name); ?></strong>
                <small class="text-muted"><?php echo e($user->roleLabel()); ?></small>
            </span>
        </a>
        <form method="post" action="<?php echo e(route('admin.logout')); ?>" data-no-lock>
            <?php echo csrf_field(); ?>
            <button class="btn btn-sm btn-outline-secondary" type="submit"><i class="fas fa-sign-out-alt"></i><span class="d-none d-sm-inline ms-1">Sair</span></button>
        </form>
    </header>

    <main class="a-content">
        <div class="a-pagehead">
            <div>
                <ol class="a-breadcrumb" aria-label="Navegação estrutural">
                    <li><a href="<?php echo e(route('admin.dashboard')); ?>">Painel</a></li>
                    <?php echo $__env->yieldContent('breadcrumbs'); ?>
                </ol>
                <h1><?php echo $__env->yieldContent('title'); ?></h1>
            </div>
            <div class="d-flex gap-2 flex-wrap"><?php echo $__env->yieldContent('actions'); ?></div>
        </div>

        <?php if(session('success')): ?>
            <div class="alert alert-success d-flex gap-2 align-items-start" role="status"><i class="fas fa-check-circle mt-1"></i><div><?php echo e(session('success')); ?></div></div>
        <?php endif; ?>
        <?php if(session('error')): ?>
            <div class="alert alert-danger d-flex gap-2 align-items-start" role="alert"><i class="fas fa-exclamation-circle mt-1"></i><div><?php echo e(session('error')); ?></div></div>
        <?php endif; ?>
        <?php if($errors->any()): ?>
            <div class="alert alert-danger" role="alert">
                <strong><i class="fas fa-exclamation-triangle me-1"></i> Corrija os seguintes erros:</strong>
                <ul class="mb-0 mt-1"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($error); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul>
            </div>
        <?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>
    </main>
    <footer class="a-footer">CMS EDROLAINE · <?php echo e(date('Y')); ?></footer>
</div>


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


<div class="modal fade" id="a-media-picker" tabindex="-1" aria-labelledby="a-media-picker-title" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header"><h2 class="modal-title fs-5" id="a-media-picker-title">Seleccionar imagem</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button></div>
            <div class="modal-body" id="a-media-picker-body"></div>
        </div>
    </div>
</div>

<div id="a-toasts" class="position-fixed bottom-0 end-0 p-3" style="z-index:1090"></div>

<script src="<?php echo e(asset('assets/trucker/js/bootstrap.min.js')); ?>"></script>
<script src="<?php echo e(asset_v('assets/js/admin.js')); ?>"></script>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/admin/layouts/app.blade.php ENDPATH**/ ?>