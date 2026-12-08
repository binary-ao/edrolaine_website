
<?php
    $companyName = setting('company.name', 'EDROLAINE');
    $logo = setting_media('branding.logo');
    $logoUrl = $logo ? $logo->url() : asset('assets/img/logo-edrolaine.png');
    $phone = setting('contact.phone');
    $email = setting('contact.email');
?>
<!-- Start Header Area -->
<header class="trucker__header-area-home-1">
    <div class="trucker__header-topbar">
        <div class="trucker__container">
            <div class="trucker__header-wrapper">
                <div class="trucker__topbar-left">
                    <?php if($email): ?>
                        <a href="mailto:<?php echo e($email); ?>" class="trucker__header-topbar-info trucker__fs-15 trucker__fw-400 trucker__white"><i class="fa-sharp fa-light fa-envelope" aria-hidden="true"></i> <?php echo e($email); ?></a>
                    <?php endif; ?>
                    <?php if($phone): ?>
                        <a href="tel:<?php echo e(phone_href($phone)); ?>" class="trucker__header-topbar-info trucker__fs-15 trucker__fw-400 trucker__white"><i class="fa-light fa-phone" aria-hidden="true"></i> <?php echo e($phone); ?></a>
                    <?php endif; ?>
                </div>
                <div class="trucker__topbar-right">
                    <?php if($hours = setting('contact.hours')): ?>
                        <span class="trucker__header-topbar-info trucker__fs-15 trucker__fw-400 trucker__white"><i class="fa-light fa-clock" aria-hidden="true"></i> <?php echo e($hours); ?></span>
                    <?php endif; ?>
                    <?php if(count($socialLinks)): ?>
                        <div class="trucker__topbar-social-media">
                            <?php $__currentLoopData = $socialLinks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $social): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <a href="<?php echo e($social['url']); ?>" class="trucker__white" target="_blank" rel="noopener" aria-label="<?php echo e($social['label']); ?>"><i class="<?php echo e($social['icon']); ?>" aria-hidden="true"></i></a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <div class="trucker__header-menu">
        <div class="trucker__container">
            <div class="trucker__menu-wrapper">
                <div class="trucker__logo">
                    <a href="<?php echo e(route('home')); ?>" aria-label="<?php echo e($companyName); ?> — página inicial">
                        <img src="<?php echo e($logoUrl); ?>" alt="<?php echo e(setting('company.legal_name', $companyName)); ?>" width="220" height="45">
                    </a>
                </div>
                <div class="trucker__menu__inner">
                    <nav aria-label="Menu principal">
                        <ul class="trucker__menu">
                            <?php $__currentLoopData = $headerMenu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php ($children = $item->children->where('is_active', true)->filter(fn ($c) => $c->href())); ?>
                                <?php if(! $item->href() && $children->isEmpty()) continue; ?>
                                <?php ($current = $item->isCurrent() || $children->contains(fn ($c) => $c->isCurrent())); ?>
                                <li class="<?php echo \Illuminate\Support\Arr::toCssClasses(['ed-current' => $current]); ?>">
                                    <a href="<?php echo e($item->href() ?? $children->first()->href()); ?>" <?php if($item->open_in_new_tab): ?> target="_blank" rel="noopener" <?php endif; ?>
                                       class="trucker__fs-16 trucker__fw-500 trucker__deep-sea-blue <?php echo e($children->isNotEmpty() ? 'trucker__submenu-open-here' : ''); ?>"
                                       <?php if($item->isCurrent()): ?> aria-current="page" <?php endif; ?>><?php echo e($item->label); ?></a>
                                    <?php if($children->isNotEmpty()): ?>
                                        <ul class="trucker__sub-menu">
                                            <?php $__currentLoopData = $children; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <li><a href="<?php echo e($child->href()); ?>" class="trucker__fs-16 trucker__fw-500 trucker__deep-sea-blue" <?php if($child->open_in_new_tab): ?> target="_blank" rel="noopener" <?php endif; ?> <?php if($child->isCurrent()): ?> aria-current="page" <?php endif; ?>><?php echo e($child->label); ?></a></li>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </ul>
                                    <?php endif; ?>
                                </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </nav>
                </div>
                <div class="trucker__header-menu-right">
                    <div class="trucker-search-mobile-menu-btn">
                        <button type="button" class="trucker__search-icon trucker__deep-sea-blue search-trigger" aria-label="Abrir pesquisa"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i></button>
                        <button type="button" class="trucker__mobile-menu-bar" aria-label="Abrir menu" aria-controls="ed-mobile-menu" aria-expanded="false">
                            <?php echo $__env->make('site.svg.menu-dots', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        </button>
                    </div>
                    <div class="trucker__header-btn">
                        <a href="<?php echo e(route('quotation')); ?>" class="trucker__btn-style-1">Pedir proposta <i class="fa-light fa-arrow-up-right" aria-hidden="true"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
<!-- End Header Area -->
<?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/site/partials/header.blade.php ENDPATH**/ ?>