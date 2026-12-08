<?php $__env->startSection('content'); ?>
    <?php if (isset($component)) { $__componentOriginala9d931d4f11b4d2850df99e991db1dca = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala9d931d4f11b4d2850df99e991db1dca = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-hero','data' => ['title' => 'Pesquisa','crumbs' => ['Pesquisa' => null]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-hero'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Pesquisa','crumbs' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['Pesquisa' => null])]); ?>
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

    <!-- Start Blog Standard Area -->
    <section class="trucker__blog-details-area">
        <div class="trucker__container">
            <div class="trucker__blog-details-wrapper">
                <div class="trucker__blog-details-left-site">
                    <form action="<?php echo e(route('search')); ?>" method="get" role="search" class="ed-search-form">
                        <label for="search-page-q" class="visually-hidden">Termo de pesquisa</label>
                        <input type="search" id="search-page-q" name="q" value="<?php echo e($term); ?>" placeholder="Pesquisar serviços, projectos e páginas" minlength="2" maxlength="80" required>
                        <button type="submit" class="trucker__btn-style-1">Pesquisar <i class="fa-light fa-magnifying-glass" aria-hidden="true"></i></button>
                    </form>

                    <?php if($term === ''): ?>
                        <p class="ed-search-summary trucker__fs-18 trucker__gray">Indique um termo para pesquisar no site.</p>
                    <?php elseif(mb_strlen($term) < 2): ?>
                        <p class="ed-search-summary trucker__fs-18 trucker__gray">Indique pelo menos 2 caracteres.</p>
                    <?php else: ?>
                        <p class="ed-search-summary trucker__fs-18 trucker__gray" role="status">
                            <?php echo e($results->count() === 1 ? '1 resultado' : $results->count().' resultados'); ?> para <strong class="trucker__deep-sea-blue">«<?php echo e($term); ?>»</strong>
                        </p>
                    <?php endif; ?>

                    <?php $__currentLoopData = $results; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $result): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <article class="ed-search-result <?php echo e($result['image'] ? '' : 'ed-search-result--no-image'); ?>">
                            <?php if($result['image']): ?>
                                <a href="<?php echo e($result['url']); ?>" class="ed-search-result__img" tabindex="-1" aria-hidden="true">
                                    <?php if (isset($component)) { $__componentOriginalef003b7812b51226fc3e3a60449cc92b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalef003b7812b51226fc3e3a60449cc92b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.img','data' => ['media' => $result['image'],'alt' => '','variant' => 'thumb','sizes' => '220px','class' => 'ed-cover-img']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('img'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['media' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($result['image']),'alt' => '','variant' => 'thumb','sizes' => '220px','class' => 'ed-cover-img']); ?>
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
                                </a>
                            <?php endif; ?>
                            <div>
                                <div class="trucker__blog-standard-meta-wrapper">
                                    <span class="trucker__blog-standard-meta trucker__fs-15 trucker__fw-500 trucker__green"><?php echo e($result['type']); ?></span>
                                </div>
                                <h2 class="trucker__fs-24 trucker__fw-600 trucker__deep-sea-blue trucker__fm-jost"><a href="<?php echo e($result['url']); ?>" class="ed-link-inherit"><?php echo e($result['title']); ?></a></h2>
                                <?php if($result['excerpt']): ?><p class="trucker__fs-16 trucker__gray"><?php echo e(\Illuminate\Support\Str::limit($result['excerpt'], 180)); ?></p><?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    <?php if(mb_strlen($term) >= 2 && $results->isEmpty()): ?>
                        <div class="trucker__fast-box-blog-details ed-empty-box">
                            <span class="ed-empty-box__icon" aria-hidden="true"><i class="fa-light fa-magnifying-glass"></i></span>
                            <h2 class="trucker__fast-box-title trucker__fs-35 trucker__fw-700 trucker__deep-sea-blue">Sem resultados</h2>
                            <p class="trucker__fast-box-peragraph trucker__fs-16 trucker__gray">Experimente outro termo, consulte a lista de serviços ou contacte-nos directamente.</p>
                            <div class="ed-section-actions ed-section-actions--left">
                                <a href="<?php echo e(route('services.index')); ?>" class="trucker__btn-style-1">Ver serviços <i class="fa-light fa-arrow-up-right" aria-hidden="true"></i></a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <?php echo $__env->make('site.partials.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>
        </div>
    </section>
    <!-- End Blog Standard Area -->
<?php $__env->stopSection(); ?>

<?php echo $__env->make('site.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/site/search.blade.php ENDPATH**/ ?>