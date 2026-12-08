<?php $__env->startSection('content'); ?>
    <?php if (isset($component)) { $__componentOriginala9d931d4f11b4d2850df99e991db1dca = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala9d931d4f11b4d2850df99e991db1dca = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-hero','data' => ['title' => $page?->title ?? 'Projectos','image' => $page?->image,'crumbs' => $current ? ['Projectos' => route('projects.index'), $current->name => null] : ['Projectos' => null]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-hero'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($page?->title ?? 'Projectos'),'image' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($page?->image),'crumbs' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($current ? ['Projectos' => route('projects.index'), $current->name => null] : ['Projectos' => null])]); ?>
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
                    <?php if($page?->excerpt && ! $current && $projects->onFirstPage()): ?>
                        <div class="trucker__blog-starndard-quets-wrapper">
                            <span class="trucker__blog-standard-quets-icon wow img-custom-anim-top"><?php echo $__env->make('site.svg.quote', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></span>
                            <p class="trucker__fs-16 trucker__fw-400 trucker__fm-jost trucker__deep-sea-blue trucker__blog-standard-quets-pera wow img-custom-anim-left"><?php echo e($page->excerpt); ?></p>
                            <h2 class="trucker__blog-standard-quets-writer-name trucker__fs-24 trucker__fw-700 trucker__green"><span class="trucker__blog-standard-quets-name-line"></span><?php echo e(setting('company.name', 'EDROLAINE')); ?></h2>
                        </div>
                    <?php endif; ?>

                    <?php $__empty_1 = true; $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php ($cover = $project->primaryImage()); ?>
                        <article class="trucker__fast-box-blog-details trucker__fast-box-blog-standard">
                            <?php if($cover): ?>
                                <div class="trucker__img-blog-standard-wrapper ed-illustrative">
                                    <a href="<?php echo e(route('projects.show', $project->slug)); ?>" tabindex="-1" aria-hidden="true">
                                        <?php if (isset($component)) { $__componentOriginalef003b7812b51226fc3e3a60449cc92b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalef003b7812b51226fc3e3a60449cc92b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.img','data' => ['media' => $cover,'alt' => $project->title,'sizes' => '(min-width: 992px) 830px, 100vw','class' => 'ed-cover-img ed-cover-img--detail wow img-custom-anim-right']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('img'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['media' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($cover),'alt' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($project->title),'sizes' => '(min-width: 992px) 830px, 100vw','class' => 'ed-cover-img ed-cover-img--detail wow img-custom-anim-right']); ?>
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
                                    <?php if($project->is_illustrative || $cover->is_placeholder): ?><span class="ed-illustrative-tag">Imagem ilustrativa</span><?php endif; ?>
                                </div>
                            <?php endif; ?>
                            <div class="trucker__blog-standard-meta-wrapper">
                                <?php $__currentLoopData = array_values(array_filter([$project->category?->name, $project->period(), $project->location])); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $meta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php if(! $loop->first): ?><span class="trucker__blog-standard-meta trucker__fs-17 trucker__fw-400 trucker__deep-sea-blue" aria-hidden="true">/</span><?php endif; ?>
                                    <span class="trucker__blog-standard-meta trucker__fs-17 trucker__fw-400 trucker__deep-sea-blue"><?php echo e($meta); ?></span>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                            <h2 class="trucker__fast-box-title trucker__fast-box-title-blog-standard wow img-custom-anim-left trucker__fs-35 trucker__fw-400 trucker__deep-sea-blue trucker__fm-jost">
                                <a href="<?php echo e(route('projects.show', $project->slug)); ?>" class="ed-link-inherit"><?php echo e($project->title); ?></a>
                            </h2>
                            <?php if($project->excerpt): ?>
                                <p class="trucker__fast-box-peragraph trucker__fs-16 trucker__fw-400 trucker__gray trucker__fm-jost"><?php echo e($project->excerpt); ?></p>
                            <?php endif; ?>
                            <div class="trucker__blog-standard-btn">
                                <a href="<?php echo e(route('projects.show', $project->slug)); ?>" class="trucker__btn-style-1">Ver projecto <i class="fa-light fa-arrow-up-right" aria-hidden="true"></i></a>
                            </div>
                        </article>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="trucker__fast-box-blog-details ed-empty-box">
                            <span class="ed-empty-box__icon" aria-hidden="true"><i class="fa-light fa-folder-open"></i></span>
                            <h2 class="trucker__fast-box-title trucker__fs-35 trucker__fw-700 trucker__deep-sea-blue">Portfólio em preparação</h2>
                            <p class="trucker__fast-box-peragraph trucker__fs-16 trucker__fw-400 trucker__gray">Estamos a reunir a documentação e as fotografias dos fornecimentos e serviços realizados. Entretanto, conheça os nossos serviços ou peça uma proposta.</p>
                            <div class="ed-section-actions ed-section-actions--left">
                                <a href="<?php echo e(route('services.index')); ?>" class="trucker__btn-style-1">Ver serviços <i class="fa-light fa-arrow-up-right" aria-hidden="true"></i></a>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php echo e($projects->links('site.partials.pagination')); ?>


                    <?php if($page?->body): ?>
                        <div class="ed-prose trucker__fs-16 trucker__gray"><?php echo $page->body; ?></div>
                    <?php endif; ?>
                </div>

                <?php echo $__env->make('site.partials.sidebar', ['projectCategories' => $categories, 'currentCategory' => $current], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>
        </div>
    </section>
    <!-- End Blog Standard Area -->
<?php $__env->stopSection(); ?>

<?php echo $__env->make('site.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/site/projects/index.blade.php ENDPATH**/ ?>