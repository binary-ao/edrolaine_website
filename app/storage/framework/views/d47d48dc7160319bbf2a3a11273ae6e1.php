<?php $__env->startSection('title', 'Serviços'); ?>
<?php $__env->startSection('breadcrumbs'); ?><li>Serviços</li><?php $__env->stopSection(); ?>
<?php $__env->startSection('actions'); ?>
    <a href="<?php echo e(route('admin.service-categories.index')); ?>" class="btn btn-light"><i class="fas fa-folder-tree me-1"></i>Categorias</a>
    <a href="<?php echo e(route('admin.services.create')); ?>" class="btn btn-primary"><i class="fas fa-plus me-1"></i>Novo serviço</a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<?php echo $__env->make('admin.partials.state-tabs', ['route' => 'admin.services.index', 'tabs' => ['' => 'Todos', 'published' => 'Publicados', 'draft' => 'Rascunhos'], 'categories' => $categories], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php ($trash = ($filters['estado'] ?? null) === 'lixo'); ?>
<div class="a-card">
    <?php if($services->isEmpty()): ?>
        <div class="a-empty"><i class="fas fa-truck-fast"></i><?php echo e($trash ? 'O lixo está vazio.' : 'Nenhum serviço encontrado.'); ?></div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table a-table a-table-responsive-stack">
                <thead><tr><th style="width:30px"></th><th style="width:80px"></th><th>Serviço</th><th>Categoria</th><th>Estado</th><th class="text-end">Acções</th></tr></thead>
                <tbody <?php if($sortable): ?> data-sortable-url="<?php echo e(route('admin.services.sort')); ?>" <?php endif; ?>>
                <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr data-id="<?php echo e($service->id); ?>">
                        <td><?php if($sortable): ?><i class="fas fa-grip-vertical a-drag" title="Arrastar para ordenar"></i><?php endif; ?></td>
                        <td><?php if($service->image): ?><img src="<?php echo e($service->image->url('thumb')); ?>" alt="" class="a-thumb" draggable="false"><?php else: ?><span class="a-thumb d-inline-block"></span><?php endif; ?></td>
                        <td data-label="Serviço">
                            <?php if($trash): ?><span class="a-title"><?php echo e($service->title); ?></span><?php else: ?><a href="<?php echo e(route('admin.services.edit', $service)); ?>" class="a-title"><?php echo e($service->title); ?></a><?php endif; ?>
                            <div class="small text-muted"><?php echo e(\Illuminate\Support\Str::limit($service->excerpt, 90)); ?> · <?php echo e($service->gallery_count); ?> imagem(ns) na galeria</div>
                        </td>
                        <td data-label="Categoria" class="small"><?php echo e($service->category?->fullName() ?? '—'); ?></td>
                        <td data-label="Estado">
                            <?php if (isset($component)) { $__componentOriginal9383433c9194439a213c031c55720455 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9383433c9194439a213c031c55720455 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.status','data' => ['status' => $service->status]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.status'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($service->status)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9383433c9194439a213c031c55720455)): ?>
<?php $attributes = $__attributesOriginal9383433c9194439a213c031c55720455; ?>
<?php unset($__attributesOriginal9383433c9194439a213c031c55720455); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9383433c9194439a213c031c55720455)): ?>
<?php $component = $__componentOriginal9383433c9194439a213c031c55720455; ?>
<?php unset($__componentOriginal9383433c9194439a213c031c55720455); ?>
<?php endif; ?>
                            <?php if($service->is_featured): ?><span class="a-badge a-badge--featured"><i class="fas fa-star"></i>Homepage</span><?php endif; ?>
                        </td>
                        <td>
                            <div class="a-actions">
                                <?php if($trash): ?>
                                    <form method="post" action="<?php echo e(route('admin.services.restore', $service->id)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                                        <button class="btn btn-sm btn-outline-success" type="submit"><i class="fas fa-undo me-1"></i>Restaurar</button>
                                    </form>
                                <?php else: ?>
                                    <?php if($service->isPublished()): ?>
                                        <a href="<?php echo e(route('services.show', $service->slug)); ?>" class="btn btn-sm btn-light" target="_blank" title="Ver no site" aria-label="Ver no site"><i class="fas fa-external-link-alt"></i></a>
                                    <?php endif; ?>
                                    <form method="post" action="<?php echo e(route('admin.services.toggle', $service)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                                        <input type="hidden" name="action" value="<?php echo e($service->is_featured ? 'unfeature' : 'feature'); ?>">
                                        <button class="btn btn-sm btn-light" type="submit" title="<?php echo e($service->is_featured ? 'Retirar da homepage' : 'Mostrar na homepage'); ?>" aria-label="<?php echo e($service->is_featured ? 'Retirar da homepage' : 'Mostrar na homepage'); ?>"><i class="<?php echo e($service->is_featured ? 'fas' : 'far'); ?> fa-star text-warning"></i></button>
                                    </form>
                                    <form method="post" action="<?php echo e(route('admin.services.toggle', $service)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                                        <input type="hidden" name="action" value="<?php echo e($service->isPublished() ? 'unpublish' : 'publish'); ?>">
                                        <button class="btn btn-sm btn-light" type="submit"><?php echo e($service->isPublished() ? 'Despublicar' : 'Publicar'); ?></button>
                                    </form>
                                    <a href="<?php echo e(route('admin.services.edit', $service)); ?>" class="btn btn-sm btn-outline-primary" aria-label="Editar"><i class="fas fa-pen"></i></a>
                                    <?php if (isset($component)) { $__componentOriginal909d6040ab4a08fed786f989f818de3a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal909d6040ab4a08fed786f989f818de3a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.delete','data' => ['action' => route('admin.services.destroy', $service),'confirm' => 'Enviar o serviço «'.e($service->title).'» para o lixo? Poderá restaurá-lo depois.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.delete'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['action' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.services.destroy', $service)),'confirm' => 'Enviar o serviço «'.e($service->title).'» para o lixo? Poderá restaurá-lo depois.']); ?>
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
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<?php if($sortable && $services->isNotEmpty()): ?><p class="small text-muted mt-2"><i class="fas fa-info-circle me-1"></i>Arraste as linhas para definir a ordem dos serviços no website.</p><?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/admin/services/index.blade.php ENDPATH**/ ?>