<?php $__env->startSection('title', 'Conteúdos institucionais'); ?>
<?php $__env->startSection('breadcrumbs'); ?><li>Conteúdos institucionais</li><?php $__env->stopSection(); ?>
<?php $__env->startSection('actions'); ?>
    <a href="<?php echo e(route('admin.blocks.create', ['grupo' => $group->value])); ?>" class="btn btn-primary"><i class="fas fa-plus me-1"></i>Adicionar a «<?php echo e($group->label()); ?>»</a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<nav class="a-tabs" aria-label="Grupos de conteúdos">
    <?php $__currentLoopData = \App\Enums\BlockGroup::cases(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route('admin.blocks.index', ['grupo' => $g->value])); ?>" class="<?php echo e($g === $group ? 'active' : ''); ?>"><?php echo e($g->label()); ?> <span class="text-muted small">(<?php echo e($counts[$g->value] ?? 0); ?>)</span></a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</nav>

<div class="alert alert-info small"><i class="fas fa-info-circle me-1"></i><?php echo e($group->help()); ?></div>

<div class="a-card">
    <?php if($blocks->isEmpty()): ?>
        <div class="a-empty"><i class="fas fa-layer-group"></i>Ainda não há conteúdos neste grupo.</div>
    <?php else: ?>
        <table class="table a-table a-table-responsive-stack">
            <thead><tr><th style="width:30px"></th><th style="width:80px"></th><th>Conteúdo</th><th>Estado</th><th class="text-end">Acções</th></tr></thead>
            <tbody data-sortable-url="<?php echo e(route('admin.blocks.sort')); ?>">
            <?php $__currentLoopData = $blocks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $block): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr data-id="<?php echo e($block->id); ?>">
                    <td><i class="fas fa-grip-vertical a-drag" title="Arrastar para ordenar"></i></td>
                    <td>
                        <?php if($block->media): ?><img src="<?php echo e($block->media->url('thumb')); ?>" alt="" class="a-thumb" draggable="false">
                        <?php elseif($block->icon): ?><span class="a-thumb d-inline-flex align-items-center justify-content-center"><i class="<?php echo e($block->icon); ?> fa-lg"></i></span>
                        <?php elseif($block->value): ?><span class="a-thumb d-inline-flex align-items-center justify-content-center fw-bold"><?php echo e($block->value); ?><?php echo e($block->subtitle); ?></span>
                        <?php else: ?><span class="a-thumb d-inline-block"></span><?php endif; ?>
                    </td>
                    <td data-label="Conteúdo">
                        <a href="<?php echo e(route('admin.blocks.edit', $block)); ?>" class="a-title"><?php echo e($block->title); ?></a>
                        <div class="small text-muted"><?php echo e(\Illuminate\Support\Str::limit(collect([$block->subtitle, $block->body])->filter()->implode(' · '), 110)); ?></div>
                        <?php if($block->notes): ?><div class="small text-warning-emphasis"><i class="fas fa-sticky-note me-1"></i><?php echo e($block->notes); ?></div><?php endif; ?>
                    </td>
                    <td data-label="Estado">
                        <?php if (isset($component)) { $__componentOriginal9383433c9194439a213c031c55720455 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9383433c9194439a213c031c55720455 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.status','data' => ['status' => (bool) $block->is_published]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.status'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute((bool) $block->is_published)]); ?>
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
                        <?php if($block->is_example): ?><span class="a-badge a-badge--placeholder">Exemplo</span><?php endif; ?>
                    </td>
                    <td><div class="a-actions">
                        <a href="<?php echo e(route('admin.blocks.edit', $block)); ?>" class="btn btn-sm btn-outline-primary" aria-label="Editar"><i class="fas fa-pen"></i></a>
                        <?php if (isset($component)) { $__componentOriginal909d6040ab4a08fed786f989f818de3a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal909d6040ab4a08fed786f989f818de3a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.delete','data' => ['action' => route('admin.blocks.destroy', $block),'confirm' => 'Eliminar «'.e($block->title).'»?']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.delete'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['action' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.blocks.destroy', $block)),'confirm' => 'Eliminar «'.e($block->title).'»?']); ?>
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
<p class="small text-muted mt-2"><i class="fas fa-info-circle me-1"></i>Arraste as linhas para definir a ordem. A secção da homepage correspondente activa-se em <a href="<?php echo e(route('admin.homepage.edit')); ?>">Homepage</a>.</p>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/admin/blocks/index.blade.php ENDPATH**/ ?>