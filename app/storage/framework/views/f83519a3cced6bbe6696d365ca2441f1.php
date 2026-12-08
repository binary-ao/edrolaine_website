
<?php
    $companyName = setting('company.name', 'EDROLAINE');
    $logo = setting_media('branding.logo');
    $logoUrl = $logo ? $logo->url() : asset('assets/img/logo-edrolaine.png');
    $phone = setting('contact.phone');
    $email = setting('contact.email');
?>
<!-- Start Mobile Menu -->
<div class="trucker__mobile-menu" id="ed-mobile-menu" role="dialog" aria-modal="true" aria-label="Menu">
    <div class="trucker__menu-header">
        <div class="trucker__logo">
            <a href="<?php echo e(route('home')); ?>"><img src="<?php echo e($logoUrl); ?>" alt="<?php echo e($companyName); ?>" width="180" height="37"></a>
        </div>
        <button type="button" class="trucker__close-btn" aria-label="Fechar menu"><i class="fa-sharp fa-light fa-xmark" aria-hidden="true"></i></button>
    </div>

    <div class="trucker__mobile-menu-search">
        <form action="<?php echo e(route('search')); ?>" method="GET" role="search">
            <label for="ed-search-mobile" class="visually-hidden">Pesquisar</label>
            <input type="search" id="ed-search-mobile" name="q" placeholder="Pesquisar" required minlength="2" maxlength="80">
            <button type="submit" aria-label="Pesquisar"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i></button>
        </form>
    </div>

    <div class="trucker__mobile-menu-btn">
        <a href="<?php echo e(route('quotation')); ?>" class="trucker__btn-style-1">Pedir proposta <i class="fa-light fa-arrow-up-right" aria-hidden="true"></i></a>
    </div>

    <nav aria-label="Menu móvel">
        <ul class="trucker__nav-list">
            <?php $__currentLoopData = $headerMenu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php ($children = $item->children->where('is_active', true)->filter(fn ($c) => $c->href())); ?>
                <?php if(! $item->href() && $children->isEmpty()) continue; ?>
                <li class="trucker__nav-item">
                    <?php if($children->isNotEmpty()): ?>
                        <a href="<?php echo e($item->href() ?? $children->first()->href()); ?>" class="trucker__nav-link" data-submenu-toggle aria-expanded="false">
                            <?php echo e($item->label); ?>

                            <span class="trucker__toggle-btn"></span>
                        </a>
                        <ul class="trucker__submenu">
                            <?php if($item->href() && ! $children->contains(fn ($c) => $c->href() === $item->href())): ?>
                                <li class="trucker__submenu-item"><a href="<?php echo e($item->href()); ?>" class="trucker__submenu-link"><?php echo e($item->label); ?>: visão geral</a></li>
                            <?php endif; ?>
                            <?php $__currentLoopData = $children; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li class="trucker__submenu-item"><a href="<?php echo e($child->href()); ?>" class="trucker__submenu-link" <?php if($child->open_in_new_tab): ?> target="_blank" rel="noopener" <?php endif; ?>><?php echo e($child->label); ?></a></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    <?php else: ?>
                        <a href="<?php echo e($item->href()); ?>" class="trucker__nav-link" <?php if($item->open_in_new_tab): ?> target="_blank" rel="noopener" <?php endif; ?>><?php echo e($item->label); ?></a>
                    <?php endif; ?>
                </li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </nav>
    <div class="mobile-menu-contact-info">
        <?php if($email): ?><a href="mailto:<?php echo e($email); ?>" class="trucker__header-topbar-info trucker__fs-15 trucker__fw-400 trucker__white"><i class="fa-sharp fa-light fa-envelope" aria-hidden="true"></i> <?php echo e($email); ?></a><?php endif; ?>
        <?php if($phone): ?><a href="tel:<?php echo e(phone_href($phone)); ?>" class="trucker__header-topbar-info trucker__fs-15 trucker__fw-400 trucker__white"><i class="fa-light fa-phone" aria-hidden="true"></i> <?php echo e($phone); ?></a><?php endif; ?>
    </div>
    <?php if(count($socialLinks)): ?>
        <div class="mobile-menu-social-media">
            <?php $__currentLoopData = $socialLinks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $social): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e($social['url']); ?>" target="_blank" rel="noopener" aria-label="<?php echo e($social['label']); ?>"><i class="<?php echo e($social['icon']); ?>" aria-hidden="true"></i></a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>
    <div class="trucker__mobile-menu-copyright">
        <p class="trucker__mobile-menu-copyright-text">© <?php echo e(date('Y')); ?> <a href="<?php echo e(route('home')); ?>"><?php echo e($companyName); ?></a>. Todos os direitos reservados.</p>
    </div>
</div>
<!-- End Mobile Menu -->
<?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/site/partials/mobile-menu.blade.php ENDPATH**/ ?>