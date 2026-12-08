<?php $__env->startSection('title', 'Pedidos de proposta'); ?>
<?php $__env->startSection('breadcrumbs'); ?><li>Pedidos de proposta</li><?php $__env->stopSection(); ?>
<?php $__env->startSection('actions'); ?>
    <a href="<?php echo e(route('admin.quotations.export', request()->only(['q', 'estado', 'servico']))); ?>" class="btn btn-light"><i class="fas fa-file-csv me-1"></i>Exportar CSV</a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<?php ($current = $filters['estado'] ?? ''); ?>
<nav class="a-tabs" aria-label="Filtrar por estado">
    <a href="<?php echo e(route('admin.quotations.index')); ?>" class="<?php echo e($current === '' ? 'active' : ''); ?>">Todos</a>
    <a href="<?php echo e(route('admin.quotations.index', ['estado' => 'abertos'])); ?>" class="<?php echo e($current === 'abertos' ? 'active' : ''); ?>">Em aberto</a>
    <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route('admin.quotations.index', ['estado' => $status->value])); ?>" class="<?php echo e($current === $status->value ? 'active' : ''); ?>"><?php echo e($status->label()); ?> <span class="text-muted small">(<?php echo e($counts[$status->value] ?? 0); ?>)</span></a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</nav>
<form method="get" class="a-toolbar" role="search">
    <?php if($current): ?><input type="hidden" name="estado" value="<?php echo e($current); ?>"><?php endif; ?>
    <div class="d-flex gap-2 flex-wrap ms-auto">
        <label class="visually-hidden" for="f-servico">Serviço</label>
        <select name="servico" id="f-servico" class="form-select form-select-sm" style="width:auto" onchange="this.form.submit()">
            <option value="">Todos os serviços</option>
            <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id => $title): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($id); ?>" <?php if((string) ($filters['servico'] ?? '') === (string) $id): echo 'selected'; endif; ?>><?php echo e($title); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <label class="visually-hidden" for="f-q">Pesquisar</label>
        <input type="search" name="q" id="f-q" value="<?php echo e($filters['q'] ?? ''); ?>" class="form-control form-control-sm" placeholder="Referência, nome, e-mail…" style="width:220px">
        <button class="btn btn-sm btn-outline-secondary" type="submit"><i class="fas fa-search"></i><span class="visually-hidden">Pesquisar</span></button>
    </div>
</form>
<div class="a-card">
    <?php if($quotations->isEmpty()): ?>
        <div class="a-empty"><i class="fas fa-file-signature"></i>Nenhum pedido de proposta.</div>
    <?php else: ?>
        <table class="table a-table a-table-responsive-stack">
            <thead><tr><th>Referência</th><th>Cliente</th><th>Serviço</th><th>Estado</th><th>Recebido</th><th class="text-end"></th></tr></thead>
            <tbody>
            <?php $__currentLoopData = $quotations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $q): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr class="<?php echo \Illuminate\Support\Arr::toCssClasses(['a-unread' => ! $q->read_at]); ?>">
                    <td data-label="Referência"><a href="<?php echo e(route('admin.quotations.show', $q)); ?>" class="a-title"><?php echo e($q->reference); ?></a><?php if($q->attachments_count): ?><i class="fas fa-paperclip ms-1 text-muted" title="<?php echo e($q->attachments_count); ?> anexo(s)"></i><?php endif; ?></td>
                    <td data-label="Cliente"><?php echo e($q->name); ?><div class="small text-muted"><?php echo e($q->organization); ?></div></td>
                    <td data-label="Serviço" class="small"><?php echo e($q->service?->title ?? $q->service_label ?? '—'); ?></td>
                    <td data-label="Estado"><span class="a-status a-status--<?php echo e($q->status->color()); ?>"><?php echo e($q->status->label()); ?></span><?php if($q->assignee): ?><div class="small text-muted"><?php echo e($q->assignee->name); ?></div><?php endif; ?></td>
                    <td data-label="Recebido" class="small text-muted"><?php echo e($q->created_at->format('d/m/Y H:i')); ?></td>
                    <td><div class="a-actions"><a href="<?php echo e(route('admin.quotations.show', $q)); ?>" class="btn btn-sm btn-outline-primary" aria-label="Abrir"><i class="fas fa-eye"></i></a></div></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
<div class="mt-3"><?php echo e($quotations->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/admin/quotations/index.blade.php ENDPATH**/ ?>