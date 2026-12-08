
<?php
    $slidesList = $brands->values();
    while ($slidesList->isNotEmpty() && $slidesList->count() < 10) {
        $slidesList = $slidesList->concat($brands);
    }
?>
<!-- Start Brand Area -->
<div class="trucker__brand-area-home-1" role="region" aria-label="Parceiros e clientes">
    <div class="trucker__container">
        <div class="swiper trucker__barnd-item-home">
            <div class="swiper-wrapper">
                <?php $__currentLoopData = $slidesList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="swiper-slide" <?php if($loop->index >= $brands->count()): ?> aria-hidden="true" <?php endif; ?>>
                        <div class="trucker__brand-item">
                            <?php if($brand['logo']): ?>
                                <img src="<?php echo e($brand['logo']->url()); ?>" alt="<?php echo e($brand['name']); ?>" loading="lazy" class="ed-brand-logo">
                            <?php else: ?>
                                <span class="ed-brand-name"><?php echo e($brand['name']); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>
</div>
<!-- End Brand Area -->
<?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/site/partials/brands.blade.php ENDPATH**/ ?>