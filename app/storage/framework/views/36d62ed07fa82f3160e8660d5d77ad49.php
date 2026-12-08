
<!-- Start Feature Area -->
<section class="trucker__feature-area-home-2">
    <div class="trucker__container">
        <div class="trucker__feature-wrapper">
            <div class="trucker__title-wrapper">
                <p class="trucker__align-center trucker__sub-titel wow img-custom-anim-left"><?php echo e($eyebrow); ?></p>
                <h2 class="trucker__main-title trucker__align-center wow img-custom-anim-right"><?php echo e($title); ?></h2>
                <?php if($intro): ?>
                    <p class="ed-section-intro trucker__fs-18 trucker__fw-400 trucker__gray wow img-custom-anim-top"><?php echo e($intro); ?></p>
                <?php endif; ?>
            </div>

            <?php if($cards): ?>
                <div class="trucker__feature-inner">
                    <?php $__currentLoopData = $cards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php echo $__env->make('site.partials.org-card', $card + ['index' => $loop->index], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php else: ?>
                <p class="ed-empty trucker__fs-18 trucker__gray"><?php echo e($empty); ?></p>
            <?php endif; ?>

            <?php if($page?->body): ?>
                <div class="ed-prose ed-prose--center"><?php echo $page->body; ?></div>
            <?php endif; ?>

            <div class="ed-section-actions wow img-custom-anim-top">
                <a href="<?php echo e(route('contact')); ?>" class="trucker__btn-style-1">Fale connosco <i class="fa-light fa-arrow-up-right" aria-hidden="true"></i></a>
            </div>
        </div>
    </div>
</section>
<!-- End Feature Area -->
<?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/site/partials/org-grid.blade.php ENDPATH**/ ?>