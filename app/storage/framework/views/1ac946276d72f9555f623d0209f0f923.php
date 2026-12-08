<?php $__env->startSection('content'); ?>
    <?php if (isset($component)) { $__componentOriginala9d931d4f11b4d2850df99e991db1dca = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala9d931d4f11b4d2850df99e991db1dca = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-hero','data' => ['title' => $page?->title ?? 'Parceiros','image' => $page?->image,'crumbs' => ['Sobre nós' => route('about'), ($page?->title ?? 'Parceiros') => null]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-hero'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($page?->title ?? 'Parceiros'),'image' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($page?->image),'crumbs' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['Sobre nós' => route('about'), ($page?->title ?? 'Parceiros') => null])]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala9d931d4f11b4d2850df99e991db1dca)): ?>
<?php $attributes = $__attributesOriginala9d931d4f11b4d2850df99e991db1dca; ?>
<?php unset($__attributesOriginala9d931d4f11b4d2850df99e991db1dca); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala9d931d4f11b4d2850df99e991db1dca)): ?>
<?php $component = $__componentOriginala9d931d4f11b4d2850df99e991db1dca; ?>
<?php unset($__componentOriginala9d931d4f11b4d2850df99e991db1dca); ?>
<?php endif; ?>

    <?php echo $__env->make('site.partials.org-grid', [
        'eyebrow' => 'Rede de parceiros',
        'title' => $page?->subtitle ?: 'Parceiros institucionais e comerciais',
        'intro' => $page?->excerpt,
        'empty' => 'A lista de parceiros será publicada em breve.',
        'cards' => $partners->map(fn ($partner) => [
            'name' => $partner->name,
            'logo' => $partner->logo,
            'mark' => null,
            'url' => $partner->website,
            'meta' => [['fa-light fa-handshake', $partner->collaboration_area]],
            'text' => $partner->description,
        ])->all(),
    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('site.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/site/partners.blade.php ENDPATH**/ ?>