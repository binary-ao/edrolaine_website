
<?php if(session('form_success')): ?>
    <div class="ed-alert ed-alert--success" role="status" tabindex="-1" data-focus>
        <i class="fa-light fa-circle-check" aria-hidden="true"></i>
        <div>
            <strong><?php echo e($successTitle); ?></strong>
            <?php if(is_string(session('form_success'))): ?> A referência do seu pedido é <strong><?php echo e(session('form_success')); ?></strong>.<?php endif; ?>
            <?php echo e($successText); ?>

        </div>
    </div>
<?php endif; ?>
<?php if($errors->any()): ?>
    <div class="ed-alert ed-alert--error" role="alert" tabindex="-1" data-focus>
        <i class="fa-light fa-triangle-exclamation" aria-hidden="true"></i>
        <div><strong>Verifique os campos assinalados.</strong><?php $__errorArgs = ['attachments'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><br><?php echo e($message); ?><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
    </div>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/site/partials/form-alerts.blade.php ENDPATH**/ ?>