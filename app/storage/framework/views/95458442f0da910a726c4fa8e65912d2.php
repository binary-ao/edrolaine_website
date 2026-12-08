<?php $__env->startSection('title', 'Projectos'); ?>
<?php $__env->startSection('breadcrumbs'); ?><li>Projectos</li><?php $__env->stopSection(); ?>
<?php $__env->startSection('actions'); ?>
    <a href="<?php echo e(route('admin.project-categories.index')); ?>" class="btn btn-light"><i class="fas fa-folder-tree me-1"></i>Categorias</a>
    <a href="<?php echo e(route('admin.projects.create')); ?>" class="btn btn-primary"><i class="fas fa-plus me-1"></i>Novo projecto</a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="alert alert-warning small"><i class="fas fa-exclamation-triangle me-1"></i>Publique apenas projectos realmente executados e confirmados, com autorização do cliente. Imagens de banco de imagens devem ser marcadas como ilustrativas.</div>
<?php echo $__env->make('admin.partials.state-tabs', ['route' => 'admin.projects.index', 'tabs' => ['' => 'Todos', 'published' => 'Publicados', 'draft' => 'Rascunhos', 'destaque' => 'Em destaque'], 'categories' => $categories], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php ($trash = ($filters['estado'] ?? null) === 'lixo'); ?>
<div class="a-card">
    <?php if($projects->isEmpty()): ?>
        <div class="a-empty"><i class="fas fa-briefcase"></i><?php echo e($trash ? 'O lixo está vazio.' : 'Nenhum projecto encontrado.'); ?></div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table a-table a-table-responsive-stack">
                <thead><tr><th style="width:80px"></th><th>Projecto</th><th>Categoria</th><th>Estado</th><th class="text-end">Acções</th></tr></thead>
                <tbody>
                <?php $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php ($img = $project->primaryImage()); ?>
                    <tr>
                        <td><?php if($img): ?><img src="<?php echo e($img->url('thumb')); ?>" alt="" class="a-thumb"><?php else: ?><span class="a-thumb d-inline-block"></span><?php endif; ?></td>
                        <td data-label="Projecto">
                            <?php if($trash): ?><span class="a-title"><?php echo e($project->title); ?></span><?php else: ?><a href="<?php echo e(route('admin.projects.edit', $project)); ?>" class="a-title"><?php echo e($project->title); ?></a><?php endif; ?>
                            <div class="small text-muted"><?php echo e(collect([$project->location, $project->period()])->filter()->implode(' · ')); ?> · <?php echo e($project->gallery_count); ?> imagem(ns)</div>
                        </td>
                        <td data-label="Categoria" class="small"><?php echo e($project->category?->name ?? '—'); ?></td>
                        <td data-label="Estado">
                            <?php if (isset($component)) { $__componentOriginal9383433c9194439a213c031c55720455 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9383433c9194439a213c031c55720455 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.status','data' => ['status' => $project->status]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.status'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($project->status)]); ?>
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
                            <?php if($project->is_featured): ?><span class="a-badge a-badge--featured"><i class="fas fa-star"></i>Destaque</span><?php endif; ?>
                            <?php if($project->is_illustrative): ?><span class="a-badge a-badge--placeholder">Ilustrativo</span><?php endif; ?>
                        </td>
                        <td>
                            <div class="a-actions">
                                <?php if($trash): ?>
                                    <form method="post" action="<?php echo e(route('admin.projects.restore', $project->id)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                                        <button class="btn btn-sm btn-outline-success" type="submit"><i class="fas fa-undo me-1"></i>Restaurar</button>
                                    </form>
                                <?php else: ?>
                                    <?php if($project->isPublished()): ?>
                                        <a href="<?php echo e(route('projects.show', $project->slug)); ?>" class="btn btn-sm btn-light" target="_blank" aria-label="Ver no site"><i class="fas fa-external-link-alt"></i></a>
                                    <?php endif; ?>
                                    <form method="post" action="<?php echo e(route('admin.projects.toggle', $project)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                                        <input type="hidden" name="action" value="<?php echo e($project->isPublished() ? 'unpublish' : 'publish'); ?>">
                                        <button class="btn btn-sm btn-light" type="submit"><?php echo e($project->isPublished() ? 'Despublicar' : 'Publicar'); ?></button>
                                    </form>
                                    <a href="<?php echo e(route('admin.projects.edit', $project)); ?>" class="btn btn-sm btn-outline-primary" aria-label="Editar"><i class="fas fa-pen"></i></a>
                                    <?php if (isset($component)) { $__componentOriginal909d6040ab4a08fed786f989f818de3a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal909d6040ab4a08fed786f989f818de3a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.delete','data' => ['action' => route('admin.projects.destroy', $project),'confirm' => 'Enviar o projecto «'.e($project->title).'» para o lixo?']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.delete'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['action' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.projects.destroy', $project)),'confirm' => 'Enviar o projecto «'.e($project->title).'» para o lixo?']); ?>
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
<div class="mt-3"><?php echo e($projects->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/admin/projects/index.blade.php ENDPATH**/ ?>