

<?php $__env->startSection('title', 'Utilizadores'); ?>
<?php $__env->startSection('breadcrumbs'); ?><li>Utilizadores</li><?php $__env->stopSection(); ?>
<?php $__env->startSection('actions'); ?>
    <a href="<?php echo e(route('admin.users.create')); ?>" class="btn btn-primary"><i class="fas fa-user-plus me-1"></i>Novo utilizador</a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="a-card">
    <table class="table a-table a-table-responsive-stack">
        <thead><tr><th>Nome</th><th>Perfil</th><th>Estado</th><th>Último acesso</th><th class="text-end">Acções</th></tr></thead>
        <tbody>
        <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td data-label="Nome"><span class="a-title"><?php echo e($user->name); ?></span><?php if($user->id === auth()->id()): ?> <small class="text-muted">(você)</small><?php endif; ?><div class="small text-muted"><?php echo e($user->email); ?></div></td>
                <td data-label="Perfil"><span class="a-badge <?php echo e($user->isSuperAdmin() ? 'a-badge--featured' : 'a-badge--info'); ?>"><?php echo e($user->roleLabel()); ?></span></td>
                <td data-label="Estado"><?php if($user->is_active): ?><span class="a-badge a-badge--published">Activo</span><?php else: ?><span class="a-badge a-badge--danger">Desactivado</span><?php endif; ?></td>
                <td data-label="Último acesso" class="small text-muted"><?php echo e($user->last_login_at?->format('d/m/Y H:i') ?? 'Nunca'); ?></td>
                <td><div class="a-actions">
                    <a href="<?php echo e(route('admin.users.edit', $user)); ?>" class="btn btn-sm btn-outline-primary" aria-label="Editar"><i class="fas fa-pen"></i></a>
                    <?php if($user->id !== auth()->id()): ?>
                        <?php if (isset($component)) { $__componentOriginal909d6040ab4a08fed786f989f818de3a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal909d6040ab4a08fed786f989f818de3a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.delete','data' => ['action' => route('admin.users.destroy', $user),'confirm' => 'Eliminar o utilizador '.e($user->email).'? Em alternativa pode desactivá-lo.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.delete'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['action' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.users.destroy', $user)),'confirm' => 'Eliminar o utilizador '.e($user->email).'? Em alternativa pode desactivá-lo.']); ?>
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
                </div></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
</div>
<div class="small text-muted mt-2"><i class="fas fa-info-circle me-1"></i>O que cada perfil pode fazer define-se em <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('roles.manage')): ?><a href="<?php echo e(route('admin.roles.index')); ?>">Perfis e permissões</a><?php else: ?> Perfis e permissões <?php endif; ?>. O Super Administrador tem sempre acesso total.</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/admin/users/index.blade.php ENDPATH**/ ?>