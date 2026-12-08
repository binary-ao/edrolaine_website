<?php $__env->startSection('title', 'Categorias de serviços'); ?>
<?php $__env->startSection('breadcrumbs'); ?><li><a href="<?php echo e(route('admin.services.index')); ?>">Serviços</a></li><li>Categorias</li><?php $__env->stopSection(); ?>
<?php $__env->startSection('actions'); ?>
    <a href="<?php echo e(route('admin.service-categories.create')); ?>" class="btn btn-primary"><i class="fas fa-plus me-1"></i>Nova categoria</a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="alert alert-info small"><i class="fas fa-info-circle me-1"></i>As categorias de primeiro nível são as <strong>Áreas de actuação</strong> da homepage (até três) e os separadores do formulário de pedido de proposta.</div>
<div class="a-card">
    <?php if($roots->isEmpty()): ?>
        <div class="a-empty"><i class="fas fa-folder-open"></i>Nenhuma categoria.</div>
    <?php else: ?>
        <table class="table a-table a-table-responsive-stack">
            <thead><tr><th>Categoria</th><th>Serviços</th><th>Estado</th><th class="text-end">Acções</th></tr></thead>
            <tbody>
            <?php $__currentLoopData = $roots; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php $__currentLoopData = collect([$category])->concat($children->get($category->id, collect())); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td data-label="Categoria">
                            <?php if($row->parent_id): ?><span class="text-muted me-1">—</span><?php endif; ?>
                            <a href="<?php echo e(route('admin.service-categories.edit', $row)); ?>" class="a-title"><?php echo e($row->name); ?></a>
                            <?php if($row->description): ?><div class="small text-muted"><?php echo e(\Illuminate\Support\Str::limit($row->description, 100)); ?></div><?php endif; ?>
                        </td>
                        <td data-label="Serviços"><a href="<?php echo e(route('admin.services.index', ['categoria' => $row->id])); ?>"><?php echo e($row->services_count); ?></a></td>
                        <td data-label="Estado"><?php if (isset($component)) { $__componentOriginal9383433c9194439a213c031c55720455 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9383433c9194439a213c031c55720455 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.status','data' => ['status' => (bool) $row->is_published]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.status'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute((bool) $row->is_published)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9383433c9194439a213c031c55720455)): ?>
<?php $attributes = $__attributesOriginal9383433c9194439a213c031c55720455; ?>
<?php unset($__attributesOriginal9383433c9194439a213c031c55720455); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9383433c9194439a213c031c55720455)): ?>
<?php $component = $__componentOriginal9383433c9194439a213c031c55720455; ?>
<?php unset($__componentOriginal9383433c9194439a213c031c55720455); ?>
<?php endif; ?></td>
                        <td><div class="a-actions">
                            <a href="<?php echo e(route('admin.service-categories.edit', $row)); ?>" class="btn btn-sm btn-outline-primary" aria-label="Editar"><i class="fas fa-pen"></i></a>
                            <?php if (isset($component)) { $__componentOriginal909d6040ab4a08fed786f989f818de3a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal909d6040ab4a08fed786f989f818de3a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.delete','data' => ['action' => route('admin.service-categories.destroy', $row),'confirm' => 'Eliminar a categoria «'.e($row->name).'»?']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.delete'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['action' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.service-categories.destroy', $row)),'confirm' => 'Eliminar a categoria «'.e($row->name).'»?']); ?>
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
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/admin/service-categories/index.blade.php ENDPATH**/ ?>