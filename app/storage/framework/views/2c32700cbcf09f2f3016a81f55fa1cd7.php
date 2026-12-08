
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['title', 'image' => null, 'fallback' => 'assets/img/page-hero.jpg', 'crumbs' => []]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['title', 'image' => null, 'fallback' => 'assets/img/page-hero.jpg', 'crumbs' => []]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php
    $bg = $image ? $image->url(isset($image->variants['medium']) ? 'medium' : 'original') : asset($fallback);
?>
<!-- Start Breadcrumb Area  -->
<section class="trucker__hero-area trucker__breadcrumb-area" data-background="<?php echo e($bg); ?>">
    <div class="trucker__container">
        <div class="trucker__hero-wrapper trucker__breadcrumb-wrapper">
            <h1 class="trucker__breadcrumb-title trucker__fs-65 trucker__fw-500 trucker__white wow img-custom-anim-left text-center"><?php echo e($title); ?></h1>
            <nav class="trucker__breadcrumb-menu wow img-custom-anim-right" aria-label="Localização">
                <a href="<?php echo e(route('home')); ?>">Início</a>
                <?php $__currentLoopData = $crumbs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <span class="trucker__breadcrumb-icon" aria-hidden="true"><i class="fa-light fa-angle-right"></i></span>
                    <a href="<?php echo e($url ?: request()->url()); ?>" <?php if(! $url || $loop->last): ?> aria-current="page" <?php endif; ?>><?php echo e($label); ?></a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </nav>
        </div>
    </div>
</section>
<!-- End Breadcrumb Area -->
<?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/components/page-hero.blade.php ENDPATH**/ ?>