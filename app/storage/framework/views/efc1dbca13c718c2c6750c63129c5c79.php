<?php $__env->startSection('title', 'Perfis e permissões'); ?>
<?php $__env->startSection('breadcrumbs'); ?><li>Perfis e permissões</li><?php $__env->stopSection(); ?>
<?php $__env->startSection('actions'); ?>
    <a href="<?php echo e(route('admin.roles.create')); ?>" class="btn btn-primary"><i class="fas fa-plus me-1"></i>Novo perfil</a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="a-card">
    <table class="table a-table a-table-responsive-stack">
        <thead><tr><th>Perfil</th><th>Permissões</th><th>Utilizadores</th><th class="text-end">Acções</th></tr></thead>
        <tbody>
        <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td data-label="Perfil"><span class="a-title"><?php echo e($role->name); ?></span><?php if($role->is_system): ?> <span class="a-badge a-badge--info">Sistema</span><?php endif; ?>
                    <?php if($role->description): ?><div class="small text-muted"><?php echo e($role->description); ?></div><?php endif; ?></td>
                <td data-label="Permissões"><?php echo e($role->isSuperAdmin() ? 'Todas' : $role->permissions_count); ?></td>
                <td data-label="Utilizadores"><?php echo e($role->users_count); ?></td>
                <td><div class="a-actions">
                    <?php if($role->isSuperAdmin()): ?>
                        <span class="small text-muted">Acesso total (não editável)</span>
                    <?php else: ?>
                        <a href="<?php echo e(route('admin.roles.edit', $role)); ?>" class="btn btn-sm btn-outline-primary" aria-label="Editar"><i class="fas fa-pen"></i></a>
                        <?php if (! ($role->is_system)): ?>
                            <?php if (isset($component)) { $__componentOriginal909d6040ab4a08fed786f989f818de3a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal909d6040ab4a08fed786f989f818de3a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.delete','data' => ['action' => route('admin.roles.destroy', $role),'confirm' => 'Eliminar o perfil «'.e($role->name).'»?']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.delete'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['action' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.roles.destroy', $role)),'confirm' => 'Eliminar o perfil «'.e($role->name).'»?']); ?>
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
                        <?php endif; ?>
                    <?php endif; ?>
                </div></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/admin/roles/index.blade.php ENDPATH**/ ?>