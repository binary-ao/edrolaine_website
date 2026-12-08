<?php $__env->startSection('content'); ?>
    <?php if (isset($component)) { $__componentOriginala9d931d4f11b4d2850df99e991db1dca = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala9d931d4f11b4d2850df99e991db1dca = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-hero','data' => ['title' => 'Página não encontrada','crumbs' => ['Erro 404' => null]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-hero'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Página não encontrada','crumbs' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['Erro 404' => null])]); ?>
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

    <!-- Start 404 Area -->
    <section class="trucker__404-area">
        <div class="trucker__container">
            <div class="trucker__404-img-part wow img-custom-anim-left">
                <p class="ed-404-code" aria-hidden="true">404</p>
            </div>
            <div class="trucker__404-text-content ed-404-text">
                <h2 class="trucker__404-title trucker__fs-48 trucker__fw-700 trucker__deep-sea-blue text-center wow img-custom-anim-left">Não encontrámos esta página</h2>
                <p class="trucker__404-sub-title trucker__fs-16 trucker__fw-400 trucker__gray-2 text-center wow img-custom-anim-right">O endereço pode ter mudado ou o conteúdo já não está publicado. Pesquise no site ou volte ao início.</p>
                <form action="<?php echo e(route('search')); ?>" method="get" role="search">
                    <div class="trucker__input-wrapper wow img-custom-anim-top">
                        <label for="q404" class="visually-hidden">Termo de pesquisa</label>
                        <input type="text" id="q404" name="q" placeholder="Palavras-chave" minlength="2" maxlength="80" required>
                        <button type="submit" class="trucker__btn-style-1">Pesquisar <i class="fa-light fa-angle-right" aria-hidden="true"></i></button>
                    </div>
                </form>
                <p class="text-center ed-404-links">
                    <a href="<?php echo e(route('home')); ?>">Início</a> · <a href="<?php echo e(route('services.index')); ?>">Serviços</a> · <a href="<?php echo e(route('contact')); ?>">Contactos</a>
                </p>
            </div>
        </div>
    </section>
    <!-- End 404 Area -->
<?php $__env->stopSection(); ?>

<?php echo $__env->make('site.layouts.app', ['seo' => new \App\Support\Seo('Página não encontrada', null, null, null, false)], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/errors/404.blade.php ENDPATH**/ ?>