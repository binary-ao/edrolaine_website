<?php $__env->startSection('content'); ?>
    <?php if (isset($component)) { $__componentOriginala9d931d4f11b4d2850df99e991db1dca = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala9d931d4f11b4d2850df99e991db1dca = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-hero','data' => ['title' => $page?->title ?? 'Galeria','image' => $page?->image,'crumbs' => ['Galeria' => null]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-hero'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($page?->title ?? 'Galeria'),'image' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($page?->image),'crumbs' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['Galeria' => null])]); ?>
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

    <!-- Start Team Area (álbuns) -->
    <section class="trucker__team-area-home-1 trucker__team-area-inner-page ed-gallery-area">
        <div class="trucker__container">
            <div class="trucker__team-wrapper">
                <div class="trucker__title-wrapper">
                    <p class="trucker__align-center trucker__sub-titel wow img-custom-anim-left">Galeria</p>
                    <h2 class="trucker__main-title trucker__align-center wow img-custom-anim-right"><?php echo e($page?->subtitle ?: 'As nossas actividades em imagens'); ?></h2>
                    <?php if($page?->excerpt): ?>
                        <p class="ed-section-intro trucker__fs-18 trucker__fw-400 trucker__gray"><?php echo e($page->excerpt); ?></p>
                    <?php endif; ?>
                </div>

                <?php if($albums->isEmpty()): ?>
                    <div class="trucker__fast-box-blog-details ed-empty-box ed-empty-box--center">
                        <span class="ed-empty-box__icon" aria-hidden="true"><i class="fa-light fa-images"></i></span>
                        <h2 class="trucker__fast-box-title trucker__fs-35 trucker__fw-700 trucker__deep-sea-blue">Galeria em preparação</h2>
                        <p class="trucker__fast-box-peragraph trucker__fs-16 trucker__fw-400 trucker__gray">Em breve publicaremos aqui fotografias das nossas actividades.</p>
                    </div>
                <?php else: ?>
                    <div class="trucker__team-inner">
                        <?php $__currentLoopData = $albums; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $album): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php ($mid = $loop->index % 3 === 1); ?>
                            <?php ($cover = $album->primaryImage()); ?>
                            <div class="<?php echo \Illuminate\Support\Arr::toCssClasses(['trucker__team-item', 'trucker__team-item-mid' => $mid, 'wow', 'fadeInUp']); ?>">
                                <?php if (! ($mid)): ?><?php echo $__env->make('site.gallery.album-picture', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php endif; ?>
                                <div class="trucker__team-info">
                                    <div class="trucker__team-name-regi">
                                        <h3 class="trucker__team-member-name"><a href="<?php echo e($album->url()); ?>" class="trucker__fs-24 trucker__fw-700 trucker__deep-sea-blue"><?php echo e($album->title); ?></a></h3>
                                        <span class="trucker__team-member-regi trucker__fs-16 trucker__fw-400 trucker__gray"><?php echo e(collect([$album->gallery_count.' '.($album->gallery_count === 1 ? 'fotografia' : 'fotografias'), $album->dateLabel()])->filter()->implode(' · ')); ?></span>
                                    </div>
                                    <div class="trucker__team-member-info">
                                        <a href="<?php echo e($album->url()); ?>" class="trucker__team-member-social-media-share-btn" aria-label="Ver o álbum <?php echo e($album->title); ?>"><i class="fa-light fa-images" aria-hidden="true"></i></a>
                                    </div>
                                </div>
                                <?php if($mid): ?><?php echo $__env->make('site.gallery.album-picture', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php endif; ?>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <?php echo e($albums->links('site.partials.pagination')); ?>

                <?php endif; ?>
            </div>
        </div>
    </section>
    <!-- End Team Area -->
<?php $__env->stopSection(); ?>

<?php echo $__env->make('site.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/site/gallery/index.blade.php ENDPATH**/ ?>