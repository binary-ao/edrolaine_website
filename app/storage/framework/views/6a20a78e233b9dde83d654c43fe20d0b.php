
<?php ($items = collect($news)->take(3)->values()); ?>
<!-- Start Blog Area -->
<section class="trucker__blog-area-home-1">
    <div class="trucker__container">
        <div class="trucker__blog-wrapper">
            <div class="trucker__title-wrapper">
                <p class="trucker__align-center trucker__sub-titel wow img-custom-anim-left"><?php echo e(setting('home.news_eyebrow')); ?></p>
                <h2 class="trucker__main-title trucker__align-center wow img-custom-anim-right"><?php echo e(setting('home.news_title')); ?></h2>
            </div>
            <div class="trucker__blog-inner">
                <div class="trucker__blog-left-items">
                    <?php $__currentLoopData = $items->take(2); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="trucker__blog-left-item wow <?php echo e($loop->first ? 'fadeInLeft' : 'fadeInRight'); ?>">
                            <?php if($loop->first): ?>
                                <?php if (isset($component)) { $__componentOriginalef003b7812b51226fc3e3a60449cc92b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalef003b7812b51226fc3e3a60449cc92b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.img','data' => ['media' => $item['image'],'alt' => $item['title'],'variant' => 'thumb','sizes' => '426px','class' => 'wow img-custom-anim-right ed-cover-img ed-cover-img--blog']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('img'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['media' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($item['image']),'alt' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($item['title']),'variant' => 'thumb','sizes' => '426px','class' => 'wow img-custom-anim-right ed-cover-img ed-cover-img--blog']); ?>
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
                            <?php endif; ?>
                            <div class="trucker__blog-info-box">
                                <?php if($item['date']): ?>
                                    <div class="trucker__blog-publish-date wow img-custom-anim-right">
                                        <?php echo $__env->make('site.svg.calendar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                                        <span class="trucker__blog-publish-date-text trucker__gray-5 trucker__fm-jost trucker__fs-16 trucker__fw-400"><?php echo e($item['date']); ?></span>
                                    </div>
                                <?php endif; ?>
                                <h3 class="trucker__blog-title wow img-custom-anim-left">
                                    <?php if($item['url']): ?><a href="<?php echo e($item['url']); ?>" class="trucker__fm-jost trucker__deep-sea-blue turcker__fs-26 trucker__fw-500"><?php echo e($item['title']); ?></a><?php else: ?><span class="trucker__fm-jost trucker__deep-sea-blue turcker__fs-26 trucker__fw-500"><?php echo e($item['title']); ?></span><?php endif; ?>
                                </h3>
                                <?php if($item['url']): ?>
                                    <a href="<?php echo e($item['url']); ?>" class="trucker__blog-btn trucker__fm-jost trucker__fs-18 trucker__fw-500 wow img-custom-anim-top"><?php echo e($item['label']); ?> <i class="fa-light fa-arrow-right" aria-hidden="true"></i></a>
                                <?php endif; ?>
                            </div>
                            <?php if (! ($loop->first)): ?>
                                <?php if (isset($component)) { $__componentOriginalef003b7812b51226fc3e3a60449cc92b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalef003b7812b51226fc3e3a60449cc92b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.img','data' => ['media' => $item['image'],'alt' => $item['title'],'variant' => 'thumb','sizes' => '426px','class' => 'wow img-custom-anim-left ed-cover-img ed-cover-img--blog']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('img'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['media' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($item['image']),'alt' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($item['title']),'variant' => 'thumb','sizes' => '426px','class' => 'wow img-custom-anim-left ed-cover-img ed-cover-img--blog']); ?>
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
                            <?php endif; ?>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <?php if($big = $items->get(2)): ?>
                    <div class="trucker__blog-right-item wow fadeInUp">
                        <?php if (isset($component)) { $__componentOriginalef003b7812b51226fc3e3a60449cc92b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalef003b7812b51226fc3e3a60449cc92b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.img','data' => ['media' => $big['image'],'alt' => $big['title'],'sizes' => '(max-width: 991px) 100vw, 410px','class' => 'wow img-custom-anim-top ed-cover-img ed-cover-img--blog-big']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('img'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['media' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($big['image']),'alt' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($big['title']),'sizes' => '(max-width: 991px) 100vw, 410px','class' => 'wow img-custom-anim-top ed-cover-img ed-cover-img--blog-big']); ?>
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
                        <div class="trucker__blog-info-box">
                            <?php if($big['date']): ?>
                                <div class="trucker__blog-publish-date wow img-custom-anim-top">
                                    <?php echo $__env->make('site.svg.calendar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                                    <span class="trucker__blog-publish-date-text trucker__gray-5 trucker__fm-jost trucker__fs-16 trucker__fw-400"><?php echo e($big['date']); ?></span>
                                </div>
                            <?php endif; ?>
                            <h3 class="trucker__blog-title wow img-custom-anim-left">
                                <?php if($big['url']): ?><a href="<?php echo e($big['url']); ?>" class="trucker__fm-jost trucker__deep-sea-blue turcker__fs-26 trucker__fw-500"><?php echo e($big['title']); ?></a><?php else: ?><span class="trucker__fm-jost trucker__deep-sea-blue turcker__fs-26 trucker__fw-500"><?php echo e($big['title']); ?></span><?php endif; ?>
                            </h3>
                            <?php if($big['text']): ?><p class="trucker__blog-peragraph trucker__fs-16 trucker__fw-400 trucker__gray wow img-custom-anim-right"><?php echo e(\Illuminate\Support\Str::limit($big['text'], 120)); ?></p><?php endif; ?>
                            <?php if($big['url']): ?>
                                <a href="<?php echo e($big['url']); ?>" class="trucker__blog-btn trucker__fm-jost trucker__fs-18 trucker__fw-500 wow img-custom-anim-top"><?php echo e($big['label']); ?> <i class="fa-light fa-arrow-right" aria-hidden="true"></i></a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<!-- End Blog Area -->
<?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/site/home/news.blade.php ENDPATH**/ ?>