<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['name', 'label', 'value' => null, 'type' => 'text', 'required' => false, 'help' => null, 'maxlength' => null, 'counter' => false, 'id' => null]));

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

foreach (array_filter((['name', 'label', 'value' => null, 'type' => 'text', 'required' => false, 'help' => null, 'maxlength' => null, 'counter' => false, 'id' => null]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php
    $id = $id ?? str_replace(['.', '[', ']'], '_', $name);
    $errorKey = str_replace(['[', ']'], ['.', ''], $name);
?>
<div class="mb-3">
    <label class="form-label" for="<?php echo e($id); ?>"><?php echo e($label); ?><?php if($required): ?> <span class="req">*</span><?php endif; ?></label>
    <input type="<?php echo e($type); ?>" id="<?php echo e($id); ?>" name="<?php echo e($name); ?>" value="<?php echo e($type === 'password' ? '' : old($errorKey, $value)); ?>"
           <?php echo e($attributes->class(['form-control', 'is-invalid' => $errors->has($errorKey)])); ?>

           <?php if($required): ?> required <?php endif; ?>
           <?php if($maxlength): ?> maxlength="<?php echo e($maxlength); ?>" <?php endif; ?>
           <?php if($counter): ?> data-counter="<?php echo e($maxlength); ?>" <?php endif; ?>
           <?php if($help): ?> aria-describedby="<?php echo e($id); ?>_help" <?php endif; ?>>
    <?php $__errorArgs = [$errorKey];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    <?php if($help): ?><div class="form-text" id="<?php echo e($id); ?>_help"><?php echo e($help); ?></div><?php endif; ?>
</div>
<?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/components/admin/input.blade.php ENDPATH**/ ?>