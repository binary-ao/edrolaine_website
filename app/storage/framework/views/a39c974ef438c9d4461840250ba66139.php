
<?php ($current = $filters['estado'] ?? ''); ?>
<div class="a-toolbar">
    <nav class="a-tabs mb-0" aria-label="Filtrar por estado">
        <?php $__currentLoopData = $tabs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route($route, array_filter(['estado' => $key, 'q' => $filters['q'] ?? null]))); ?>" class="<?php echo e((string) $current === (string) $key ? 'active' : ''); ?>"><?php echo e($label); ?></a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php if(($trashCount ?? 0) > 0): ?>
            <a href="<?php echo e(route($route, ['estado' => 'lixo'])); ?>" class="<?php echo e($current === 'lixo' ? 'active' : ''); ?>"><i class="far fa-trash-alt me-1"></i>Lixo (<?php echo e($trashCount); ?>)</a>
        <?php endif; ?>
    </nav>
    <form method="get" action="<?php echo e(route($route)); ?>" class="d-flex gap-2 flex-wrap" role="search">
        <?php if($current): ?><input type="hidden" name="estado" value="<?php echo e($current); ?>"><?php endif; ?>
        <?php if(! empty($categories)): ?>
            <label class="visually-hidden" for="f-categoria">Categoria</label>
            <select name="categoria" id="f-categoria" class="form-select form-select-sm" style="width:auto" onchange="this.form.submit()">
                <option value="">Todas as categorias</option>
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id => $name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($id); ?>" <?php if((string) ($filters['categoria'] ?? '') === (string) $id): echo 'selected'; endif; ?>><?php echo e($name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        <?php endif; ?>
        <label class="visually-hidden" for="f-q">Pesquisar</label>
        <input type="search" name="q" id="f-q" value="<?php echo e($filters['q'] ?? ''); ?>" class="form-control form-control-sm" placeholder="Pesquisar…" style="width:200px">
        <button class="btn btn-sm btn-outline-secondary" type="submit"><i class="fas fa-search"></i><span class="visually-hidden">Pesquisar</span></button>
    </form>
</div>
<?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/admin/partials/state-tabs.blade.php ENDPATH**/ ?>