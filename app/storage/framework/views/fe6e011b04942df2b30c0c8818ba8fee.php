<?php $__env->startSection('title', 'Páginas'); ?>
<?php $__env->startSection('breadcrumbs'); ?><li>Páginas</li><?php $__env->stopSection(); ?>
<?php $__env->startSection('actions'); ?>
    <a href="<?php echo e(route('admin.pages.create')); ?>" class="btn btn-primary"><i class="fas fa-plus me-1"></i>Nova página</a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="alert alert-info small"><i class="fas fa-info-circle me-1"></i>As <strong>páginas de sistema</strong> correspondem a páginas fixas do website (Sobre nós, Serviços, Contactos…): aqui define o título, a imagem de cabeçalho, a introdução e o SEO. As restantes são páginas livres (ex.: Política de Privacidade).</div>
<div class="a-card">
    <div class="table-responsive">
        <table class="table a-table a-table-responsive-stack">
            <thead><tr><th style="width:80px"></th><th>Página</th><th>Endereço</th><th>Estado</th><th class="text-end">Acções</th></tr></thead>
            <tbody>
            <?php $__currentLoopData = $pages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php if($page->image): ?><img src="<?php echo e($page->image->url('thumb')); ?>" alt="" class="a-thumb"><?php else: ?><span class="a-thumb d-inline-block"></span><?php endif; ?></td>
                    <td data-label="Página">
                        <a href="<?php echo e(route('admin.pages.edit', $page)); ?>" class="a-title"><?php echo e($page->title); ?></a>
                        <?php if($page->is_system): ?><span class="a-badge a-badge--info ms-1">Sistema</span><?php endif; ?>
                        <?php if($page->subtitle): ?><div class="small text-muted"><?php echo e(\Illuminate\Support\Str::limit($page->subtitle, 90)); ?></div><?php endif; ?>
                    </td>
                    <td data-label="Endereço" class="small text-muted"><?php echo e(parse_url($page->url(), PHP_URL_PATH) ?: '/'); ?></td>
                    <td data-label="Estado"><?php if (isset($component)) { $__componentOriginal9383433c9194439a213c031c55720455 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9383433c9194439a213c031c55720455 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.status','data' => ['status' => (bool) $page->is_published]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.status'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute((bool) $page->is_published)]); ?>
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
                        <?php if($page->is_published): ?><a href="<?php echo e($page->url()); ?>" class="btn btn-sm btn-light" target="_blank" aria-label="Ver no site"><i class="fas fa-external-link-alt"></i></a><?php endif; ?>
                        <a href="<?php echo e(route('admin.pages.edit', $page)); ?>" class="btn btn-sm btn-outline-primary" aria-label="Editar"><i class="fas fa-pen"></i></a>
                        <?php if (! ($page->is_system)): ?>
                            <?php if (isset($component)) { $__componentOriginal909d6040ab4a08fed786f989f818de3a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal909d6040ab4a08fed786f989f818de3a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.delete','data' => ['action' => route('admin.pages.destroy', $page),'confirm' => 'Eliminar a página «'.e($page->title).'»? As ligações dos menus para esta página deixam de funcionar.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.delete'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['action' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.pages.destroy', $page)),'confirm' => 'Eliminar a página «'.e($page->title).'»? As ligações dos menus para esta página deixam de funcionar.']); ?>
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
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/admin/pages/index.blade.php ENDPATH**/ ?>