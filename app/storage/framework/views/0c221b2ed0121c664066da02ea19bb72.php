<?php $__env->startSection('title', 'Pedido '.$quotation->reference); ?>
<?php $__env->startSection('breadcrumbs'); ?><li><a href="<?php echo e(route('admin.quotations.index')); ?>">Pedidos de proposta</a></li><li><?php echo e($quotation->reference); ?></li><?php $__env->stopSection(); ?>
<?php $__env->startSection('actions'); ?>
    <a href="mailto:<?php echo e($quotation->email); ?>?subject=<?php echo e(rawurlencode('Proposta '.$quotation->reference)); ?>" class="btn btn-primary"><i class="fas fa-reply me-1"></i>Responder por e-mail</a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="a-form-grid">
    <div>
        <div class="a-card">
            <div class="a-card__head"><h2>Pedido</h2><span class="a-status a-status--<?php echo e($quotation->status->color()); ?>"><?php echo e($quotation->status->label()); ?></span></div>
            <div class="a-card__body">
                <dl class="a-dl">
                    <dt>Serviço</dt><dd><?php echo e($quotation->service?->title ?? $quotation->service_label ?? 'Não indicado'); ?></dd>
                    <dt>Recebido</dt><dd><?php echo e($quotation->created_at->format('d/m/Y H:i')); ?></dd>
                </dl>
                <div class="a-message-body"><?php echo e($quotation->description); ?></div>
                <?php if($quotation->attachments->isNotEmpty()): ?>
                    <div class="a-section-title">Anexos</div>
                    <ul class="list-unstyled mb-0">
                        <?php $__currentLoopData = $quotation->attachments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $file): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li class="mb-1"><i class="<?php echo e($file->icon()); ?> me-1 text-muted"></i><a href="<?php echo e(route('admin.quotations.attachments.download', [$quotation, $file->id])); ?>"><?php echo e($file->original_name); ?></a> <span class="small text-muted">(<?php echo e($file->humanSize()); ?>)</span></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
        <div class="a-card" id="notas">
            <div class="a-card__head"><h2>Notas internas e histórico</h2></div>
            <div class="a-card__body">
                <form method="post" action="<?php echo e(route('admin.quotations.notes.store', $quotation)); ?>" class="mb-3">
                    <?php echo csrf_field(); ?>
                    <?php if (isset($component)) { $__componentOriginal694712473b787cd740db4e46be9da3f9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal694712473b787cd740db4e46be9da3f9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.textarea','data' => ['name' => 'body','label' => 'Nova nota','rows' => '3','maxlength' => '3000']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.textarea'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'body','label' => 'Nova nota','rows' => '3','maxlength' => '3000']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal694712473b787cd740db4e46be9da3f9)): ?>
<?php $attributes = $__attributesOriginal694712473b787cd740db4e46be9da3f9; ?>
<?php unset($__attributesOriginal694712473b787cd740db4e46be9da3f9); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal694712473b787cd740db4e46be9da3f9)): ?>
<?php $component = $__componentOriginal694712473b787cd740db4e46be9da3f9; ?>
<?php unset($__componentOriginal694712473b787cd740db4e46be9da3f9); ?>
<?php endif; ?>
                    <button type="submit" class="btn btn-sm btn-outline-primary"><i class="fas fa-plus me-1"></i>Adicionar nota</button>
                </form>
                <?php $__empty_1 = true; $__currentLoopData = $quotation->notes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $note): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="a-note">
                        <div class="a-note__meta"><?php echo e($note->user?->name ?? 'Sistema'); ?> · <?php echo e($note->created_at->format('d/m/Y H:i')); ?></div>
                        <div><?php echo e($note->body); ?></div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="small text-muted mb-0">Ainda não há notas.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="a-sticky">
        <div class="a-card">
            <div class="a-card__head"><h2>Cliente</h2></div>
            <div class="a-card__body">
                <dl class="a-dl">
                    <dt>Nome</dt><dd><?php echo e($quotation->name); ?></dd>
                    <?php if($quotation->organization): ?><dt>Instituição</dt><dd><?php echo e($quotation->organization); ?></dd><?php endif; ?>
                    <dt>E-mail</dt><dd><a href="mailto:<?php echo e($quotation->email); ?>"><?php echo e($quotation->email); ?></a></dd>
                    <?php if($quotation->phone): ?><dt>Telefone</dt><dd><a href="tel:<?php echo e(phone_href($quotation->phone)); ?>"><?php echo e($quotation->phone); ?></a></dd><?php endif; ?>
                </dl>
            </div>
        </div>
        <div class="a-card">
            <div class="a-card__head"><h2>Gestão</h2></div>
            <div class="a-card__body">
                <form method="post" action="<?php echo e(route('admin.quotations.update', $quotation)); ?>">
                    <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                    <?php if (isset($component)) { $__componentOriginalcaa826401539fc57a784dadbb5b3020d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalcaa826401539fc57a784dadbb5b3020d = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.select','data' => ['name' => 'status','label' => 'Estado','options' => $statuses,'value' => $quotation->status,'required' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.select'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'status','label' => 'Estado','options' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($statuses),'value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($quotation->status),'required' => true]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalcaa826401539fc57a784dadbb5b3020d)): ?>
<?php $attributes = $__attributesOriginalcaa826401539fc57a784dadbb5b3020d; ?>
<?php unset($__attributesOriginalcaa826401539fc57a784dadbb5b3020d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalcaa826401539fc57a784dadbb5b3020d)): ?>
<?php $component = $__componentOriginalcaa826401539fc57a784dadbb5b3020d; ?>
<?php unset($__componentOriginalcaa826401539fc57a784dadbb5b3020d); ?>
<?php endif; ?>
                    <?php if (isset($component)) { $__componentOriginalcaa826401539fc57a784dadbb5b3020d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalcaa826401539fc57a784dadbb5b3020d = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.select','data' => ['name' => 'assigned_to','label' => 'Responsável','options' => $users,'value' => $quotation->assigned_to,'placeholder' => '— Ninguém —']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.select'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'assigned_to','label' => 'Responsável','options' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($users),'value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($quotation->assigned_to),'placeholder' => '— Ninguém —']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalcaa826401539fc57a784dadbb5b3020d)): ?>
<?php $attributes = $__attributesOriginalcaa826401539fc57a784dadbb5b3020d; ?>
<?php unset($__attributesOriginalcaa826401539fc57a784dadbb5b3020d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalcaa826401539fc57a784dadbb5b3020d)): ?>
<?php $component = $__componentOriginalcaa826401539fc57a784dadbb5b3020d; ?>
<?php unset($__componentOriginalcaa826401539fc57a784dadbb5b3020d); ?>
<?php endif; ?>
                    <button type="submit" class="btn btn-primary w-100"><i class="far fa-save me-1"></i>Guardar</button>
                </form>
            </div>
        </div>
        <?php if (isset($component)) { $__componentOriginal909d6040ab4a08fed786f989f818de3a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal909d6040ab4a08fed786f989f818de3a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.delete','data' => ['action' => route('admin.quotations.destroy', $quotation),'label' => 'Eliminar pedido','size' => 'md','confirm' => 'Eliminar o pedido '.e($quotation->reference).' e os respectivos anexos?']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.delete'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['action' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.quotations.destroy', $quotation)),'label' => 'Eliminar pedido','size' => 'md','confirm' => 'Eliminar o pedido '.e($quotation->reference).' e os respectivos anexos?']); ?>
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
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/admin/quotations/show.blade.php ENDPATH**/ ?>