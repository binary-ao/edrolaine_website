<?php $__env->startSection('title', 'Mensagens'); ?>
<?php $__env->startSection('breadcrumbs'); ?><li>Mensagens</li><?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<?php echo $__env->make('admin.partials.state-tabs', ['route' => 'admin.messages.index', 'tabs' => ['' => 'Todas', 'nao-lidas' => "Não lidas ($unread)", 'lidas' => 'Lidas']], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<form method="post" action="<?php echo e(route('admin.messages.bulk')); ?>" id="bulk-form"><?php echo csrf_field(); ?></form>
<div class="a-card">
    <?php if($messages->isEmpty()): ?>
        <div class="a-empty"><i class="fas fa-inbox"></i>Nenhuma mensagem.</div>
    <?php else: ?>
        <div class="a-toolbar px-3 pt-3">
            <div class="d-flex gap-2 align-items-center">
                <label class="visually-hidden" for="bulk-action">Acção</label>
                <select name="action" id="bulk-action" form="bulk-form" class="form-select form-select-sm" style="width:auto" required>
                    <option value="">Com as seleccionadas…</option>
                    <option value="read">Marcar como lidas</option>
                    <option value="unread">Marcar como não lidas</option>
                    <option value="delete">Eliminar</option>
                </select>
                <button type="submit" form="bulk-form" class="btn btn-sm btn-outline-secondary">Aplicar</button>
            </div>
        </div>
        <table class="table a-table a-table-responsive-stack">
            <thead><tr><th style="width:36px"><input type="checkbox" class="form-check-input" aria-label="Seleccionar todas" onclick="document.querySelectorAll('[name=\'ids[]\']').forEach(c => c.checked = this.checked)"></th><th>Remetente</th><th>Assunto</th><th>Recebida</th><th class="text-end">Acções</th></tr></thead>
            <tbody>
            <?php $__currentLoopData = $messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr class="<?php echo \Illuminate\Support\Arr::toCssClasses(['a-unread' => ! $message->isRead()]); ?>">
                    <td><input type="checkbox" name="ids[]" value="<?php echo e($message->id); ?>" form="bulk-form" class="form-check-input" aria-label="Seleccionar"></td>
                    <td data-label="Remetente"><a href="<?php echo e(route('admin.messages.show', $message)); ?>" class="a-title"><?php echo e($message->name); ?></a>
                        <div class="small text-muted"><?php echo e($message->email); ?><?php if($message->organization): ?> · <?php echo e($message->organization); ?><?php endif; ?></div></td>
                    <td data-label="Assunto"><?php echo e(\Illuminate\Support\Str::limit($message->subject ?: $message->message, 80)); ?></td>
                    <td data-label="Recebida" class="small text-muted"><?php echo e($message->created_at->format('d/m/Y H:i')); ?></td>
                    <td><div class="a-actions">
                        <a href="<?php echo e(route('admin.messages.show', $message)); ?>" class="btn btn-sm btn-outline-primary" aria-label="Abrir"><i class="far fa-envelope-open"></i></a>
                        <?php if (isset($component)) { $__componentOriginal909d6040ab4a08fed786f989f818de3a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal909d6040ab4a08fed786f989f818de3a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.delete','data' => ['action' => route('admin.messages.destroy', $message),'confirm' => 'Eliminar a mensagem de '.e($message->name).'?']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.delete'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['action' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.messages.destroy', $message)),'confirm' => 'Eliminar a mensagem de '.e($message->name).'?']); ?>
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
                    </div></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
<div class="mt-3"><?php echo e($messages->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/admin/messages/index.blade.php ENDPATH**/ ?>