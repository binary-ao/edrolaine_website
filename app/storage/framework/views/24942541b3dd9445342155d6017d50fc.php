
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['media' => null, 'fallback' => null, 'alt' => '', 'sizes' => '100vw', 'eager' => false, 'variant' => 'medium']));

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

foreach (array_filter((['media' => null, 'fallback' => null, 'alt' => '', 'sizes' => '100vw', 'eager' => false, 'variant' => 'medium']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php
    $src = $media ? $media->url(isset($media->variants[$variant]) ? $variant : 'original') : ($fallback ? asset($fallback) : null);
    $srcset = $media && $media->variants
        ? collect(['thumb' => 480, 'medium' => 1200])->filter(fn ($w, $k) => isset($media->variants[$k]))
            ->map(fn ($w, $k) => $media->url($k).' '.$w.'w')
            ->push($media->url().' '.($media->width ?: 2000).'w')->implode(', ')
        : null;
?>
<?php if($src): ?>
    <img src="<?php echo e($src); ?>" <?php if($srcset): ?> srcset="<?php echo e($srcset); ?>" sizes="<?php echo e($sizes); ?>" <?php endif; ?>
         alt="<?php echo e($media ? $media->altText($alt) : $alt); ?>"
         <?php if($media?->width): ?> width="<?php echo e($media->width); ?>" height="<?php echo e($media->height); ?>" <?php endif; ?>
         loading="<?php echo e($eager ? 'eager' : 'lazy'); ?>" decoding="async" <?php echo e($attributes); ?>>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/components/img.blade.php ENDPATH**/ ?>