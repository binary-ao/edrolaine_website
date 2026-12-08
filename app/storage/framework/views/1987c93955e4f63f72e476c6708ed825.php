<?php $__env->startSection('content'); ?>
    <?php
        $cover = $project->primaryImage();
        $gallery = $project->gallery->filter(fn ($g) => $g->media && $g->media_id !== $project->cover_id)->values();
        $facts = array_filter([
            'Categoria' => $project->category?->name,
            'Serviço' => $project->service && $project->service->isPublished() ? $project->service : null,
            'Cliente' => $project->publicClient(),
            'Localização' => $project->location,
            'Período de execução' => $project->period(),
        ]);
    ?>

    <?php if (isset($component)) { $__componentOriginala9d931d4f11b4d2850df99e991db1dca = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala9d931d4f11b4d2850df99e991db1dca = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-hero','data' => ['title' => $project->title,'image' => $cover,'crumbs' => ['Projectos' => route('projects.index'), $project->title => null]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-hero'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($project->title),'image' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($cover),'crumbs' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['Projectos' => route('projects.index'), $project->title => null])]); ?>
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

    <!-- Start Blog Details Area -->
    <section class="trucker__blog-details-area">
        <div class="trucker__container">
            <div class="trucker__blog-details-wrapper">
                <div class="trucker__blog-details-left-site">
                    <?php if($project->is_illustrative): ?>
                        <div class="ed-alert ed-alert--info" role="note">
                            <i class="fa-light fa-circle-info" aria-hidden="true"></i>
                            <div>As imagens deste projecto são ilustrativas e não representam o fornecimento efectivamente realizado.</div>
                        </div>
                    <?php endif; ?>

                    <div class="trucker__fast-box-blog-details">
                        <?php if($cover): ?>
                            <figure class="ed-detail-cover wow img-custom-anim-right">
                                <?php if (isset($component)) { $__componentOriginalef003b7812b51226fc3e3a60449cc92b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalef003b7812b51226fc3e3a60449cc92b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.img','data' => ['media' => $cover,'alt' => $project->title,'sizes' => '(min-width: 992px) 830px, 100vw','class' => 'ed-cover-img ed-cover-img--detail','eager' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('img'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['media' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($cover),'alt' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($project->title),'sizes' => '(min-width: 992px) 830px, 100vw','class' => 'ed-cover-img ed-cover-img--detail','eager' => true]); ?>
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
                                <?php if($project->is_illustrative || $cover->is_placeholder): ?><span class="ed-illustrative-tag">Imagem ilustrativa</span><?php endif; ?>
                            </figure>
                        <?php endif; ?>
                        <h2 class="trucker__fast-box-title wow img-custom-anim-left trucker__fs-45 trucker__fw-700 trucker__deep-sea-blue"><?php echo e($project->title); ?></h2>
                        <?php if($project->excerpt): ?>
                            <p class="trucker__fast-box-peragraph trucker__fs-18 trucker__fw-500 trucker__deep-sea-blue trucker__fm-jost"><?php echo e($project->excerpt); ?></p>
                        <?php endif; ?>
                        <?php if($project->description): ?>
                            <div class="ed-prose trucker__fs-16 trucker__gray"><?php echo $project->description; ?></div>
                        <?php endif; ?>
                    </div>

                    <?php if($facts || $gallery->isNotEmpty()): ?>
                        <div class="trucker__second-box-blog-details" <?php if($gallery->isNotEmpty()): ?> data-gallery <?php endif; ?>>
                            <?php if($facts): ?>
                                <h3 class="trucker__third-box-title trucker__fs-24 trucker__fw-500 trucker__deep-sea-blue">Ficha do projecto</h3>
                                <dl class="ed-facts">
                                    <?php $__currentLoopData = $facts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="ed-facts__row">
                                            <dt class="trucker__fm-jost trucker__fs-18 trucker__fw-500 trucker__deep-sea-blue"><span class="trucker__second-box-link-icon"><?php echo $__env->make('site.svg.check', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></span><?php echo e($label); ?></dt>
                                            <dd class="trucker__fs-16 trucker__gray">
                                                <?php if($value instanceof \App\Models\Service): ?>
                                                    <a href="<?php echo e(route('services.show', $value->slug)); ?>"><?php echo e($value->title); ?></a>
                                                <?php else: ?>
                                                    <?php echo e($value); ?>

                                                <?php endif; ?>
                                            </dd>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </dl>
                            <?php endif; ?>

                            <?php if($gallery->isNotEmpty()): ?>
                                <div class="trucker__second-box-two-img-wrapper ed-two-img">
                                    <?php $__currentLoopData = $gallery; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <a href="<?php echo e($image->media->url()); ?>" data-gallery-item title="<?php echo e($image->caption ?: $project->title); ?>" class="ed-illustrative wow <?php echo e($loop->odd ? 'img-custom-anim-left' : 'img-custom-anim-right'); ?>">
                                            <?php if (isset($component)) { $__componentOriginalef003b7812b51226fc3e3a60449cc92b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalef003b7812b51226fc3e3a60449cc92b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.img','data' => ['media' => $image->media,'alt' => $image->caption ?: $project->title,'sizes' => '(min-width: 992px) 400px, 50vw','class' => 'ed-cover-img ed-cover-img--pair']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('img'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['media' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($image->media),'alt' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($image->caption ?: $project->title),'sizes' => '(min-width: 992px) 400px, 50vw','class' => 'ed-cover-img ed-cover-img--pair']); ?>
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
                                            <?php if($project->is_illustrative || $image->media->is_placeholder): ?><span class="ed-illustrative-tag">Imagem ilustrativa</span><?php endif; ?>
                                        </a>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <div class="trucker__third-box-blog-details">
                        <?php if($related->isNotEmpty()): ?>
                            <div class="trucker__third-box-wrapper">
                                <h3 class="trucker__third-box-title trucker__fs-24 trucker__fw-500 trucker__deep-sea-blue">Outros projectos</h3>
                                <ul class="ed-related-list">
                                    <?php $__currentLoopData = $related; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li><a href="<?php echo e(route('projects.show', $item->slug)); ?>"><i class="fa-light fa-arrow-right" aria-hidden="true"></i> <?php echo e($item->title); ?></a></li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </ul>
                            </div>
                        <?php endif; ?>
                        <div class="trucker__third-box-wrapper">
                            <h3 class="trucker__third-box-title trucker__fs-24 trucker__fw-500 trucker__deep-sea-blue">Tem uma necessidade semelhante?</h3>
                            <p class="trucker__third-box-peragraph trucker__fs-16 trucker__fw-400 trucker__gray">Fale connosco e receba uma proposta adaptada à sua instituição.</p>
                            <a href="<?php echo e(route('quotation', array_filter(['servico' => $project->service?->isPublished() ? $project->service->slug : null]))); ?>" class="trucker__btn-style-1 ed-mt-20">Solicitar proposta <i class="fa-light fa-arrow-up-right" aria-hidden="true"></i></a>
                        </div>
                    </div>
                </div>

                <?php echo $__env->make('site.partials.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>
        </div>
    </section>
    <!-- End Blog Details Area -->
<?php $__env->stopSection(); ?>

<?php echo $__env->make('site.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/site/projects/show.blade.php ENDPATH**/ ?>