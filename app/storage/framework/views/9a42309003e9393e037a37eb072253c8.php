<?php $__env->startSection('content'); ?>
    <?php
        $cover = $post->primaryImage();
        $gallery = $post->gallery->filter(fn ($g) => $g->media && $g->media_id !== $cover?->id)->values();
    ?>

    <?php if (isset($component)) { $__componentOriginala9d931d4f11b4d2850df99e991db1dca = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala9d931d4f11b4d2850df99e991db1dca = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-hero','data' => ['title' => $post->title,'image' => $cover,'crumbs' => ['Notícias' => route('news.index'), $post->title => null]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-hero'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($post->title),'image' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($cover),'crumbs' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['Notícias' => route('news.index'), $post->title => null])]); ?>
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
                <article class="trucker__blog-details-left-site">
                    <div class="trucker__fast-box-blog-details">
                        <?php if($cover): ?>
                            <figure class="ed-detail-cover wow img-custom-anim-right">
                                <?php if (isset($component)) { $__componentOriginalef003b7812b51226fc3e3a60449cc92b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalef003b7812b51226fc3e3a60449cc92b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.img','data' => ['media' => $cover,'alt' => $post->title,'sizes' => '(min-width: 992px) 830px, 100vw','class' => 'ed-cover-img ed-cover-img--detail','eager' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('img'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['media' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($cover),'alt' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($post->title),'sizes' => '(min-width: 992px) 830px, 100vw','class' => 'ed-cover-img ed-cover-img--detail','eager' => true]); ?>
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
                                <?php if($cover->is_placeholder): ?><span class="ed-illustrative-tag">Imagem ilustrativa</span><?php endif; ?>
                            </figure>
                        <?php endif; ?>
                        <div class="trucker__blog-standard-meta-wrapper">
                            <span class="trucker__blog-standard-meta trucker__fs-17 trucker__fw-400 trucker__deep-sea-blue"><time datetime="<?php echo e($post->published_at?->toDateString()); ?>"><?php echo e($post->dateLabel()); ?></time></span>
                            <span class="trucker__blog-standard-meta trucker__fs-17 trucker__fw-400 trucker__deep-sea-blue" aria-hidden="true">/</span>
                            <span class="trucker__blog-standard-meta trucker__fs-17 trucker__fw-400 trucker__deep-sea-blue">Notícias</span>
                        </div>
                        <h2 class="trucker__fast-box-title wow img-custom-anim-left trucker__fs-45 trucker__fw-700 trucker__deep-sea-blue"><?php echo e($post->title); ?></h2>
                        <?php if($post->excerpt): ?>
                            <p class="trucker__fast-box-peragraph trucker__fs-18 trucker__fw-500 trucker__deep-sea-blue trucker__fm-jost"><?php echo e($post->excerpt); ?></p>
                        <?php endif; ?>
                        <?php if($post->body): ?>
                            <div class="ed-prose trucker__fs-16 trucker__gray"><?php echo $post->body; ?></div>
                        <?php endif; ?>
                    </div>

                    <?php if($gallery->isNotEmpty()): ?>
                        <div class="trucker__second-box-blog-details" data-gallery>
                            <h3 class="trucker__third-box-title trucker__fs-24 trucker__fw-500 trucker__deep-sea-blue">Imagens</h3>
                            <div class="trucker__second-box-two-img-wrapper ed-two-img">
                                <?php $__currentLoopData = $gallery; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <a href="<?php echo e($image->media->url()); ?>" data-gallery-item title="<?php echo e($image->caption ?: $post->title); ?>" class="ed-illustrative wow <?php echo e($loop->odd ? 'img-custom-anim-left' : 'img-custom-anim-right'); ?>">
                                        <?php if (isset($component)) { $__componentOriginalef003b7812b51226fc3e3a60449cc92b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalef003b7812b51226fc3e3a60449cc92b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.img','data' => ['media' => $image->media,'alt' => $image->caption ?: $post->title,'sizes' => '(min-width: 992px) 400px, 50vw','class' => 'ed-cover-img ed-cover-img--pair']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('img'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['media' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($image->media),'alt' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($image->caption ?: $post->title),'sizes' => '(min-width: 992px) 400px, 50vw','class' => 'ed-cover-img ed-cover-img--pair']); ?>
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
                        </div>
                    <?php endif; ?>

                    <div class="trucker__third-box-blog-details">
                        <?php if($recent->isNotEmpty()): ?>
                            <div class="trucker__third-box-wrapper">
                                <h3 class="trucker__third-box-title trucker__fs-24 trucker__fw-500 trucker__deep-sea-blue">Outras notícias</h3>
                                <ul class="ed-related-list">
                                    <?php $__currentLoopData = $recent; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li><a href="<?php echo e($item->url()); ?>"><i class="fa-light fa-arrow-right" aria-hidden="true"></i> <?php echo e($item->title); ?></a></li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </ul>
                            </div>
                        <?php endif; ?>
                        <div class="trucker__third-box-wrapper">
                            <h3 class="trucker__third-box-title trucker__fs-24 trucker__fw-500 trucker__deep-sea-blue">Pretende mais informações?</h3>
                            <p class="trucker__third-box-peragraph trucker__fs-16 trucker__fw-400 trucker__gray">Contacte a nossa equipa ou peça uma proposta para a sua instituição.</p>
                            <a href="<?php echo e(route('contact')); ?>" class="trucker__btn-style-1 ed-mt-20">Contactos <i class="fa-light fa-arrow-up-right" aria-hidden="true"></i></a>
                        </div>
                    </div>
                </article>

                <?php echo $__env->make('site.partials.sidebar', ['communication' => 'news', 'currentNews' => $post->id], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>
        </div>
    </section>
    <!-- End Blog Details Area -->
<?php $__env->stopSection(); ?>

<?php echo $__env->make('site.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/site/news/show.blade.php ENDPATH**/ ?>