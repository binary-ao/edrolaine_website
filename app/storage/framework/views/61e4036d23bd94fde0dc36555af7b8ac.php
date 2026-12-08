
<div class="ed-hp" aria-hidden="true">
    <label for="f_website">Deixe este campo vazio</label>
    <input type="text" id="f_website" name="website" tabindex="-1" autocomplete="off">
</div>
<div class="ed-consent <?php echo e($errors->has('consent') ? 'has-error' : ''); ?>">
    <input type="checkbox" id="f_consent" name="consent" value="1" <?php if(old('consent')): echo 'checked'; endif; ?> required>
    <label for="f_consent">
        Autorizo o tratamento dos dados indicados para efeitos de resposta a este pedido<?php echo e($privacy ? ',' : '.'); ?>

        <?php if($privacy): ?>
            nos termos da <a href="<?php echo e(route('pages.show', $privacy)); ?>" target="_blank" rel="noopener">política de privacidade</a>.
        <?php endif; ?>
    </label>
    <?php $__errorArgs = ['consent'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small class="ed-field-error"><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div>
<?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/site/partials/form-extras.blade.php ENDPATH**/ ?>