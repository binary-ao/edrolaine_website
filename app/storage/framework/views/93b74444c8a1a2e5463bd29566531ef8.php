
<!-- Start About Area -->
<section class="trucker__about-area-home-1">
    <div class="trucker__container">
        <div class="trucker__about-wrapper">
            <div class="<?php echo \Illuminate\Support\Arr::toCssClasses(['trucker__about-left-site wow img-custom-anim-left', 'ed-illustrative' => $image?->is_placeholder || ! $image]); ?>">
                <?php if (isset($component)) { $__componentOriginalef003b7812b51226fc3e3a60449cc92b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalef003b7812b51226fc3e3a60449cc92b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.img','data' => ['media' => $image,'fallback' => 'assets/img/about.jpg','alt' => 'Armazém com mercadorias preparadas para entrega','sizes' => '(max-width: 991px) 100vw, 665px']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('img'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['media' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($image),'fallback' => 'assets/img/about.jpg','alt' => 'Armazém com mercadorias preparadas para entrega','sizes' => '(max-width: 991px) 100vw, 665px']); ?>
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
                <?php if($image?->is_placeholder || ! $image): ?><span class="ed-illustrative-tag">Imagem ilustrativa</span><?php endif; ?>
            </div>
            <div class="trucker__about-right-site wow img-custom-anim-right">
                <h2 class="trucker__about-title trucker__fs-35 trucker__fw-700 trucker__deep-sea-blue"><?php echo e($title); ?></h2>
                <?php if($text): ?>
                    <p class="trucker__about-sub-titel trucker__fs-16 trucker__fw-400 trucker__gray"><?php echo e($text); ?></p>
                <?php endif; ?>
                <?php if(array_filter($highlights)): ?>
                    <div class="trucker__about-some-info-wrapper">
                        <?php $__currentLoopData = array_filter($highlights); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $highlight): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="trucker__about-some-info-item">
                                <span class="trucker__about-some-info-icon">
                                    <img src="<?php echo e(asset('assets/trucker/images/icon/home-1-about-icon-'.($loop->odd ? 1 : 2).'.png')); ?>" alt="" width="102" height="105" loading="lazy">
                                </span>
                                <h3 class="trucker__about-some-info-title trucker__fs-20 trucker__fw-700 trucker__deep-sea-blue"><?php echo e($highlight); ?></h3>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endif; ?>
                <?php if($points): ?>
                    <ul class="trucker__about-info-point">
                        <?php $__currentLoopData = $points; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $point): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li>
                                <span class="trucker__about-info-point-icon"><i class="fa-light fa-check" aria-hidden="true"></i></span>
                                <span class="trucker__about-info-point-text trucker__fs-16 trucker__fw-500 trucker__deep-sea-blue"><?php echo e($point); ?></span>
                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                <?php endif; ?>
                <?php if($signature): ?>
                    <div class="trucker__about-writer-info-wrapper">
                        <div class="trucker__about-writer-info-inner">
                            <img src="<?php echo e(($symbol = setting_media('branding.symbol')) ? $symbol->url() : asset('assets/img/simbolo-edrolaine.png')); ?>" alt="" width="70" height="70" loading="lazy" class="ed-about-symbol">
                            <div class="trucker__about-writer-info-name-regi">
                                <p class="trucker__about-writer-info-name trucker__fs-20 trucker__fw-700 trucker__deep-sea-blue"><?php echo e(setting('home.about_signature_name', 'EDROLAINE')); ?></p>
                                <p class="trucker__about-writer-info-regi trucker__fs-16 trucker__fw-400 trucker__gray"><?php echo e(setting('home.about_signature_role')); ?></p>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<!-- End About Area -->
<?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/site/home/about.blade.php ENDPATH**/ ?>