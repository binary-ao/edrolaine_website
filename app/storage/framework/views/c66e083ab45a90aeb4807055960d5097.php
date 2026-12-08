<?php $__env->startSection('title', 'Painel'); ?>

<?php $__env->startSection('content'); ?>
<div class="row g-3 mb-3">
    <?php
        $cards = [
            ['fas fa-truck-fast', 'Serviços', $stats['services_published'].' / '.$stats['services'], 'publicados', 'services.manage', 'admin.services.index'],
            ['fas fa-briefcase', 'Projectos', $stats['projects_published'].' / '.$stats['projects'], 'publicados', 'projects.manage', 'admin.projects.index'],
            ['fas fa-landmark', 'Clientes', $stats['clients'], 'publicados', 'clients.manage', 'admin.clients.index'],
            ['fas fa-handshake', 'Parceiros', $stats['partners'], 'publicados', 'partners.manage', 'admin.partners.index'],
        ];
        if ($canQuotations) { array_unshift($cards, ['fas fa-file-signature', 'Pedidos de proposta', $stats['quotations_open'], 'em aberto · '.$stats['quotations_new'].' novos', 'quotations.manage', 'admin.quotations.index']); }
        if ($canMessages) { array_splice($cards, $canQuotations ? 1 : 0, 0, [['fas fa-inbox', 'Mensagens', $stats['messages_unread'], 'não lidas de '.$stats['messages'], 'messages.manage', 'admin.messages.index']]); }
    ?>
    <?php $__currentLoopData = $cards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$icon, $label, $value, $sub, $ability, $route]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check($ability)): ?>
            <div class="col-sm-6 col-xl-4 col-xxl-2">
                <a href="<?php echo e(route($route)); ?>" class="a-stat text-reset text-decoration-none d-flex">
                    <span class="a-stat__icon"><i class="<?php echo e($icon); ?>"></i></span>
                    <span><span class="a-stat__value d-block"><?php echo e($value); ?></span><span class="a-stat__label d-block"><?php echo e($label); ?></span><span class="a-stat__sub d-block"><?php echo e($sub); ?></span></span>
                </a>
            </div>
        <?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<?php if($stats['placeholders'] > 0): ?>
    <div class="alert alert-warning small"><i class="fas fa-image me-1"></i>A biblioteca tem <strong><?php echo e($stats['placeholders']); ?></strong> imagem(ns) ilustrativa(s) (banco de imagens). No website são identificadas como «Imagem ilustrativa»; substitua-as por fotografias reais quando existirem.</div>
<?php endif; ?>

<div class="row g-3">
    <?php if($canQuotations || $canMessages): ?>
        <div class="col-xl-7">
            <div class="a-card h-100">
                <div class="a-card__head"><h2>Últimos 6 meses</h2>
                    <div class="a-legend small"><?php if($canQuotations): ?><span><i class="fas fa-square" style="color:#018EC6"></i> Pedidos</span><?php endif; ?> <?php if($canMessages): ?><span class="ms-2"><i class="fas fa-square" style="color:#C8102E"></i> Mensagens</span><?php endif; ?></div>
                </div>
                <div class="a-card__body">
                    <div class="a-chart" role="img" aria-label="Pedidos de proposta e mensagens por mês">
                        <div class="a-chart__bars">
                            <?php $__currentLoopData = $months; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="a-chart__col" title="<?php echo e($m['full']); ?>: <?php echo e($m['quotations']); ?> pedido(s), <?php echo e($m['messages']); ?> mensagem(ns)">
                                    <div class="d-flex align-items-end gap-1" style="height:160px">
                                        <?php if($canQuotations): ?><div class="a-chart__bar" style="height:<?php echo e(max(2, $m['quotations'] / $monthMax * 100)); ?>%;background:#018EC6"></div><?php endif; ?>
                                        <?php if($canMessages): ?><div class="a-chart__bar" style="height:<?php echo e(max(2, $m['messages'] / $monthMax * 100)); ?>%;background:#C8102E"></div><?php endif; ?>
                                    </div>
                                    <div class="a-chart__label"><?php echo e($m['label']); ?></div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
    <?php if($canQuotations): ?>
        <div class="col-xl-5">
            <div class="a-card h-100">
                <div class="a-card__head"><h2>Pedidos por estado</h2></div>
                <div class="a-card__body">
                    <?php $__currentLoopData = $byStatus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="mb-2">
                            <div class="d-flex justify-content-between small"><a href="<?php echo e(route('admin.quotations.index', ['estado' => $row['status']->value])); ?>"><?php echo e($row['status']->label()); ?></a><strong><?php echo e($row['total']); ?></strong></div>
                            <div class="a-progress"><span class="a-status--<?php echo e($row['status']->color()); ?>" style="width:<?php echo e($row['total'] / $statusTotal * 100); ?>%"></span></div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>
        <div class="col-xl-7">
            <div class="a-card h-100">
                <div class="a-card__head"><h2>Pedidos recentes</h2><a href="<?php echo e(route('admin.quotations.index')); ?>" class="small">Ver todos</a></div>
                <?php if($recentQuotations->isEmpty()): ?>
                    <div class="a-empty py-4"><i class="fas fa-file-signature"></i>Ainda não há pedidos de proposta.</div>
                <?php else: ?>
                    <table class="table a-table mb-0">
                        <tbody>
                        <?php $__currentLoopData = $recentQuotations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $q): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="<?php echo \Illuminate\Support\Arr::toCssClasses(['a-unread' => ! $q->read_at]); ?>">
                                <td><a href="<?php echo e(route('admin.quotations.show', $q)); ?>" class="a-title"><?php echo e($q->reference); ?></a><div class="small text-muted"><?php echo e($q->name); ?> · <?php echo e($q->organization); ?></div></td>
                                <td class="small"><?php echo e($q->service?->title ?? $q->service_label); ?></td>
                                <td><span class="a-status a-status--<?php echo e($q->status->color()); ?>"><?php echo e($q->status->label()); ?></span></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
    <?php if($canMessages): ?>
        <div class="col-xl-5">
            <div class="a-card h-100">
                <div class="a-card__head"><h2>Mensagens recentes</h2><a href="<?php echo e(route('admin.messages.index')); ?>" class="small">Ver todas</a></div>
                <?php if($recentMessages->isEmpty()): ?>
                    <div class="a-empty py-4"><i class="fas fa-inbox"></i>Ainda não há mensagens.</div>
                <?php else: ?>
                    <table class="table a-table mb-0">
                        <tbody>
                        <?php $__currentLoopData = $recentMessages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="<?php echo \Illuminate\Support\Arr::toCssClasses(['a-unread' => ! $message->isRead()]); ?>">
                                <td><a href="<?php echo e(route('admin.messages.show', $message)); ?>" class="a-title"><?php echo e($message->name); ?></a><div class="small text-muted"><?php echo e(\Illuminate\Support\Str::limit($message->subject ?: $message->message, 60)); ?></div></td>
                                <td class="small text-muted text-nowrap"><?php echo e($message->created_at->format('d/m H:i')); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
    <?php if($activity->isNotEmpty()): ?>
        <div class="col-12">
            <div class="a-card">
                <div class="a-card__head"><h2>Actividade recente</h2><a href="<?php echo e(route('admin.activity.index')); ?>" class="small">Ver registo</a></div>
                <div class="a-card__body">
                    <ul class="a-activity list-unstyled mb-0">
                        <?php $__currentLoopData = $activity; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li class="mb-1 small"><i class="<?php echo e($log->icon()); ?> me-1 text-muted"></i><?php echo e($log->description); ?> <span class="text-muted">— <?php echo e($log->user?->name ?? 'Sistema'); ?>, <?php echo e($log->created_at->diffForHumans()); ?></span></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>