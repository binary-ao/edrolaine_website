<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['action', 'confirm' => 'Tem a certeza de que pretende eliminar este registo? Esta operação não pode ser anulada.', 'label' => null, 'size' => 'sm']));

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

foreach (array_filter((['action', 'confirm' => 'Tem a certeza de que pretende eliminar este registo? Esta operação não pode ser anulada.', 'label' => null, 'size' => 'sm']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<form method="post" action="<?php echo e($action); ?>" data-confirm="<?php echo e($confirm); ?>" data-confirm-button="Eliminar" class="d-inline">
    <?php echo csrf_field(); ?>
    <?php echo method_field('DELETE'); ?>
    <button type="submit" class="btn btn-<?php echo e($size); ?> btn-outline-danger" title="Eliminar" aria-label="Eliminar">
        <i class="far fa-trash-alt"></i><?php if($label): ?><span class="ms-1"><?php echo e($label); ?></span><?php endif; ?>
    </button>
</form>
<?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/components/admin/delete.blade.php ENDPATH**/ ?>