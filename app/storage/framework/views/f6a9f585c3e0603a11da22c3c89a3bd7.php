


<?php $__env->startSection('content'); ?>
    <?php if (isset($component)) { $__componentOriginala9d931d4f11b4d2850df99e991db1dca = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala9d931d4f11b4d2850df99e991db1dca = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-hero','data' => ['title' => $page?->title ?? 'Serviços','image' => $page?->image,'crumbs' => ['Serviços' => null]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-hero'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($page?->title ?? 'Serviços'),'image' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($page?->image),'crumbs' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['Serviços' => null])]); ?>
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

    <!-- Start Feature Area -->
    <section class="trucker__feature-area-home-2">
        <div class="trucker__container">
            <div class="trucker__feature-wrapper">
                <div class="trucker__title-wrapper">
                    <p class="trucker__align-center trucker__sub-titel wow img-custom-anim-left">O que fazemos</p>
                    <h2 class="trucker__main-title trucker__align-center wow img-custom-anim-right"><?php echo e($page?->subtitle ?: 'Soluções integradas para a sua organização'); ?></h2>
                    <?php if($intro = $page?->excerpt): ?>
                        <p class="ed-section-intro trucker__fs-18 trucker__fw-400 trucker__gray wow img-custom-anim-top"><?php echo e($intro); ?></p>
                    <?php endif; ?>
                </div>

                <?php if($services->isNotEmpty()): ?>
                    <div class="trucker__feature-inner">
                        <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <article class="trucker__feature-items wow <?php echo e(['fadeInLeft', 'fadeInRight', 'fadeInUp'][$loop->index % 3]); ?>">
                                <div class="trucker__feature-icons-btn-wrapper">
                                    <span class="trucker__feature-icon"><i class="<?php echo e($service->iconClass()); ?> ed-fa-icon" aria-hidden="true"></i></span>
                                    <a href="<?php echo e(route('services.show', $service->slug)); ?>" class="trucker__feature-btn trucker__white trucker__fs-18 trucker__fw-500" aria-label="Saber mais sobre <?php echo e($service->title); ?>">Saber mais</a>
                                </div>
                                <h3 class="trucker__feature-item-title trucker__fs-24 trucker__fw-700 trucker__deep-sea-blue">
                                    <a href="<?php echo e(route('services.show', $service->slug)); ?>" class="ed-link-inherit"><?php echo e($service->title); ?></a>
                                </h3>
                                <span class="trucker__feature-item-shep-line">
                                    <img src="<?php echo e(asset('assets/trucker/images/shep/home-2-feature-item-line-shep.png')); ?>" alt="" width="57" height="3">
                                </span>
                                <?php if($service->excerpt): ?>
                                    <p class="trucker__feature-item-discriptiions trucker__gray trucker__fs-16 trucker__fw-400"><?php echo e($service->excerpt); ?></p>
                                <?php endif; ?>
                            </article>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php else: ?>
                    <p class="ed-empty trucker__fs-18 trucker__gray">Os serviços serão publicados em breve.</p>
                <?php endif; ?>

                <?php if($page?->body): ?>
                    <div class="ed-prose ed-prose--center"><?php echo $page->body; ?></div>
                <?php endif; ?>

                <div class="ed-section-actions wow img-custom-anim-top">
                    <a href="<?php echo e(route('quotation')); ?>" class="trucker__btn-style-1">Solicitar proposta <i class="fa-light fa-arrow-up-right" aria-hidden="true"></i></a>
                </div>
            </div>
        </div>
    </section>
    <!-- End Feature Area -->
<?php $__env->stopSection(); ?>

<?php echo $__env->make('site.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/site/services/index.blade.php ENDPATH**/ ?>