
<?php
    $anims = ['img-custom-anim-left', 'img-custom-anim-right', 'img-custom-anim-top'];
?>
<!-- Start Transport System Area -->
<section class="trucker__transport-system-home-1" id="areas">
    <div class="trucker__container">
        <div class="trucker__transport-system-wrapper">
            <div class="trucker__title-wrapper">
                <p class="trucker__align-center trucker__sub-titel wow img-custom-anim-left"><?php echo e(setting('home.areas_eyebrow')); ?></p>
                <h2 class="trucker__main-title trucker__align-center wow img-custom-anim-right"><?php echo e(setting('home.areas_title')); ?></h2>
            </div>
            <div class="trucker__transport-system-inner">
                <?php $__currentLoopData = $areas->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $area): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $first = $area->publishedServices->first();
                        $image = $area->publishedServices->map->primaryImage()->filter()->first();
                        $url = $area->publishedServices->count() === 1 ? route('services.show', $first->slug) : route('services.index').'#'.$area->slug;
                        $text = $area->description ?: $area->publishedServices->pluck('title')->implode(' · ');
                    ?>
                    <div class="trucker__transport-system-item">
                        <?php if (isset($component)) { $__componentOriginalef003b7812b51226fc3e3a60449cc92b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalef003b7812b51226fc3e3a60449cc92b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.img','data' => ['media' => $image,'variant' => 'thumb','alt' => $area->name,'sizes' => '(max-width: 767px) 100vw, 416px','class' => 'wow '.e($anims[$loop->index % 3]).' ed-cover-img ed-cover-img--transport']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('img'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['media' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($image),'variant' => 'thumb','alt' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($area->name),'sizes' => '(max-width: 767px) 100vw, 416px','class' => 'wow '.e($anims[$loop->index % 3]).' ed-cover-img ed-cover-img--transport']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalef003b7812b51226fc3e3a60449cc92b)): ?>
<?php $attributes = $__attributesOriginalef003b7812b51226fc3e3a60449cc92b; ?>
<?php unset($__attributesOriginalef003b7812b51226fc3e3a60449cc92b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalef003b7812b51226fc3e3a60449cc92b)): ?>
<?php $component = $__componentOriginalef003b7812b51226fc3e3a60449cc92b; ?>
<?php unset($__componentOriginalef003b7812b51226fc3e3a60449cc92b); ?>
<?php endif; ?>
                        <?php if($image?->is_placeholder): ?><span class="ed-illustrative-tag">Imagem ilustrativa</span><?php endif; ?>
                        <div class="trucker__transport-system-item-text-box">
                            <img src="<?php echo e(asset('assets/trucker/images/home-1/transport-shape.png')); ?>" alt="" class="trucker__transport-shep-hover" width="382" height="140" loading="lazy">
                            <img src="<?php echo e(asset('assets/trucker/images/home-1/transport-shape-1.png')); ?>" alt="" class="trucker__transport-shep" width="382" height="140" loading="lazy">
                            <div class="trucker__transport-system-item-text-info">
                                <h3 class="trucker__transport-system-title trucker__fs-24 trucker__fw-700 trucker__deep-sea-blue"><a href="<?php echo e($url); ?>" class="trucker__deep-sea-blue"><?php echo e($area->name); ?></a></h3>
                                <p class="trucker__transport-system-peragraph trucker__fs-16 trucker__fw-400 trucker__gray"><?php echo e(\Illuminate\Support\Str::limit($text, 75)); ?></p>
                                <span class="trucker__transport-system-icon"><i class="<?php echo e($first->iconClass()); ?> ed-fa-icon" aria-hidden="true"></i></span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>
</section>
<!-- End Transport System Area -->
<?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/site/home/areas.blade.php ENDPATH**/ ?>