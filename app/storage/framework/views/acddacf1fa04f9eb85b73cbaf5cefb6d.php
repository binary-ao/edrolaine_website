<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['status']));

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

foreach (array_filter((['status']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php ($published = $status === \App\Enums\PublishStatus::Published || $status === true); ?>
<span class="a-badge <?php echo e($published ? 'a-badge--published' : 'a-badge--draft'); ?>">
    <i class="fas <?php echo e($published ? 'fa-globe' : 'fa-pen'); ?>"></i><?php echo e($status instanceof \App\Enums\PublishStatus ? $status->label() : ($published ? 'Publicado' : 'Oculto')); ?>

</span>
<?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/components/admin/status.blade.php ENDPATH**/ ?>