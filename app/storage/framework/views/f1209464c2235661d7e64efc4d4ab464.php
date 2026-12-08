


<?php $__env->startSection('content'); ?>
    <?php if (isset($component)) { $__componentOriginala9d931d4f11b4d2850df99e991db1dca = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala9d931d4f11b4d2850df99e991db1dca = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-hero','data' => ['title' => $page?->title ?? 'Sobre nós','image' => $page?->image,'crumbs' => ['Sobre nós' => null]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-hero'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($page?->title ?? 'Sobre nós'),'image' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($page?->image),'crumbs' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['Sobre nós' => null])]); ?>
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
        $paragraphs = array_values(array_filter(array_map('trim', preg_split('/\R{2,}/', trim((string) setting('company.about'))))));
    ?>

    <?php echo $__env->make('site.home.about', [
        'title' => setting('about.title'),
        'text' => $paragraphs[0] ?? null,
        'image' => setting_media('about.image'),
        'highlights' => [setting('about.highlight_1'), setting('about.highlight_2')],
        'points' => $values->map(fn ($value) => $value->title.($value->body ? ' — '.$value->body : ''))->all(),
        'signature' => true,
    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <?php
        $missionImage = setting_media('about.mission_image');
        $missionImage2 = setting_media('about.mission_image_2');
    ?>
    <!-- Start Skill Area  -->
    <section class="trucker__skill-area-home-2">
        <div class="trucker__skill-bar-top">
            <div class="trucker__skill-bar-top-img wow img-custom-anim-right">
                <?php if (isset($component)) { $__componentOriginalef003b7812b51226fc3e3a60449cc92b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalef003b7812b51226fc3e3a60449cc92b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.img','data' => ['media' => $missionImage,'fallback' => 'assets/img/about.jpg','alt' => '','sizes' => '(max-width: 991px) 100vw, 870px','class' => 'ed-cover-img ed-cover-img--skill']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('img'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['media' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($missionImage),'fallback' => 'assets/img/about.jpg','alt' => '','sizes' => '(max-width: 991px) 100vw, 870px','class' => 'ed-cover-img ed-cover-img--skill']); ?>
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
                <?php if(! $missionImage || $missionImage->is_placeholder): ?><span class="ed-illustrative-tag">Imagem ilustrativa</span><?php endif; ?>
            </div>
            <div class="trucker__container">
                <div class="trucker__skill-bar-top-bar-wrapper">
                    <h2 class="trucker__skill-bar-title trucker__deep-sea-blue trucker__fs-45 trucker__fw-700 wow img-custom-anim-left"><?php echo e(setting('about.mission_title')); ?></h2>
                    <div class="trucker__skill-bar-sub-title trucker__fs-18 trucker__fw-400 trucker__gray wow img-custom-anim-top">
                        <?php if(setting('company.mission')): ?><p><strong class="trucker__deep-sea-blue">Missão.</strong> <?php echo e(setting('company.mission')); ?></p><?php endif; ?>
                        <?php if(setting('company.vision')): ?><p><strong class="trucker__deep-sea-blue">Visão.</strong> <?php echo e(setting('company.vision')); ?></p><?php endif; ?>
                        <?php $__currentLoopData = array_slice($paragraphs, 1); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $paragraph): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <p><?php echo e($paragraph); ?></p>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>
        </div>
        <?php if($progress->isNotEmpty()): ?>
        <div class="trucker__skill-bar-bottom">
            <div class="trucker__skill-bar-bottom-bar-wrapper">
                <?php $__currentLoopData = $progress; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $number = (int) preg_replace('/\D/', '', (string) $item->value);
                    ?>
                    <div class="trucker__progress-item wow <?php echo e($loop->first ? 'img-custom-anim-top' : 'img-custom-anim-left'); ?>">
                        <div class="trucker__circular-progress" data-value="<?php echo e(min(100, $number)); ?>">
                            <div class="trucker__progress-inner-text">
                                <span class="trucker__progress-icon"><?php echo $__env->make($loop->first ? 'site.svg.skill-users' : 'site.svg.skill-star', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></span>
                                <span class="trucker__progress-value"><?php echo e($item->value); ?><?php echo e($item->subtitle); ?></span>
                            </div>
                        </div>
                        <div class="trucker__progress-text-wrapper">
                            <h3 class="trucker__progress-name trucker__fs-30 trucker__fw-500 trucker__deep-sea-blue"><?php echo e($item->title); ?></h3>
                            <?php if($item->body): ?><p class="trucker__progress-short-info trucker__gray-3 trucker__fs-20 trucker__fw-400"><?php echo e($item->body); ?></p><?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <div class="trucker__skill-bar-bottom-img wow img-custom-anim-right">
                <?php if (isset($component)) { $__componentOriginalef003b7812b51226fc3e3a60449cc92b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalef003b7812b51226fc3e3a60449cc92b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.img','data' => ['media' => $missionImage2,'fallback' => 'assets/img/cta.jpg','alt' => '','sizes' => '(max-width: 991px) 100vw, 870px','class' => 'ed-cover-img ed-cover-img--skill']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('img'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['media' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($missionImage2),'fallback' => 'assets/img/cta.jpg','alt' => '','sizes' => '(max-width: 991px) 100vw, 870px','class' => 'ed-cover-img ed-cover-img--skill']); ?>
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
                <?php if(! $missionImage2 || $missionImage2->is_placeholder): ?><span class="ed-illustrative-tag">Imagem ilustrativa</span><?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
    </section>
    <!-- End Skill Bar Area -->

    <?php if($team->isNotEmpty()): ?>
        <?php echo $__env->make('site.partials.team', ['eyebrow' => setting('home.team_eyebrow'), 'title' => setting('home.team_title'), 'extraClass' => 'trucker__team-area-inner-about-page'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php endif; ?>

    <?php if($faqs->isNotEmpty()): ?>
        <?php echo $__env->make('site.partials.faq', ['title' => setting('home.faq_title')], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php endif; ?>

    <?php if($testimonials->isNotEmpty()): ?>
        <!-- Start Testimonial Area -->
        <section class="trucker__testimonial-area-home-2 trucker__testimonial-area-about-inner-page">
            <div class="trucker__container">
                <div class="trucker__warpper-testimonial">
                    <div class="trucker__title-wrapper">
                        <?php if(setting('home.testimonials_eyebrow')): ?><p class="trucker__align-center trucker__sub-titel wow img-custom-anim-left"><?php echo e(setting('home.testimonials_eyebrow')); ?></p><?php endif; ?>
                        <h2 class="trucker__main-title trucker__align-center wow img-custom-anim-right"><?php echo e(setting('home.testimonials_title')); ?></h2>
                    </div>
                    <div class="trucker__testimonial-inner">
                        <div class="swiper trucker__testimonial-home-2">
                            <div class="swiper-wrapper">
                                <?php $__currentLoopData = $testimonials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $testimonial): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="swiper-slide">
                                        <figure class="trucker__testimonial-item">
                                            <figcaption class="trucker__testimonial-items-wrapper">
                                                <div class="trucker__testimonial-img-inner">
                                                    <?php if (isset($component)) { $__componentOriginalef003b7812b51226fc3e3a60449cc92b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalef003b7812b51226fc3e3a60449cc92b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.img','data' => ['media' => $testimonial->photo,'fallback' => 'assets/img/equipa-exemplo.png','alt' => '','variant' => 'thumb','sizes' => '80px','class' => 'ed-cover-img ed-cover-img--client-lg']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('img'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['media' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($testimonial->photo),'fallback' => 'assets/img/equipa-exemplo.png','alt' => '','variant' => 'thumb','sizes' => '80px','class' => 'ed-cover-img ed-cover-img--client-lg']); ?>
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
                                                    <div class="trucker__testimonial-img-text">
                                                        <p class="trucker__testimonial-client-name trucker__fs-20 trucker__fw-500 trucker__deep-sea-blue"><?php echo e($testimonial->author_name); ?></p>
                                                        <span class="trucker__testimonial-regi trucker__fs-16 trucker__fw-400 trucker__green"><?php echo e(collect([$testimonial->author_role, $testimonial->organization])->filter()->implode(', ')); ?></span>
                                                    </div>
                                                </div>
                                                <span class="trucker__testimonial-quets"><?php echo $__env->make('site.svg.quote', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></span>
                                            </figcaption>
                                            <blockquote class="trucker__testimonial-peragraph trucker__fs-18 trucker__fw-400 trucker__gray"><?php echo e($testimonial->quote); ?></blockquote>
                                        </figure>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- End Testimonial Area -->
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('site.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/site/about.blade.php ENDPATH**/ ?>