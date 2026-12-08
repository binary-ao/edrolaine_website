
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['name', 'label', 'media' => null, 'help' => null, 'folder' => null, 'required' => false]));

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

foreach (array_filter((['name', 'label', 'media' => null, 'help' => null, 'folder' => null, 'required' => false]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php
    $id = str_replace(['.', '[', ']'], '_', $name);
    $selectedId = old($name, $media?->id);
    $selected = $selectedId && (int) $selectedId !== $media?->id ? \App\Models\Media::find($selectedId) : $media;
    $pickerUrl = route('admin.media.picker', array_filter(['pasta' => $folder]));
?>
<div class="mb-3">
    <span class="form-label d-block" id="<?php echo e($id); ?>_label"><?php echo e($label); ?><?php if($required): ?> <span class="req">*</span><?php endif; ?></span>
    <div class="a-media-field <?php $__errorArgs = [$name];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-danger <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" role="group" aria-labelledby="<?php echo e($id); ?>_label">
        <input type="hidden" name="<?php echo e($name); ?>" id="<?php echo e($id); ?>" value="<?php echo e($selected?->id); ?>">
        <div class="a-media-field__preview">
            <?php if($selected): ?>
                <img src="<?php echo e($selected->url('thumb')); ?>" alt="<?php echo e($selected->title); ?>">
            <?php else: ?>
                <div class="a-media-field__empty"><i class="far fa-image"></i>Nenhuma imagem seleccionada</div>
            <?php endif; ?>
        </div>
        <div class="small text-muted mt-1 a-media-field__caption">
            <?php if($selected): ?><?php echo e($selected->title); ?><?php if($selected->is_placeholder): ?> · ilustrativa <?php endif; ?> <?php endif; ?>
        </div>
        <div class="a-media-field__actions">
            <button type="button" class="btn btn-sm btn-outline-primary" data-media-open="<?php echo e($pickerUrl); ?>"><i class="far fa-images me-1"></i>Escolher / carregar</button>
            <button type="button" class="btn btn-sm btn-outline-secondary <?php echo e($selected ? '' : 'd-none'); ?>" data-media-clear><i class="fas fa-times me-1"></i>Remover</button>
            <?php if($selected): ?>
                <a href="<?php echo e(route('admin.media.edit', $selected)); ?>" class="btn btn-sm btn-link" target="_blank">Editar ficheiro</a>
            <?php endif; ?>
        </div>
    </div>
    <?php $__errorArgs = [$name];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-danger small mt-1"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    <?php if($help): ?><div class="form-text"><?php echo e($help); ?></div><?php endif; ?>
</div>
<?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/components/admin/media.blade.php ENDPATH**/ ?>