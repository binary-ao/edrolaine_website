
<!-- Start Work System -->
<section class="trucker__work-system-home-1">
    <div class="trucker__container">
        <div class="trucker__work-system-wrapper">
            <div class="trucker__title-wrapper">
                <p class="trucker__align-center trucker__sub-titel wow img-custom-anim-left"><?php echo e(setting('home.process_eyebrow')); ?></p>
                <h2 class="trucker__main-title trucker__align-center wow img-custom-anim-right"><?php echo e(setting('home.process_title')); ?></h2>
            </div>
            <div class="trucker__work-system-main-wrapper">
                <span class="trucker__work-system-shep" aria-hidden="true"><?php echo $__env->make('site.svg.work-shape', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></span>
                <div class="trucker__work-system-inner">
                    <?php $__currentLoopData = $process; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="trucker__work-system-item">
                            <div class="trucker__work-system-icon-box">
                                <img src="<?php echo e(asset('assets/trucker/images/icon/work-system-'.(($loop->index % 4) + 1).'-home-1.png')); ?>" alt="" width="55" height="52" loading="lazy">
                            </div>
                            <h3 class="trucker__work-system-title"><a href="<?php echo e($step->href() ?? route('quotation')); ?>" class="trucker__fs-24 trucker__fw-700 trucker__deep-sea-blue"><?php echo e($step->title); ?></a></h3>
                            <?php if($step->body): ?><p class="trucker__work-system-peragraph trucker__gray trucker__fs-16 trucker__fw-400"><?php echo e($step->body); ?></p><?php endif; ?>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- End Work System -->
<?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/site/home/process.blade.php ENDPATH**/ ?>