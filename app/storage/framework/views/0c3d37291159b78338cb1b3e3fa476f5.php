
<?php
    $address = setting('contact.address');
    $phones = array_filter([setting('contact.phone'), setting('contact.phone_secondary')]);
    $email = setting('contact.email');
    $hours = setting('contact.hours');
    $whatsapp = setting('contact.whatsapp');
    $website = setting('contact.website');
    $mapQuery = setting('contact.map_query');
?>
<!-- Start Map Area -->
<section class="trucker__map-area-home-1" aria-label="Localização e contactos">
    <div class="trucker__map-wrapper">
        <?php if($mapQuery): ?>
            <iframe class="trucker__office-map" title="Mapa: <?php echo e($mapQuery); ?>"
                src="https://maps.google.com/maps?q=<?php echo e(rawurlencode($mapQuery)); ?>&t=&z=14&ie=UTF8&iwloc=&output=embed"
                style="border:0;" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        <?php endif; ?>
        <div class="trucker__office-location-text-wrapper wow fadeInLeft">
            <div class="trucker__container">
                <div class="trucker__office-location-text-inner">
                    <div class="trucker__office-location-item wow img-custom-anim-top">
                        <h2 class="trucker__office-location-title trucker__white trucker__fs-24 trucker__fw-700">Escritório</h2>
                        <ul class="trucker__branch-wrapper">
                            <?php if($address): ?>
                                <li class="trucker__branch-map">
                                    <span class="trucker__branch-map-icon"><i class="fa-light fa-location-dot" aria-hidden="true"></i></span>
                                    <span class="trucker__branch-map-text trucker__fs-14 trucker__fw-400 trucker__white"><?php echo e($address); ?></span>
                                </li>
                            <?php endif; ?>
                            <?php if($phones): ?>
                                <li class="trucker__branch-info">
                                    <span class="trucker__branch-map-icon"><i class="fa-light fa-phone-volume" aria-hidden="true"></i></span>
                                    <div class="trucker__branch-number">
                                        <?php $__currentLoopData = $phones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><a href="tel:<?php echo e(phone_href($p)); ?>" class="trucker__fs-14 trucker__fw-400 trucker__white"><?php echo e($p); ?></a><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                </li>
                            <?php endif; ?>
                            <?php if($email): ?>
                                <li class="trucker__branch-info">
                                    <span class="trucker__branch-map-icon"><i class="fa-light fa-envelope" aria-hidden="true"></i></span>
                                    <div class="trucker__branch-number"><a href="mailto:<?php echo e($email); ?>" class="trucker__fs-14 trucker__fw-400 trucker__white"><?php echo e($email); ?></a></div>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                    <div class="trucker__office-location-item wow img-custom-anim-left">
                        <h2 class="trucker__office-location-title trucker__white trucker__fs-24 trucker__fw-700">Atendimento</h2>
                        <ul class="trucker__branch-wrapper">
                            <?php if($hours): ?>
                                <li class="trucker__branch-map">
                                    <span class="trucker__branch-map-icon"><i class="fa-light fa-clock" aria-hidden="true"></i></span>
                                    <span class="trucker__branch-map-text trucker__fs-14 trucker__fw-400 trucker__white"><?php echo e($hours); ?></span>
                                </li>
                            <?php endif; ?>
                            <?php if($wa = whatsapp_url()): ?>
                                <li class="trucker__branch-info">
                                    <span class="trucker__branch-map-icon"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i></span>
                                    <div class="trucker__branch-number"><a href="<?php echo e($wa); ?>" target="_blank" rel="noopener" class="trucker__fs-14 trucker__fw-400 trucker__white">WhatsApp: <?php echo e($whatsapp); ?></a></div>
                                </li>
                            <?php endif; ?>
                            <li class="trucker__branch-info">
                                <span class="trucker__branch-map-icon"><i class="fa-light fa-file-signature" aria-hidden="true"></i></span>
                                <div class="trucker__branch-number"><a href="<?php echo e(route('quotation')); ?>" class="trucker__fs-14 trucker__fw-400 trucker__white">Solicitar proposta</a></div>
                            </li>
                            <li class="trucker__branch-info">
                                <span class="trucker__branch-map-icon"><i class="fa-light fa-message-lines" aria-hidden="true"></i></span>
                                <div class="trucker__branch-number"><a href="<?php echo e(route('contact')); ?>" class="trucker__fs-14 trucker__fw-400 trucker__white">Enviar mensagem</a></div>
                            </li>
                        </ul>
                    </div>
                    <?php if($website || count($socialLinks)): ?>
                        <div class="trucker__office-location-item wow img-custom-anim-right">
                            <h2 class="trucker__office-location-title trucker__white trucker__fs-24 trucker__fw-700">Online</h2>
                            <ul class="trucker__branch-wrapper">
                                <?php if($website): ?>
                                    <li class="trucker__branch-info">
                                        <span class="trucker__branch-map-icon"><i class="fa-light fa-globe" aria-hidden="true"></i></span>
                                        <div class="trucker__branch-number"><a href="<?php echo e(route('home')); ?>" class="trucker__fs-14 trucker__fw-400 trucker__white"><?php echo e($website); ?></a></div>
                                    </li>
                                <?php endif; ?>
                                <?php $__currentLoopData = $socialLinks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $social): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li class="trucker__branch-info">
                                        <span class="trucker__branch-map-icon"><i class="<?php echo e($social['icon']); ?>" aria-hidden="true"></i></span>
                                        <div class="trucker__branch-number"><a href="<?php echo e($social['url']); ?>" target="_blank" rel="noopener" class="trucker__fs-14 trucker__fw-400 trucker__white"><?php echo e($social['label']); ?></a></div>
                                    </li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- End Map Area -->
<?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/site/home/map.blade.php ENDPATH**/ ?>