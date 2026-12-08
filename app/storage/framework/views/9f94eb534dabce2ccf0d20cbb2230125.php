
<?php
    $companyName = setting('company.name', 'EDROLAINE');
    $logoLight = setting_media('branding.logo_light');
    $privacy = \App\Models\Page::published()->where('slug', 'politica-de-privacidade')->first(['slug', 'title']);
    $email = setting('contact.email');
    $phone = setting('contact.phone');
?>
<!-- Star Footer Area -->
<section class="trucker__footer-area-home-2" data-background="<?php echo e(asset('assets/trucker/images/inner/footer-bg.jpg')); ?>">
    <div class="trucker__container">
        <div class="trucker__footer-wrapper">
            <div class="trucker__footer-logo wow fadeInLeft">
                <a href="<?php echo e(route('home')); ?>" class="trucker__footer-logo">
                    <img src="<?php echo e($logoLight ? $logoLight->url() : asset('assets/img/logo-edrolaine-claro.png')); ?>" alt="<?php echo e($companyName); ?>" width="220" height="45" loading="lazy">
                </a>
                <?php if(setting('company.short_description')): ?>
                    <p class="trucker__footer-logo-bottom-text"><?php echo e(setting('company.short_description')); ?></p>
                <?php endif; ?>
                <?php if(setting('contact.address')): ?>
                    <div class="trucker__footer-location">
                        <span class="trucker__footer-location-icon"><?php echo $__env->make('site.svg.footer-location', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></span>
                        <span class="trucker__footer-location-text"><?php echo e(setting('contact.address')); ?></span>
                    </div>
                <?php endif; ?>
                <?php if($email || $phone): ?>
                    <div class="trucker__footer-email-phone">
                        <span class="trucker__footer-email-phone-icon"><?php echo $__env->make('site.svg.footer-mail-phone', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></span>
                        <div class="trucker__footer-email-phone-text">
                            <?php if($email): ?><a href="mailto:<?php echo e($email); ?>" class="trucker__footer-email-text"><?php echo e($email); ?></a><?php endif; ?>
                            <?php if($phone): ?><a href="tel:<?php echo e(phone_href($phone)); ?>" class="trucker__footer-phone-text"><?php echo e($phone); ?></a><?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            <div class="trucker__footer-menu-wrapper wow fadeInUp">
                <div class="trucker__footer-menu">
                    <h2 class="trucker__footer-menu-title">Serviços</h2>
                    <ul class="trucker__footer-menu-list">
                        <?php $__currentLoopData = $navServices->take(6); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $navService): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><a href="<?php echo e(route('services.show', $navService->slug)); ?>"><?php echo $__env->make('site.svg.footer-arrow', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> <?php echo e($navService->title); ?></a></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
                <div class="trucker__footer-menu">
                    <h2 class="trucker__footer-menu-title">Ligações úteis</h2>
                    <ul class="trucker__footer-menu-list">
                        <?php $__currentLoopData = $footerMenu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php if(! $item->href()) continue; ?>
                            <li><a href="<?php echo e($item->href()); ?>" <?php if($item->open_in_new_tab): ?> target="_blank" rel="noopener" <?php endif; ?>><?php echo $__env->make('site.svg.footer-arrow', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> <?php echo e($item->label); ?></a></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            </div>
            <div class="trucker__footer-newslatter wow fadeInRight">
                <h2 class="trucker__footer-newlatter-title">Pedido rápido</h2>
                <div class="trucker__footer-newslatter-wrapper">
                    <form method="GET" action="<?php echo e(route('quotation')); ?>" id="ed-footer-email-form">
                        <label for="ed-footer-email" class="visually-hidden">O seu e-mail</label>
                        <input type="email" id="ed-footer-email" name="email" placeholder="Indique o seu e-mail" required maxlength="150" autocomplete="email">
                        <button type="submit" aria-label="Continuar para o pedido de proposta"><i class="fa-regular fa-arrow-up" aria-hidden="true"></i></button>
                    </form>
                    <div class="trucker__footer-input-text-point">
                        <label class="trucker__agreement-container" for="ed-footer-agree">
                            <input type="checkbox" id="ed-footer-agree" class="visually-hidden" form="ed-footer-email-form" required>
                            <span class="trucker__checkbox" aria-hidden="true"></span>
                            <span class="trucker__text">Concordo com a <?php if($privacy): ?><a href="<?php echo e(route('pages.show', $privacy->slug)); ?>">política de privacidade</a><?php else: ?> política de privacidade <?php endif; ?></span>
                        </label>
                    </div>
                    <?php if(count($socialLinks)): ?>
                        <div class="trucker__footer-newslatter-icons">
                            <?php $__currentLoopData = $socialLinks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $social): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <a href="<?php echo e($social['url']); ?>" target="_blank" rel="noopener" aria-label="<?php echo e($social['label']); ?>"><i class="<?php echo e($social['icon']); ?>" aria-hidden="true"></i></a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="trucker__footer-info-hilight wow fadeInUp">
            <div class="trucker__footer-info-left">
                <img src="<?php echo e(asset('assets/trucker/images/icon/footer-icon-1.png')); ?>" alt="" class="trucker__footer-icon-1" width="61" height="60" loading="lazy">
                <?php if($email): ?>
                    <div class="trucker__footer-info-email-text-wrapper">
                        <span class="trucker__footer-info-icon"><?php echo $__env->make('site.svg.footer-info-mail', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></span>
                        <span class="trucker__footer-info-email-text">
                            Escreva-nos
                            <a href="mailto:<?php echo e($email); ?>"><?php echo e($email); ?></a>
                        </span>
                    </div>
                <?php endif; ?>
            </div>
            <?php if($phone): ?>
                <div class="trucker__footer-info-right">
                    <div class="trucker__footer-info-right-wrapper">
                        <span class="trucker__footer-info-headset"><?php echo $__env->make('site.svg.footer-headset', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></span>
                        <div class="trucker__footer-info-headset-text">
                            <span class="trucker__footer-info-color-text">SOLUÇÕES DE FORNECIMENTO <span class="trucker__footer-info-green-text">para a sua instituição</span></span><br>
                            <a href="tel:<?php echo e(phone_href($phone)); ?>" class="trucker__footer-info-number"><?php echo e($phone); ?></a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        <div class="trucker__footer-copyright-text-wrapper wow fadeInRight">
            <p class="trucker__footer-copyright-text"><span class="trucker__copyright-text-highlight">© <?php echo e(date('Y')); ?></span>
                <?php echo e(rtrim(setting('company.legal_name', $companyName), '.')); ?>. Todos os direitos reservados.<?php if(setting('company.nif')): ?> NIF <?php echo e(setting('company.nif')); ?>.<?php endif; ?>
                <?php if(setting('legal.show_registered_office') === '1' && setting('legal.registered_office')): ?>
                    Sede: <?php echo e(setting('legal.registered_office')); ?>.
                <?php endif; ?>
            </p>
            <?php if(count($socialLinks)): ?>
                <div class="trucker__footer-copyright-icons">
                    <?php $__currentLoopData = $socialLinks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $social): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e($social['url']); ?>" target="_blank" rel="noopener" aria-label="<?php echo e($social['label']); ?>"><i class="<?php echo e($social['icon']); ?>" aria-hidden="true"></i></a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>
            <div class="trucker__footer-copyright-menu">
                <?php if($privacy): ?><a href="<?php echo e(route('pages.show', $privacy->slug)); ?>"><?php echo e($privacy->title); ?></a><?php endif; ?>
                <a href="<?php echo e(route('contact')); ?>">Contactos</a>
            </div>
        </div>
    </div>
</section>
<!-- End Footer Area -->
<?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/site/partials/footer.blade.php ENDPATH**/ ?>