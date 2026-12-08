
<article class="trucker__feature-items ed-org-card wow <?php echo e(['fadeInLeft', 'fadeInRight', 'fadeInUp'][($index ?? 0) % 3]); ?>">
    <div class="trucker__feature-icons-btn-wrapper">
        <span class="trucker__feature-icon ed-org-card__logo">
            <?php if($logo): ?>
                <?php if (isset($component)) { $__componentOriginalef003b7812b51226fc3e3a60449cc92b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalef003b7812b51226fc3e3a60449cc92b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.img','data' => ['media' => $logo,'alt' => $name,'variant' => 'thumb','sizes' => '160px']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('img'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['media' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($logo),'alt' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($name),'variant' => 'thumb','sizes' => '160px']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalef003b7812b51226fc3e3a60449cc92b)): ?>
<?php $attributes = $__attributesOriginalef003b7812b51226fc3e3a60449cc92b; ?>
<?php unset($__attributesOriginalef003b7812b51226fc3e3a60449cc92b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalef003b7812b51226fc3e3a60449cc92b)): ?>
<?php $component = $__componentOriginalef003b7812b51226fc3e3a60449cc92b; ?>
<?php unset($__componentOriginalef003b7812b51226fc3e3a60449cc92b); ?>
<?php endif; ?>
            <?php else: ?>
                <span class="ed-org-card__mark" aria-hidden="true"><?php echo e($mark ? mb_strtoupper(mb_substr($mark, 0, 5)) : collect(preg_split('/[\s\-–]+/u', $name))->filter(fn ($w) => preg_match('/^\p{Lu}/u', $w))->take(3)->map(fn ($w) => mb_substr($w, 0, 1))->implode('')); ?></span>
            <?php endif; ?>
        </span>
        <?php if($url): ?>
            <a href="<?php echo e($url); ?>" class="trucker__feature-btn trucker__white trucker__fs-18 trucker__fw-500" target="_blank" rel="noopener" aria-label="Website de <?php echo e($name); ?> (abre numa nova janela)">Website</a>
        <?php endif; ?>
    </div>
    <h3 class="trucker__feature-item-title trucker__fs-24 trucker__fw-700 trucker__deep-sea-blue"><?php echo e($name); ?></h3>
    <span class="trucker__feature-item-shep-line">
        <img src="<?php echo e(asset('assets/trucker/images/shep/home-2-feature-item-line-shep.png')); ?>" alt="" width="57" height="3">
    </span>
    <?php if($meta = array_values(array_filter($meta ?? [], fn ($m) => filled($m[1] ?? null)))): ?>
        <ul class="ed-org-card__meta">
            <?php $__currentLoopData = $meta; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$icon, $line]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li class="trucker__fs-16 trucker__deep-sea-blue"><i class="<?php echo e($icon); ?>" aria-hidden="true"></i> <?php echo e($line); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    <?php endif; ?>
    <?php if($text): ?>
        <p class="trucker__feature-item-discriptiions trucker__gray trucker__fs-16 trucker__fw-400"><?php echo e($text); ?></p>
    <?php endif; ?>
</article>
<?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/site/partials/org-card.blade.php ENDPATH**/ ?>