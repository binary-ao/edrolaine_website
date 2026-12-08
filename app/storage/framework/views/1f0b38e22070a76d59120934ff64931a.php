
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['name', 'label', 'type' => 'text', 'required' => false, 'placeholder' => null, 'help' => null, 'autocomplete' => null, 'rows' => 6, 'options' => null, 'value' => null]));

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

foreach (array_filter((['name', 'label', 'type' => 'text', 'required' => false, 'placeholder' => null, 'help' => null, 'autocomplete' => null, 'rows' => 6, 'options' => null, 'value' => null]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php
    $id = 'f_'.str_replace(['.', '[', ']'], '_', $name);
    $hasError = $errors->has($name);
    $describedBy = trim(($help ? $id.'_help ' : '').($hasError ? $id.'_error' : ''));
?>
<div <?php echo e($attributes->class(['trucker__input-flexing-item ed-field', 'has-error' => $hasError])); ?>>
    <label for="<?php echo e($id); ?>" class="trucker__input-field-name trucker__fs-17 trucker__fw-600 trucker__deep-sea-blue"><?php echo e($label); ?><?php if($required): ?> <span class="ed-req" aria-hidden="true">*</span><?php endif; ?></label>
    <?php if($type === 'textarea'): ?>
        <textarea id="<?php echo e($id); ?>" name="<?php echo e($name); ?>" rows="<?php echo e($rows); ?>" <?php if($required): ?> required <?php endif; ?> placeholder="<?php echo e($placeholder); ?>"
                  <?php if($describedBy): ?> aria-describedby="<?php echo e($describedBy); ?>" <?php endif; ?> <?php if($hasError): ?> aria-invalid="true" <?php endif; ?>><?php echo e(old($name, $value)); ?></textarea>
    <?php elseif($type === 'select'): ?>
        <select id="<?php echo e($id); ?>" name="<?php echo e($name); ?>" <?php if($required): ?> required <?php endif; ?> <?php if($describedBy): ?> aria-describedby="<?php echo e($describedBy); ?>" <?php endif; ?> <?php if($hasError): ?> aria-invalid="true" <?php endif; ?>>
            <option value=""><?php echo e($placeholder ?? 'Seleccione…'); ?></option>
            <?php $__currentLoopData = $options ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $optValue => $optLabel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($optValue); ?>" <?php if((string) old($name, $value) === (string) $optValue): echo 'selected'; endif; ?>><?php echo e($optLabel); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    <?php else: ?>
        <input type="<?php echo e($type); ?>" id="<?php echo e($id); ?>" name="<?php echo e($name); ?>" value="<?php echo e(old($name, $value)); ?>" <?php if($required): ?> required <?php endif; ?>
               placeholder="<?php echo e($placeholder); ?>" <?php if($autocomplete): ?> autocomplete="<?php echo e($autocomplete); ?>" <?php endif; ?>
               <?php if($describedBy): ?> aria-describedby="<?php echo e($describedBy); ?>" <?php endif; ?> <?php if($hasError): ?> aria-invalid="true" <?php endif; ?>>
    <?php endif; ?>
    <?php if($help): ?><small class="ed-field-help" id="<?php echo e($id); ?>_help"><?php echo e($help); ?></small><?php endif; ?>
    <?php $__errorArgs = [$name];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small class="ed-field-error" id="<?php echo e($id); ?>_error"><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div>
<?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/components/site/field.blade.php ENDPATH**/ ?>