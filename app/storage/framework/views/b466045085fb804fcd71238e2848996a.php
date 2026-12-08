<?php $__env->startSection('title', 'Categorias de projectos'); ?>
<?php $__env->startSection('breadcrumbs'); ?><li><a href="<?php echo e(route('admin.projects.index')); ?>">Projectos</a></li><li>Categorias</li><?php $__env->stopSection(); ?>
<?php $__env->startSection('actions'); ?>
    <a href="<?php echo e(route('admin.project-categories.create')); ?>" class="btn btn-primary"><i class="fas fa-plus me-1"></i>Nova categoria</a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="a-card">
    <?php if($categories->isEmpty()): ?>
        <div class="a-empty"><i class="fas fa-folder-open"></i>Nenhuma categoria.</div>
    <?php else: ?>
        <table class="table a-table a-table-responsive-stack">
            <thead><tr><th>Categoria</th><th>Projectos</th><th class="text-end">Acções</th></tr></thead>
            <tbody>
            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td data-label="Categoria"><a href="<?php echo e(route('admin.project-categories.edit', $category)); ?>" class="a-title"><?php echo e($category->name); ?></a>
                        <?php if($category->description): ?><div class="small text-muted"><?php echo e(\Illuminate\Support\Str::limit($category->description, 100)); ?></div><?php endif; ?></td>
                    <td data-label="Projectos"><a href="<?php echo e(route('admin.projects.index', ['categoria' => $category->id])); ?>"><?php echo e($category->projects_count); ?></a></td>
                    <td><div class="a-actions">
                        <a href="<?php echo e(route('admin.project-categories.edit', $category)); ?>" class="btn btn-sm btn-outline-primary" aria-label="Editar"><i class="fas fa-pen"></i></a>
                        <?php if (isset($component)) { $__componentOriginal909d6040ab4a08fed786f989f818de3a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal909d6040ab4a08fed786f989f818de3a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.delete','data' => ['action' => route('admin.project-categories.destroy', $category),'confirm' => 'Eliminar a categoria «'.e($category->name).'»?']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.delete'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['action' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.project-categories.destroy', $category)),'confirm' => 'Eliminar a categoria «'.e($category->name).'»?']); ?>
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/admin/project-categories/index.blade.php ENDPATH**/ ?>