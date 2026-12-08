<?php $__env->startSection('content'); ?>
    <?php if (isset($component)) { $__componentOriginala9d931d4f11b4d2850df99e991db1dca = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala9d931d4f11b4d2850df99e991db1dca = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-hero','data' => ['title' => $service->title,'image' => $service->image,'crumbs' => ['Serviços' => route('services.index'), $service->title => null]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-hero'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($service->title),'image' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($service->image),'crumbs' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['Serviços' => route('services.index'), $service->title => null])]); ?>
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

    <?php
        $items = $service->itemList();
        $gallery = $service->gallery->filter(fn ($g) => $g->media)->values();
        $sideImage = $gallery->first();
        $pair = $gallery->slice(1, 2);
        $hasPlaceholder = ($service->image?->is_placeholder) || $gallery->contains(fn ($g) => $g->media->is_placeholder);
    ?>

    <!-- Start Blog Details Area -->
    <section class="trucker__blog-details-area">
        <div class="trucker__container">
            <div class="trucker__blog-details-wrapper">
                <div class="trucker__blog-details-left-site">
                    <div class="trucker__fast-box-blog-details">
                        <?php if($service->image): ?>
                            <figure class="ed-detail-cover wow img-custom-anim-right">
                                <?php if (isset($component)) { $__componentOriginalef003b7812b51226fc3e3a60449cc92b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalef003b7812b51226fc3e3a60449cc92b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.img','data' => ['media' => $service->image,'alt' => $service->title,'sizes' => '(min-width: 992px) 830px, 100vw','class' => 'ed-cover-img ed-cover-img--detail','eager' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('img'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['media' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($service->image),'alt' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($service->title),'sizes' => '(min-width: 992px) 830px, 100vw','class' => 'ed-cover-img ed-cover-img--detail','eager' => true]); ?>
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
                                <?php if($service->image->is_placeholder): ?><span class="ed-illustrative-tag">Imagem ilustrativa</span><?php endif; ?>
                            </figure>
                        <?php endif; ?>
                        <h2 class="trucker__fast-box-title wow img-custom-anim-left trucker__fs-45 trucker__fw-700 trucker__deep-sea-blue"><?php echo e($service->title); ?></h2>
                        <?php if($service->excerpt): ?>
                            <p class="trucker__fast-box-peragraph trucker__fs-18 trucker__fw-500 trucker__deep-sea-blue trucker__fm-jost wow img-custom-anim-top"><?php echo e($service->excerpt); ?></p>
                        <?php endif; ?>
                        <?php if($service->body): ?>
                            <div class="ed-prose trucker__fs-16 trucker__gray"><?php echo $service->body; ?></div>
                        <?php endif; ?>
                    </div>

                    <?php if($items || $gallery->isNotEmpty()): ?>
                        <div class="trucker__second-box-blog-details" <?php if($gallery->isNotEmpty()): ?> data-gallery <?php endif; ?>>
                            <?php if($items): ?>
                                <h3 class="trucker__third-box-title trucker__fs-24 trucker__fw-500 trucker__deep-sea-blue">Produtos e actividades</h3>
                                <div class="trucker__second-box-img-link-wrapper <?php echo e($sideImage ? '' : 'ed-no-image'); ?>">
                                    <?php if($sideImage): ?>
                                        <div class="trucker__second-box-img wow img-custom-anim-left">
                                            <a href="<?php echo e($sideImage->media->url()); ?>" data-gallery-item title="<?php echo e($sideImage->caption ?: $service->title); ?>" class="ed-illustrative">
                                                <?php if (isset($component)) { $__componentOriginalef003b7812b51226fc3e3a60449cc92b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalef003b7812b51226fc3e3a60449cc92b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.img','data' => ['media' => $sideImage->media,'alt' => $sideImage->caption ?: $service->title,'sizes' => '(min-width: 1100px) 400px, 100vw','class' => 'ed-cover-img ed-cover-img--second']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('img'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['media' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($sideImage->media),'alt' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($sideImage->caption ?: $service->title),'sizes' => '(min-width: 1100px) 400px, 100vw','class' => 'ed-cover-img ed-cover-img--second']); ?>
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
                                                <?php if($sideImage->media->is_placeholder): ?><span class="ed-illustrative-tag">Imagem ilustrativa</span><?php endif; ?>
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                    <ul class="trucker__second-box-link-inner wow img-custom-anim-right">
                                        <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <li class="trucker__second-box-link trucker__fm-jost trucker__fs-18 trucker__fw-500 trucker__deep-sea-blue trucker__second-box-link-no-hover">
                                                <span class="trucker__second-box-link-icon"><?php echo $__env->make('site.svg.check', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></span><?php echo e($item); ?>

                                            </li>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </ul>
                                </div>
                            <?php endif; ?>

                            <?php ($pairImages = $items ? $pair : $gallery->take(4)); ?>
                            <?php if($pairImages->isNotEmpty()): ?>
                                <div class="trucker__second-box-two-img-wrapper ed-two-img">
                                    <?php $__currentLoopData = $pairImages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <a href="<?php echo e($image->media->url()); ?>" data-gallery-item title="<?php echo e($image->caption ?: $service->title); ?>" class="ed-illustrative wow <?php echo e($loop->odd ? 'img-custom-anim-left' : 'img-custom-anim-right'); ?>">
                                            <?php if (isset($component)) { $__componentOriginalef003b7812b51226fc3e3a60449cc92b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalef003b7812b51226fc3e3a60449cc92b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.img','data' => ['media' => $image->media,'alt' => $image->caption ?: $service->title,'sizes' => '(min-width: 992px) 400px, 50vw','class' => 'ed-cover-img ed-cover-img--pair']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('img'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['media' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($image->media),'alt' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($image->caption ?: $service->title),'sizes' => '(min-width: 992px) 400px, 50vw','class' => 'ed-cover-img ed-cover-img--pair']); ?>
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
                                            <?php if($image->media->is_placeholder): ?><span class="ed-illustrative-tag">Imagem ilustrativa</span><?php endif; ?>
                                        </a>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <div class="trucker__third-box-blog-details">
                        <?php if($projects->isNotEmpty()): ?>
                            <div class="trucker__third-box-wrapper">
                                <h3 class="trucker__third-box-title trucker__fs-24 trucker__fw-500 trucker__deep-sea-blue wow img-custom-anim-right">Projectos relacionados</h3>
                                <ul class="ed-related-list">
                                    <?php $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li><a href="<?php echo e(route('projects.show', $project->slug)); ?>"><i class="fa-light fa-arrow-right" aria-hidden="true"></i> <?php echo e($project->title); ?></a></li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </ul>
                            </div>
                        <?php endif; ?>
                        <div class="trucker__third-box-wrapper">
                            <h3 class="trucker__third-box-title trucker__fs-24 trucker__fw-500 trucker__deep-sea-blue wow img-custom-anim-right">Como pedir este serviço</h3>
                            <p class="trucker__third-box-peragraph trucker__fs-16 trucker__fw-400 trucker__gray wow img-custom-anim-top">
                                Envie-nos um pedido de proposta com a descrição da necessidade, as quantidades aproximadas, o local e o prazo de entrega.
                                Analisamos o pedido e respondemos com uma proposta adaptada à sua instituição.
                            </p>
                            <a href="<?php echo e(route('quotation', ['servico' => $service->slug])); ?>" class="trucker__btn-style-1 ed-mt-20">Solicitar proposta <i class="fa-light fa-arrow-up-right" aria-hidden="true"></i></a>
                        </div>
                        <?php if($hasPlaceholder): ?>
                            <p class="ed-illustrative-note">As imagens identificadas como ilustrativas não representam fornecimentos realizados pela <?php echo e(setting('company.name', 'EDROLAINE')); ?>.</p>
                        <?php endif; ?>
                    </div>
                </div>

                <?php echo $__env->make('site.partials.sidebar', ['current' => $service->slug, 'ctaService' => $service->slug], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>
        </div>
    </section>
    <!-- End Blog Details Area -->
<?php $__env->stopSection(); ?>

<?php echo $__env->make('site.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/site/services/show.blade.php ENDPATH**/ ?>