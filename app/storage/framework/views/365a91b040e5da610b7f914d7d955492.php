
<?php
    $items = $slides->isNotEmpty()
        ? $slides->map(fn ($s) => ['eyebrow' => $s->subtitle, 'title' => $s->title, 'text' => $s->body, 'image' => $s->media, 'url' => $s->href(), 'label' => $s->link_label ?: 'Saiba mais'])
        : collect([['eyebrow' => setting('home.hero_fallback_eyebrow'), 'title' => setting('home.hero_fallback_title'), 'text' => null, 'image' => null, 'url' => route('services.index'), 'label' => 'Conheça os nossos serviços']]);
    $bg = fn ($media) => $media ? $media->url(isset($media->variants['large']) ? 'large' : 'original') : asset('assets/img/hero.jpg');
    $multiple = $items->count() > 1;
?>
<!-- Start Hero Area -->
<section class="trucker__hero-area ed-hero" aria-label="Apresentação">
    <div class="ed-hero-slides" aria-hidden="true">
        <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="<?php echo \Illuminate\Support\Arr::toCssClasses(['ed-hero-slides__bg', 'is-active' => $loop->first]); ?>" style="background-image:url('<?php echo e($bg($item['image'])); ?>')"></div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <div class="trucker__container">
        <div class="trucker__hero-wrapper">
            <?php if($multiple): ?>
                <div class="swiper ed-hero-text">
                    <div class="swiper-wrapper">
            <?php endif; ?>
            <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if($multiple): ?><div class="swiper-slide"><?php endif; ?>
                <div class="trucker__hero-text-content trucker__align-center">
                    <?php if($item['eyebrow']): ?>
                        <p class="trucker__hero-sub-title trucker__white trucker__fs-24 trucker__fw-500 wow img-custom-anim-left"><?php echo e($item['eyebrow']); ?></p>
                    <?php endif; ?>
                    <?php if($loop->first): ?>
                        <h1 class="trucker__hero-title trucker__white trucker__fs-70 trucker__fw-700 wow img-custom-anim-right"><?php echo e($item['title']); ?></h1>
                    <?php else: ?>
                        <h2 class="trucker__hero-title trucker__white trucker__fs-70 trucker__fw-700 wow img-custom-anim-right"><?php echo e($item['title']); ?></h2>
                    <?php endif; ?>
                    <?php if($item['url']): ?>
                        <a href="<?php echo e($item['url']); ?>" class="trucker__btn-style-1 wow img-custom-anim-top"><?php echo e($item['label']); ?> <i class="fa-light fa-arrow-up-right" aria-hidden="true"></i></a>
                    <?php endif; ?>
                </div>
                <?php if($multiple): ?></div><?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php if($multiple): ?>
                    </div>
                </div>
                <div class="ed-hero-dots" role="group" aria-label="Escolher slide">
                    <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <button type="button" aria-label="Slide <?php echo e($loop->iteration); ?>: <?php echo e($item['title']); ?>" aria-current="<?php echo e($loop->first ? 'true' : 'false'); ?>"></button>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>

            <?php if($show('hero_features') && $services->isNotEmpty()): ?>
                <div class="trucker__hero-features-wrapper">
                    <?php $__currentLoopData = $services->take(6); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if(! $loop->first): ?><div class="trucker__hero-item-border-line trucker__white"></div><?php endif; ?>
                        <div class="trucker__hero-features-item wow img-custom-anim-top">
                            <a href="<?php echo e(route('services.show', $service->slug)); ?>">
                                <span class="ed-hero-feature-icon"><i class="<?php echo e($service->iconClass()); ?>" aria-hidden="true"></i></span>
                                <p class="trucker__hero-features-item-name trucker__white trucker__fs-22 trucker__fw-700"><?php echo e($service->title); ?></p>
                            </a>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<!-- End Hero Area -->
<?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/site/home/hero.blade.php ENDPATH**/ ?>