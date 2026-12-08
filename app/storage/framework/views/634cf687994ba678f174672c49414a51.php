
<div class="row g-3">
    <div class="col-lg-8">
        <form class="d-flex gap-2 mb-3 flex-wrap" method="get" action="<?php echo e(route('admin.media.picker')); ?>" data-picker-search>
            <input type="search" name="q" value="<?php echo e($filters['q'] ?? ''); ?>" class="form-control" style="max-width:240px" placeholder="Pesquisar" aria-label="Pesquisar">
            <select name="pasta" class="form-select" style="max-width:180px" aria-label="Pasta">
                <option value="">Todas as pastas</option>
                <?php $__currentLoopData = $folders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($key); ?>" <?php if(($filters['pasta'] ?? '') === $key): echo 'selected'; endif; ?>><?php echo e($label); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <button class="btn btn-outline-primary" type="submit"><i class="fas fa-search"></i></button>
        </form>
        <?php if($items->isEmpty()): ?>
            <div class="a-empty"><i class="far fa-image"></i>Nenhuma imagem encontrada.</div>
        <?php else: ?>
            <div class="a-media-grid">
                <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <button type="button" class="a-media-item is-selectable p-0 text-start"
                            data-pick="<?php echo e(json_encode(['id' => $item->id, 'title' => $item->title, 'thumb' => $item->url('thumb'), 'is_placeholder' => $item->is_placeholder])); ?>">
                        <span class="a-media-item__img <?php echo e($item->folder === 'logotipos' ? 'is-logo' : ''); ?>"><img src="<?php echo e($item->url('thumb')); ?>" alt="" loading="lazy"></span>
                        <?php if($item->is_placeholder): ?><span class="a-badge a-badge--placeholder">Ilustrativa</span><?php endif; ?>
                        <span class="a-media-item__meta"><strong><?php echo e($item->title ?: $item->original_name); ?></strong><span><?php if($item->width): ?><?php echo e($item->width); ?>×<?php echo e($item->height); ?><?php endif; ?></span></span>
                    </button>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <div class="mt-3"><?php echo e($items->links()); ?></div>
        <?php endif; ?>
    </div>
    <div class="col-lg-4">
        <div class="a-card">
            <div class="a-card__head"><h2>Carregar nova imagem</h2></div>
            <div class="a-card__body">
                <form method="post" action="<?php echo e(route('admin.media.store')); ?>" enctype="multipart/form-data" data-picker-upload>
                    <input type="file" name="files[]" class="form-control mb-2" accept="image/jpeg,image/png,image/webp" required aria-label="Ficheiro">
                    <select name="folder" class="form-select mb-2" aria-label="Pasta">
                        <?php $__currentLoopData = $folders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($key); ?>" <?php if(($filters['pasta'] ?? 'geral') === $key): echo 'selected'; endif; ?>><?php echo e($label); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <input type="text" name="alt" class="form-control mb-2" placeholder="Texto alternativo (ALT)" aria-label="Texto alternativo">
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="is_placeholder" value="1" id="pick_placeholder">
                        <label class="form-check-label small" for="pick_placeholder">Imagem ilustrativa</label>
                    </div>
                    <button type="submit" class="btn btn-primary w-100"><i class="fas fa-upload me-1"></i>Carregar e seleccionar</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/admin/media/picker.blade.php ENDPATH**/ ?>