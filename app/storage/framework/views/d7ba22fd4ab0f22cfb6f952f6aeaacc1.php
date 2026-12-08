<?php $__env->startSection('title', $message->subject ?: 'Mensagem de contacto'); ?>
<?php $__env->startSection('breadcrumbs'); ?><li><a href="<?php echo e(route('admin.messages.index')); ?>">Mensagens</a></li><li><?php echo e($message->name); ?></li><?php $__env->stopSection(); ?>
<?php $__env->startSection('actions'); ?>
    <a href="mailto:<?php echo e($message->email); ?>?subject=<?php echo e(rawurlencode('Re: '.($message->subject ?: 'O seu contacto'))); ?>" class="btn btn-primary"><i class="fas fa-reply me-1"></i>Responder por e-mail</a>
    <form method="post" action="<?php echo e(route('admin.messages.update', $message)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
        <input type="hidden" name="read" value="0"><button class="btn btn-light" type="submit"><i class="far fa-envelope me-1"></i>Marcar como não lida</button>
    </form>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="a-form-grid">
    <div class="a-card">
        <div class="a-card__head"><h2>Mensagem</h2><span class="small text-muted"><?php echo e($message->created_at->format('d/m/Y H:i')); ?></span></div>
        <div class="a-card__body"><div class="a-message-body"><?php echo e($message->message); ?></div></div>
    </div>
    <div class="a-sticky">
        <div class="a-card">
            <div class="a-card__head"><h2>Remetente</h2></div>
            <div class="a-card__body">
                <dl class="a-dl">
                    <dt>Nome</dt><dd><?php echo e($message->name); ?></dd>
                    <?php if($message->organization): ?><dt>Instituição</dt><dd><?php echo e($message->organization); ?></dd><?php endif; ?>
                    <dt>E-mail</dt><dd><a href="mailto:<?php echo e($message->email); ?>"><?php echo e($message->email); ?></a></dd>
                    <?php if($message->phone): ?><dt>Telefone</dt><dd><a href="tel:<?php echo e(phone_href($message->phone)); ?>"><?php echo e($message->phone); ?></a></dd><?php endif; ?>
                    <?php if($message->read_at): ?><dt>Lida</dt><dd><?php echo e($message->read_at->format('d/m/Y H:i')); ?><?php if($message->reader): ?> por <?php echo e($message->reader->name); ?><?php endif; ?></dd><?php endif; ?>
                </dl>
            </div>
        </div>
        <?php if (isset($component)) { $__componentOriginal909d6040ab4a08fed786f989f818de3a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal909d6040ab4a08fed786f989f818de3a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.delete','data' => ['action' => route('admin.messages.destroy', $message),'label' => 'Eliminar mensagem','size' => 'md','confirm' => 'Eliminar esta mensagem?']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.delete'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['action' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.messages.destroy', $message)),'label' => 'Eliminar mensagem','size' => 'md','confirm' => 'Eliminar esta mensagem?']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal909d6040ab4a08fed786f989f818de3a)): ?>
<?php $attributes = $__attributesOriginal909d6040ab4a08fed786f989f818de3a; ?>
<?php unset($__attributesOriginal909d6040ab4a08fed786f989f818de3a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal909d6040ab4a08fed786f989f818de3a)): ?>
<?php $component = $__componentOriginal909d6040ab4a08fed786f989f818de3a; ?>
<?php unset($__componentOriginal909d6040ab4a08fed786f989f818de3a); ?>
<?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/admin/messages/show.blade.php ENDPATH**/ ?>