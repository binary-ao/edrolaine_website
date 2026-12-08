
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['name', 'label', 'value' => null, 'help' => null]));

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

foreach (array_filter((['name', 'label', 'value' => null, 'help' => null]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php
    $id = str_replace(['.', '[', ']'], '_', $name);
    $html = app(\App\Support\HtmlSanitizer::class)->clean(old($name, $value));
?>
<div class="mb-3">
    <label class="form-label" for="<?php echo e($id); ?>_area"><?php echo e($label); ?></label>
    <div class="a-editor <?php $__errorArgs = [$name];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
        <div class="a-editor__bar" role="toolbar" aria-label="Formatação">
            <button type="button" data-cmd="formatBlock" data-value="<p>" title="Parágrafo"><i class="fas fa-paragraph"></i></button>
            <button type="button" data-cmd="formatBlock" data-value="<h2>" title="Título">H2</button>
            <button type="button" data-cmd="formatBlock" data-value="<h3>" title="Subtítulo">H3</button>
            <button type="button" data-cmd="bold" title="Negrito"><i class="fas fa-bold"></i></button>
            <button type="button" data-cmd="italic" title="Itálico"><i class="fas fa-italic"></i></button>
            <button type="button" data-cmd="insertUnorderedList" title="Lista"><i class="fas fa-list-ul"></i></button>
            <button type="button" data-cmd="insertOrderedList" title="Lista numerada"><i class="fas fa-list-ol"></i></button>
            <button type="button" data-cmd="createLink" title="Ligação"><i class="fas fa-link"></i></button>
            <button type="button" data-cmd="unlink" title="Remover ligação"><i class="fas fa-unlink"></i></button>
            <button type="button" data-cmd="removeFormat" title="Limpar formatação"><i class="fas fa-eraser"></i></button>
        </div>
        <div class="a-editor__area" id="<?php echo e($id); ?>_area" contenteditable="true" role="textbox" aria-multiline="true"><?php echo $html; ?></div>
        <textarea name="<?php echo e($name); ?>" id="<?php echo e($id); ?>" class="d-none"><?php echo e($html); ?></textarea>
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
<?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/components/admin/editor.blade.php ENDPATH**/ ?>