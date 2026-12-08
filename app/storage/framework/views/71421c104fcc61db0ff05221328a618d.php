<?php $__env->startSection('title', 'Clientes'); ?>
<?php $__env->startSection('breadcrumbs'); ?><li>Clientes</li><?php $__env->stopSection(); ?>
<?php $__env->startSection('actions'); ?>
    <a href="<?php echo e(route('admin.clients.create')); ?>" class="btn btn-primary"><i class="fas fa-plus me-1"></i>Novo cliente</a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="alert alert-warning small"><i class="fas fa-exclamation-triangle me-1"></i>Publique apenas clientes confirmados. Sem logótipo oficial, o nome aparece em texto (não use logótipos não autorizados).</div>
<div class="a-card">
    <?php if($clients->isEmpty()): ?>
        <div class="a-empty"><i class="fas fa-landmark"></i>Nenhum cliente.</div>
    <?php else: ?>
        <table class="table a-table a-table-responsive-stack">
            <thead><tr><th style="width:30px"></th><th style="width:80px"></th><th>Cliente</th><th>Local / sector</th><th>Estado</th><th class="text-end">Acções</th></tr></thead>
            <tbody data-sortable-url="<?php echo e(route('admin.clients.sort')); ?>">
            <?php $__currentLoopData = $clients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $client): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr data-id="<?php echo e($client->id); ?>">
                    <td><i class="fas fa-grip-vertical a-drag" title="Arrastar para ordenar"></i></td>
                    <td><?php if($client->logo): ?><img src="<?php echo e($client->logo->url('thumb')); ?>" alt="" class="a-thumb" style="object-fit:contain;background:#fff" draggable="false"><?php else: ?><span class="a-thumb d-inline-flex align-items-center justify-content-center small text-muted">texto</span><?php endif; ?></td>
                    <td data-label="Cliente"><a href="<?php echo e(route('admin.clients.edit', $client)); ?>" class="a-title"><?php echo e($client->name); ?></a><?php if($client->acronym): ?> <span class="text-muted">(<?php echo e($client->acronym); ?>)</span><?php endif; ?></td>
                    <td data-label="Local / sector" class="small text-muted"><?php echo e(collect([$client->location, $client->sector])->filter()->implode(' · ') ?: '—'); ?></td>
                    <td data-label="Estado">
                        <?php if (isset($component)) { $__componentOriginal9383433c9194439a213c031c55720455 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9383433c9194439a213c031c55720455 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.status','data' => ['status' => (bool) $client->is_published]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.status'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute((bool) $client->is_published)]); ?>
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
                        <?php if($client->is_featured): ?><span class="a-badge a-badge--featured"><i class="fas fa-star"></i>Homepage</span><?php endif; ?>
                    </td>
                    <td><div class="a-actions">
                        <a href="<?php echo e(route('admin.clients.edit', $client)); ?>" class="btn btn-sm btn-outline-primary" aria-label="Editar"><i class="fas fa-pen"></i></a>
                        <?php if (isset($component)) { $__componentOriginal909d6040ab4a08fed786f989f818de3a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal909d6040ab4a08fed786f989f818de3a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.delete','data' => ['action' => route('admin.clients.destroy', $client),'confirm' => 'Eliminar o cliente «'.e($client->name).'»?']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.delete'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['action' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.clients.destroy', $client)),'confirm' => 'Eliminar o cliente «'.e($client->name).'»?']); ?>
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
<p class="small text-muted mt-2"><i class="fas fa-info-circle me-1"></i>Arraste as linhas para definir a ordem no website.</p>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/admin/clients/index.blade.php ENDPATH**/ ?>