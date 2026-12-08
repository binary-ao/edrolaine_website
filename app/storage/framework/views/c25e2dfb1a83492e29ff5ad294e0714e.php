<?php $__env->startSection('title', 'Galeria'); ?>
<?php $__env->startSection('breadcrumbs'); ?><li>Galeria</li><?php $__env->stopSection(); ?>
<?php $__env->startSection('actions'); ?>
    <a href="<?php echo e(route('admin.gallery.create')); ?>" class="btn btn-primary"><i class="fas fa-plus me-1"></i>Novo álbum</a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="alert alert-warning small"><i class="fas fa-exclamation-triangle me-1"></i>A galeria mostra fotografias reais das actividades da empresa. Imagens de banco de imagens devem ser marcadas como ilustrativas ao carregar.</div>
<?php echo $__env->make('admin.partials.state-tabs', ['route' => 'admin.gallery.index', 'tabs' => ['' => 'Todos', 'published' => 'Publicados', 'draft' => 'Rascunhos']], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php ($trash = ($filters['estado'] ?? null) === 'lixo'); ?>
<div class="a-card">
    <?php if($albums->isEmpty()): ?>
        <div class="a-empty"><i class="far fa-images"></i><?php echo e($trash ? 'O lixo está vazio.' : 'Nenhum álbum encontrado.'); ?></div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table a-table a-table-responsive-stack">
                <thead><tr><th style="width:30px"></th><th style="width:80px"></th><th>Álbum</th><th>Fotografias</th><th>Estado</th><th class="text-end">Acções</th></tr></thead>
                <tbody <?php if($sortable): ?> data-sortable-url="<?php echo e(route('admin.gallery.sort')); ?>" <?php endif; ?>>
                <?php $__currentLoopData = $albums; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $album): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php ($img = $album->primaryImage()); ?>
                    <tr data-id="<?php echo e($album->id); ?>">
                        <td><?php if($sortable): ?><i class="fas fa-grip-vertical a-drag" title="Arrastar para ordenar"></i><?php endif; ?></td>
                        <td><?php if($img): ?><img src="<?php echo e($img->url('thumb')); ?>" alt="" class="a-thumb" draggable="false"><?php else: ?><span class="a-thumb d-inline-block"></span><?php endif; ?></td>
                        <td data-label="Álbum">
                            <?php if($trash): ?><span class="a-title"><?php echo e($album->title); ?></span><?php else: ?><a href="<?php echo e(route('admin.gallery.edit', $album)); ?>" class="a-title"><?php echo e($album->title); ?></a><?php endif; ?>
                            <div class="small text-muted"><?php echo e(collect([$album->dateLabel(), $album->location])->filter()->implode(' · ') ?: '—'); ?></div>
                        </td>
                        <td data-label="Fotografias" class="small"><?php echo e($album->gallery_count); ?></td>
                        <td data-label="Estado"><?php if (isset($component)) { $__componentOriginal9383433c9194439a213c031c55720455 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9383433c9194439a213c031c55720455 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.status','data' => ['status' => $album->status]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.status'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($album->status)]); ?>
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
                        <td>
                            <div class="a-actions">
                                <?php if($trash): ?>
                                    <form method="post" action="<?php echo e(route('admin.gallery.restore', $album->id)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                                        <button class="btn btn-sm btn-outline-success" type="submit"><i class="fas fa-undo me-1"></i>Restaurar</button>
                                    </form>
                                <?php else: ?>
                                    <?php if($album->isPublished()): ?>
                                        <a href="<?php echo e($album->url()); ?>" class="btn btn-sm btn-light" target="_blank" aria-label="Ver no site"><i class="fas fa-external-link-alt"></i></a>
                                    <?php endif; ?>
                                    <form method="post" action="<?php echo e(route('admin.gallery.toggle', $album)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                                        <input type="hidden" name="action" value="<?php echo e($album->isPublished() ? 'unpublish' : 'publish'); ?>">
                                        <button class="btn btn-sm btn-light" type="submit"><?php echo e($album->isPublished() ? 'Despublicar' : 'Publicar'); ?></button>
                                    </form>
                                    <a href="<?php echo e(route('admin.gallery.edit', $album)); ?>" class="btn btn-sm btn-outline-primary" aria-label="Editar"><i class="fas fa-pen"></i></a>
                                    <?php if (isset($component)) { $__componentOriginal909d6040ab4a08fed786f989f818de3a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal909d6040ab4a08fed786f989f818de3a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.delete','data' => ['action' => route('admin.gallery.destroy', $album),'confirm' => 'Enviar o álbum «'.e($album->title).'» para o lixo?']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.delete'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['action' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.gallery.destroy', $album)),'confirm' => 'Enviar o álbum «'.e($album->title).'» para o lixo?']); ?>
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
<?php if($sortable && $albums->isNotEmpty()): ?><p class="small text-muted mt-2"><i class="fas fa-info-circle me-1"></i>Arraste as linhas para definir a ordem dos álbuns no website.</p><?php endif; ?>
<div class="mt-3"><?php echo e($albums->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/admin/gallery/index.blade.php ENDPATH**/ ?>