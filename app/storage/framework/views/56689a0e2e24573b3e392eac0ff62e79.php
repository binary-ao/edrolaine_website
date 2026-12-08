<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['seo' => null]));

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

foreach (array_filter((['seo' => null]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php ($seo = $seo ?? \App\Support\Seo::make()); ?>
<title><?php echo e($seo->fullTitle()); ?></title>
<?php if($seo->metaDescription()): ?>
    <meta name="description" content="<?php echo e($seo->metaDescription()); ?>">
<?php endif; ?>
<meta name="robots" content="<?php echo e($seo->robots()); ?>">
<link rel="canonical" href="<?php echo e($seo->canonicalUrl()); ?>">
<meta property="og:locale" content="pt_AO">
<meta property="og:site_name" content="<?php echo e(setting('company.name', 'EDROLAINE')); ?>">
<meta property="og:type" content="<?php echo e($seo->type); ?>">
<meta property="og:title" content="<?php echo e($seo->fullTitle()); ?>">
<?php if($seo->metaDescription()): ?>
    <meta property="og:description" content="<?php echo e($seo->metaDescription()); ?>">
<?php endif; ?>
<meta property="og:url" content="<?php echo e($seo->canonicalUrl()); ?>">
<meta property="og:image" content="<?php echo e($seo->imageUrl()); ?>">
<meta name="twitter:card" content="summary_large_image">
<?php if(setting('seo.google_verification')): ?>
    <meta name="google-site-verification" content="<?php echo e(setting('seo.google_verification')); ?>">
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/components/seo.blade.php ENDPATH**/ ?>