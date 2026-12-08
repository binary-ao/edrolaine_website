
<?php
    $bannerBg = setting_media('home.banner_image');
    $phone = setting('contact.phone');
    $video = setting('home.banner_video_url');
?>
<!-- Start Counter Area -->
<section class="trucker__counter-area-home-1" aria-label="Contacto">
    <?php if($show('banner')): ?>
        <div class="trucker__banner-counter-home-1-wrapper jarallax" data-background="<?php echo e($bannerBg ? $bannerBg->url() : asset('assets/img/cta.jpg')); ?>">
            <div class="trucker__container">
                <div class="trucker__counter-banner-wrapper">
                    <div class="trucker__counter-banner-info">
                        <div class="trucker__counter-banner-title-area wow img-custom-anim-left">
                            <span class="trucker__counter-title-icon">
                                <img src="<?php echo e(asset('assets/trucker/images/icon/counter-banner-icon-home-1.png')); ?>" alt="" width="80" height="80" loading="lazy">
                            </span>
                            <div class="trucker__counter-title-wrapper">
                                <h2 class="trucker__counter-banner-title trucker__fs-45 trucker__fw-700 trucker__white"><?php echo e(setting('home.banner_title')); ?></h2>
                            </div>
                        </div>
                        <?php if(setting('home.banner_text')): ?>
                            <p class="trukcer__counter-banner-peragraph trucker__fs-20 trucker__fw-500 trucker__white wow img-custom-anim-right"><?php echo e(setting('home.banner_text')); ?></p>
                        <?php endif; ?>
                        <div class="trucker__counter-banner-contact-info wow img-custom-anim-top">
                            <?php if($phone): ?>
                                <a href="tel:<?php echo e(phone_href($phone)); ?>">
                                    <span class="trucker__counter-banner-contact-icon"><?php echo $__env->make('site.svg.banner-phone', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></span>
                                    <span class="trucker__counter-banner-contact-number trucker__fs-18 trucker__fw-600 trucker__green"><?php echo e($phone); ?></span>
                                </a>
                            <?php else: ?>
                                <a href="<?php echo e(route('contact')); ?>">
                                    <span class="trucker__counter-banner-contact-number trucker__fs-18 trucker__fw-600 trucker__green">Fale connosco</span>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php if($video): ?>
                        <div class="trucker__counter-play-button wow img-custom-anim-right">
                            <a href="<?php echo e($video); ?>" class="trucker__counter-banner-btn trucker__popup-video" aria-label="Ver o vídeo institucional">Play</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>
    <?php if($stats->isNotEmpty()): ?>
        <div class="trucker__counter-wrapper-home-1 wow fadeInUp">
            <div class="trucker__container">
                <div class="trucker__counter-items">
                    <span class="trucker__counter-shep-1"><img src="<?php echo e(asset('assets/trucker/images/home-1/counter-shep-1.png')); ?>" alt="" width="231" height="152" loading="lazy"></span>
                    <span class="trucker__counter-shep-2"><img src="<?php echo e(asset('assets/trucker/images/home-1/counter-shep-2.png')); ?>" alt="" width="231" height="152" loading="lazy"></span>
                    <?php $__currentLoopData = $stats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            preg_match('/^(\D*?)([\d.,\s]+)(.*)$/u', (string) $stat->value, $m);
                            $suffix = trim($m[3] ?? '') ?: (string) $stat->subtitle;
                        ?>
                        <div class="trucker__counter-item">
                            <?php if($loop->index === 1): ?><span class="trucker__counter-item-shep-1"></span><?php endif; ?>
                            <div class="trucker__counter-item-number-wrapper">
                                <h3 class="trucker__counter-item-number odometer trucker__fs-65 trucker__fw-700 trucker__green" data-count="<?php echo e(isset($m[2]) ? (int) preg_replace('/\D/', '', $m[2]) : 0); ?>">0</h3>
                                <?php if($suffix !== ''): ?><span class="trucker__counter-item-text trucker__fs-65 trucker__fw-700 trucker__green"><?php echo e($suffix); ?></span><?php endif; ?>
                            </div>
                            <p class="trucker__counter-item-name trucker__fs-16 trucker__fw-500 trucker__deep-sea-blue"><?php echo e($stat->title); ?></p>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>
    <?php endif; ?>
</section>
<!-- End Counter Area -->
<?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/site/home/counter.blade.php ENDPATH**/ ?>