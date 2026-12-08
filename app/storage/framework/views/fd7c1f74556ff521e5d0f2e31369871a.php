
<!-- Start Delivary System -->
<section class="trucker__delivary-system trucker__delivary-system-home-1" aria-label="Serviços e projectos">
    <div class="trucker__delivary-wrapper">
        <div class="swiper trucker__delivary-way">
            <div class="swiper-wrapper">
                <?php $__currentLoopData = $carousel; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="swiper-slide">
                        <div class="trucker__delivary-items">
                            <?php if (isset($component)) { $__componentOriginalef003b7812b51226fc3e3a60449cc92b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalef003b7812b51226fc3e3a60449cc92b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.img','data' => ['media' => $card['image'],'alt' => $card['title'],'sizes' => '(max-width: 767px) 100vw, 480px','class' => 'ed-cover-img ed-cover-img--delivery']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('img'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['media' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($card['image']),'alt' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($card['title']),'sizes' => '(max-width: 767px) 100vw, 480px','class' => 'ed-cover-img ed-cover-img--delivery']); ?>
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
                            <?php if($card['illustrative']): ?><span class="ed-illustrative-tag ed-illustrative-tag--top">Imagem ilustrativa</span><?php endif; ?>
                            <div class="trucker__delivary-item-hover">
                                <div class="tucker__delivary-item-text">
                                    <h3 class="trucker__delivary-title trucker__white trucker__fs-24 trucker__fw-700"><?php echo e($card['title']); ?></h3>
                                    <?php if($card['text']): ?><p class="trucker__delivary-sub-title trucker__white trucker__fs-16 trucker__fw-400"><?php echo e(\Illuminate\Support\Str::limit($card['text'], 110)); ?></p><?php endif; ?>
                                    <a href="<?php echo e($card['url']); ?>" class="trucker__delivary-btn" aria-label="Ver: <?php echo e($card['title']); ?>"><i class="fa-light fa-arrow-right" aria-hidden="true"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <div class="trucker__delivary-bullet-point"></div>
        </div>
    </div>
</section>
<!-- End Delivary System -->
<?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/site/home/carousel.blade.php ENDPATH**/ ?>