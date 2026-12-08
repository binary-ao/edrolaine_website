<?php $__env->startSection('content'); ?>
    <?php if (isset($component)) { $__componentOriginala9d931d4f11b4d2850df99e991db1dca = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala9d931d4f11b4d2850df99e991db1dca = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-hero','data' => ['title' => $page->title,'image' => $page->image,'crumbs' => [$page->title => null]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-hero'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($page->title),'image' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($page->image),'crumbs' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute([$page->title => null])]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala9d931d4f11b4d2850df99e991db1dca)): ?>
<?php $attributes = $__attributesOriginala9d931d4f11b4d2850df99e991db1dca; ?>
<?php unset($__attributesOriginala9d931d4f11b4d2850df99e991db1dca); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala9d931d4f11b4d2850df99e991db1dca)): ?>
<?php $component = $__componentOriginala9d931d4f11b4d2850df99e991db1dca; ?>
<?php unset($__componentOriginala9d931d4f11b4d2850df99e991db1dca); ?>
<?php endif; ?>

    <!-- Start Blog Details Area -->
    <section class="trucker__blog-details-area">
        <div class="trucker__container">
            <div class="trucker__blog-details-wrapper">
                <article class="trucker__blog-details-left-site">
                    <div class="trucker__fast-box-blog-details">
                        <?php if($page->subtitle): ?>
                            <h2 class="trucker__fast-box-title ed-mt-0 trucker__fs-35 trucker__fw-700 trucker__deep-sea-blue"><?php echo e($page->subtitle); ?></h2>
                        <?php endif; ?>
                        <?php if($page->excerpt): ?>
                            <p class="trucker__fast-box-peragraph trucker__fs-18 trucker__fw-500 trucker__deep-sea-blue trucker__fm-jost"><?php echo e($page->excerpt); ?></p>
                        <?php endif; ?>
                        <div class="ed-prose trucker__fs-16 trucker__gray"><?php echo $page->body; ?></div>
                        <p class="ed-updated trucker__fs-15 trucker__gray"><i class="fa-light fa-calendar" aria-hidden="true"></i> Última actualização: <?php echo e($page->updated_at->translatedFormat('d \d\e F \d\e Y')); ?></p>
                    </div>
                </article>

                <?php echo $__env->make('site.partials.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>
        </div>
    </section>
    <!-- End Blog Details Area -->
<?php $__env->stopSection(); ?>

<?php echo $__env->make('site.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/site/page.blade.php ENDPATH**/ ?>