

<?php $__env->startSection('title', 'Biblioteca de media'); ?>
<?php $__env->startSection('breadcrumbs'); ?><li>Biblioteca de media</li><?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<?php if($placeholderCount > 0): ?>
    <div class="alert alert-warning small d-flex gap-2 align-items-start">
        <i class="fas fa-exclamation-triangle mt-1"></i>
        <div>Existem <strong><?php echo e($placeholderCount); ?></strong> imagens ilustrativas a substituir por fotografias reais.
            <a href="<?php echo e(route('admin.media.index', ['estado' => 'ilustrativa'])); ?>">Ver lista</a>. Para substituir: abra a imagem e use «Substituir ficheiro» — todas as páginas que a usam ficam actualizadas.</div>
    </div>
<?php endif; ?>

<div class="a-card mb-3">
    <div class="a-card__head"><h2><i class="fas fa-cloud-upload-alt me-2 text-muted"></i>Carregar ficheiros</h2></div>
    <div class="a-card__body">
        <form method="post" action="<?php echo e(route('admin.media.store')); ?>" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <div class="row g-3">
                <div class="col-lg-5">
                    <label class="a-dropzone d-block mb-0" for="media_files">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <strong>Arraste ficheiros para aqui</strong> ou clique para escolher<br>
                        <small>JPG, JPEG, PNG, WebP ou PDF · até 8 MB · máx. 20</small>
                        <input type="file" id="media_files" name="files[]" accept=".jpg,.jpeg,.png,.webp,.pdf,image/jpeg,image/png,image/webp,application/pdf" multiple class="d-none" data-preview="media_previews">
                    </label>
                    <div class="a-previews" id="media_previews"></div>
                </div>
                <div class="col-lg-7">
                    <div class="row g-2">
                        <div class="col-md-6"><?php if (isset($component)) { $__componentOriginalcaa826401539fc57a784dadbb5b3020d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalcaa826401539fc57a784dadbb5b3020d = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.select','data' => ['name' => 'folder','label' => 'Pasta','options' => $folders,'value' => 'geral']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.select'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'folder','label' => 'Pasta','options' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($folders),'value' => 'geral']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalcaa826401539fc57a784dadbb5b3020d)): ?>
<?php $attributes = $__attributesOriginalcaa826401539fc57a784dadbb5b3020d; ?>
<?php unset($__attributesOriginalcaa826401539fc57a784dadbb5b3020d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalcaa826401539fc57a784dadbb5b3020d)): ?>
<?php $component = $__componentOriginalcaa826401539fc57a784dadbb5b3020d; ?>
<?php unset($__componentOriginalcaa826401539fc57a784dadbb5b3020d); ?>
<?php endif; ?></div>
                        <div class="col-md-6"><?php if (isset($component)) { $__componentOriginal187e7f8ae725d0d7c586a97e85953c03 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal187e7f8ae725d0d7c586a97e85953c03 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.input','data' => ['name' => 'title','label' => 'Título (opcional)']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'title','label' => 'Título (opcional)']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal187e7f8ae725d0d7c586a97e85953c03)): ?>
<?php $attributes = $__attributesOriginal187e7f8ae725d0d7c586a97e85953c03; ?>
<?php unset($__attributesOriginal187e7f8ae725d0d7c586a97e85953c03); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal187e7f8ae725d0d7c586a97e85953c03)): ?>
<?php $component = $__componentOriginal187e7f8ae725d0d7c586a97e85953c03; ?>
<?php unset($__componentOriginal187e7f8ae725d0d7c586a97e85953c03); ?>
<?php endif; ?></div>
                    </div>
                    <?php if (isset($component)) { $__componentOriginal187e7f8ae725d0d7c586a97e85953c03 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal187e7f8ae725d0d7c586a97e85953c03 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.input','data' => ['name' => 'alt','label' => 'Texto alternativo (ALT)','help' => 'Descrição da imagem para leitores de ecrã e motores de busca.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'alt','label' => 'Texto alternativo (ALT)','help' => 'Descrição da imagem para leitores de ecrã e motores de busca.']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal187e7f8ae725d0d7c586a97e85953c03)): ?>
<?php $attributes = $__attributesOriginal187e7f8ae725d0d7c586a97e85953c03; ?>
<?php unset($__attributesOriginal187e7f8ae725d0d7c586a97e85953c03); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal187e7f8ae725d0d7c586a97e85953c03)): ?>
<?php $component = $__componentOriginal187e7f8ae725d0d7c586a97e85953c03; ?>
<?php unset($__componentOriginal187e7f8ae725d0d7c586a97e85953c03); ?>
<?php endif; ?>
                    <?php if (isset($component)) { $__componentOriginal187e7f8ae725d0d7c586a97e85953c03 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal187e7f8ae725d0d7c586a97e85953c03 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.input','data' => ['name' => 'credit','label' => 'Crédito / fonte (opcional)','help' => 'Ex.: autor da fotografia ou banco de imagens.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'credit','label' => 'Crédito / fonte (opcional)','help' => 'Ex.: autor da fotografia ou banco de imagens.']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal187e7f8ae725d0d7c586a97e85953c03)): ?>
<?php $attributes = $__attributesOriginal187e7f8ae725d0d7c586a97e85953c03; ?>
<?php unset($__attributesOriginal187e7f8ae725d0d7c586a97e85953c03); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal187e7f8ae725d0d7c586a97e85953c03)): ?>
<?php $component = $__componentOriginal187e7f8ae725d0d7c586a97e85953c03; ?>
<?php unset($__componentOriginal187e7f8ae725d0d7c586a97e85953c03); ?>
<?php endif; ?>
                    <?php if (isset($component)) { $__componentOriginal3ac63cebb29d2e595958e8cb368d65bb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3ac63cebb29d2e595958e8cb368d65bb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.switch','data' => ['name' => 'is_placeholder','label' => 'Imagem ilustrativa (a substituir mais tarde)']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.switch'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'is_placeholder','label' => 'Imagem ilustrativa (a substituir mais tarde)']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3ac63cebb29d2e595958e8cb368d65bb)): ?>
<?php $attributes = $__attributesOriginal3ac63cebb29d2e595958e8cb368d65bb; ?>
<?php unset($__attributesOriginal3ac63cebb29d2e595958e8cb368d65bb); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3ac63cebb29d2e595958e8cb368d65bb)): ?>
<?php $component = $__componentOriginal3ac63cebb29d2e595958e8cb368d65bb; ?>
<?php unset($__componentOriginal3ac63cebb29d2e595958e8cb368d65bb); ?>
<?php endif; ?>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-upload me-1"></i>Carregar</button>
                </div>
            </div>
        </form>
    </div>
</div>

<form class="a-toolbar" method="get" action="<?php echo e(route('admin.media.index')); ?>" role="search" data-no-lock>
    <input type="search" name="q" value="<?php echo e($filters['q'] ?? ''); ?>" class="form-control" style="max-width:260px" placeholder="Pesquisar" aria-label="Pesquisar">
    <select name="pasta" class="form-select" style="max-width:200px" aria-label="Pasta">
        <option value="">Todas as pastas</option>
        <?php $__currentLoopData = $folders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($key); ?>" <?php if(($filters['pasta'] ?? '') === $key): echo 'selected'; endif; ?>><?php echo e($label); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
    <select name="estado" class="form-select" style="max-width:200px" aria-label="Estado">
        <option value="">Todas</option>
        <option value="ilustrativa" <?php if(($filters['estado'] ?? '') === 'ilustrativa'): echo 'selected'; endif; ?>>Só ilustrativas</option>
    </select>
    <button class="btn btn-outline-primary" type="submit"><i class="fas fa-filter me-1"></i>Filtrar</button>
    <?php if(array_filter($filters)): ?><a href="<?php echo e(route('admin.media.index')); ?>" class="btn btn-link">Limpar</a><?php endif; ?>
</form>

<?php if($items->isEmpty()): ?>
    <div class="a-card"><div class="a-empty"><i class="fas fa-photo-video"></i>Nenhum ficheiro.</div></div>
<?php else: ?>
    <div class="a-media-grid">
        <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('admin.media.edit', $item)); ?>" class="a-media-item text-reset">
                <span class="a-media-item__img <?php echo e(in_array($item->folder, ['logotipos', 'clientes-parceiros'], true) ? 'is-logo' : ''); ?>">
                    <?php if($item->isPdf()): ?><span class="a-media-item__file"><i class="far fa-file-pdf"></i>PDF</span><?php else: ?><img src="<?php echo e($item->url('thumb')); ?>" alt="<?php echo e($item->alt); ?>" loading="lazy"><?php endif; ?>
                </span>
                <?php if($item->is_placeholder): ?><span class="a-badge a-badge--placeholder">Ilustrativa</span><?php endif; ?>
                <span class="a-media-item__meta">
                    <strong title="<?php echo e($item->title); ?>"><?php echo e($item->title ?: $item->original_name); ?></strong>
                    <span><?php echo e(strtoupper($item->extension)); ?> · <?php echo e($item->humanSize()); ?><?php if($item->width): ?> · <?php echo e($item->width); ?>×<?php echo e($item->height); ?><?php endif; ?></span>
                </span>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <div class="mt-3"><?php echo e($items->links()); ?></div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/admin/media/index.blade.php ENDPATH**/ ?>