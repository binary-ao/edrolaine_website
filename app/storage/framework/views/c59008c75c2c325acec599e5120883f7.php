


<?php $__env->startSection('content'); ?>
    <?php if (isset($component)) { $__componentOriginala9d931d4f11b4d2850df99e991db1dca = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala9d931d4f11b4d2850df99e991db1dca = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-hero','data' => ['title' => $page?->title ?? 'Contactos','image' => $page?->image,'crumbs' => ['Contactos' => null]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-hero'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($page?->title ?? 'Contactos'),'image' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($page?->image),'crumbs' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['Contactos' => null])]); ?>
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
        $phone = setting('contact.phone');
        $email = setting('contact.email');
        $address = setting('contact.address');
        $hours = setting('contact.hours');
        $anim = ['img-custom-anim-left', 'img-custom-anim-top', 'img-custom-anim-right', 'img-custom-anim-top'];
        $i = 0;
    ?>

    <!-- Start All Contact Info Area -->
    <div class="trucker__all-contact-area">
        <div class="trucker__container">
            <div class="trucker__all-contact-wrapper">
                <?php if($phone): ?>
                    <div class="trucker__all-contact-item wow <?php echo e($anim[$i++ % 4]); ?>">
                        <img src="<?php echo e(asset('assets/trucker/images/icon/contact-1.png')); ?>" alt="" width="120" height="120">
                        <h2 class="trucker__all-contact-title trucker__fs-24 trucker__fw-600 trucker__deep-sea-blue">Telefone</h2>
                        <a href="tel:<?php echo e(phone_href($phone)); ?>" class="trucker__contact-text trucker__fs-18 trucker__fw-400 trucker__gray"><?php echo e($phone); ?></a>
                        <?php if(setting('contact.phone_secondary')): ?>
                            <a href="tel:<?php echo e(phone_href(setting('contact.phone_secondary'))); ?>" class="trucker__contact-text trucker__fs-18 trucker__fw-400 trucker__gray"><?php echo e(setting('contact.phone_secondary')); ?></a>
                        <?php elseif($wa = whatsapp_url()): ?>
                            <a href="<?php echo e($wa); ?>" class="trucker__contact-text trucker__fs-18 trucker__fw-400 trucker__gray" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp</a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
                <?php if($email): ?>
                    <div class="trucker__all-contact-item wow <?php echo e($anim[$i++ % 4]); ?>">
                        <img src="<?php echo e(asset('assets/trucker/images/icon/contact-2.png')); ?>" alt="" width="120" height="120">
                        <h2 class="trucker__all-contact-title trucker__fs-24 trucker__fw-600 trucker__deep-sea-blue">E-mail</h2>
                        <a href="mailto:<?php echo e($email); ?>" class="trucker__contact-text trucker__fs-18 trucker__fw-400 trucker__gray"><?php echo e($email); ?></a>
                        <?php if(setting('contact.website')): ?>
                            <a href="<?php echo e(link_url('https://'.preg_replace('#^https?://#', '', setting('contact.website')))); ?>" class="trucker__contact-text trucker__fs-18 trucker__fw-400 trucker__gray"><?php echo e(setting('contact.website')); ?></a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
                <?php if($address): ?>
                    <div class="trucker__all-contact-item wow <?php echo e($anim[$i++ % 4]); ?>">
                        <img src="<?php echo e(asset('assets/trucker/images/icon/contact-3.png')); ?>" alt="" width="120" height="120">
                        <h2 class="trucker__all-contact-title trucker__fs-24 trucker__fw-600 trucker__deep-sea-blue">Endereço</h2>
                        <address class="trucker__contact-text-adress trucker__fs-18 trucker__fw-400 trucker__gray text-center"><?php echo nl2br(e($address)); ?></address>
                    </div>
                <?php endif; ?>
                <div class="trucker__all-contact-item wow <?php echo e($anim[$i++ % 4]); ?>">
                    <img src="<?php echo e(asset('assets/trucker/images/icon/contact-4.png')); ?>" alt="" width="120" height="120">
                    <h2 class="trucker__all-contact-title trucker__fs-24 trucker__fw-600 trucker__deep-sea-blue">Horário</h2>
                    <?php if($hours): ?>
                        <span class="trucker__contact-text-day trucker__fs-18 trucker__fw-400 trucker__gray text-center"><?php echo e($hours); ?></span>
                    <?php else: ?>
                        <span class="trucker__contact-text-day trucker__fs-18 trucker__fw-400 trucker__gray text-center">Contacte-nos por telefone ou e-mail</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <!-- End All Contact Info Area -->

    <!-- Start Contact Form Area -->
    <section class="trucker__contact-form-area" id="formulario">
        <div class="trucker__container">
            <div class="trucker__contact-form-wrapper">
                <div class="trucker__title-wrapper">
                    <h2 class="trucker__main-title trucker__align-center wow img-custom-anim-right"><?php echo e($page?->subtitle ?: 'Envie-nos uma mensagem'); ?></h2>
                    <p class="ed-section-intro trucker__fs-18 trucker__fw-400 trucker__gray">
                        <?php if($page?->excerpt): ?>
                            <?php echo e($page->excerpt); ?>

                        <?php else: ?>
                            Para pedidos comerciais, use o formulário de <a href="<?php echo e(route('quotation')); ?>" class="ed-text-link">pedido de proposta</a>.
                        <?php endif; ?>
                    </p>
                    <div class="trucker__contact-form-inner">
                        <?php echo $__env->make('site.partials.form-alerts', ['successTitle' => 'Mensagem enviada.', 'successText' => 'Obrigado pelo contacto. A nossa equipa responderá em breve.'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                        <form action="<?php echo e(route('contact.store')); ?>#formulario" method="post" novalidate data-submit-lock>
                            <?php echo csrf_field(); ?>
                            <div class="trucker__input-flexing">
                                <?php if (isset($component)) { $__componentOriginalee8575ac7ae80e2f656884a30289c8fb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalee8575ac7ae80e2f656884a30289c8fb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.site.field','data' => ['name' => 'name','label' => 'Nome','required' => true,'autocomplete' => 'name','placeholder' => 'O seu nome']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('site.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'name','label' => 'Nome','required' => true,'autocomplete' => 'name','placeholder' => 'O seu nome']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalee8575ac7ae80e2f656884a30289c8fb)): ?>
<?php $attributes = $__attributesOriginalee8575ac7ae80e2f656884a30289c8fb; ?>
<?php unset($__attributesOriginalee8575ac7ae80e2f656884a30289c8fb); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalee8575ac7ae80e2f656884a30289c8fb)): ?>
<?php $component = $__componentOriginalee8575ac7ae80e2f656884a30289c8fb; ?>
<?php unset($__componentOriginalee8575ac7ae80e2f656884a30289c8fb); ?>
<?php endif; ?>
                                <?php if (isset($component)) { $__componentOriginalee8575ac7ae80e2f656884a30289c8fb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalee8575ac7ae80e2f656884a30289c8fb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.site.field','data' => ['name' => 'organization','label' => 'Instituição / empresa','autocomplete' => 'organization','placeholder' => 'Opcional']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('site.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'organization','label' => 'Instituição / empresa','autocomplete' => 'organization','placeholder' => 'Opcional']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalee8575ac7ae80e2f656884a30289c8fb)): ?>
<?php $attributes = $__attributesOriginalee8575ac7ae80e2f656884a30289c8fb; ?>
<?php unset($__attributesOriginalee8575ac7ae80e2f656884a30289c8fb); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalee8575ac7ae80e2f656884a30289c8fb)): ?>
<?php $component = $__componentOriginalee8575ac7ae80e2f656884a30289c8fb; ?>
<?php unset($__componentOriginalee8575ac7ae80e2f656884a30289c8fb); ?>
<?php endif; ?>
                            </div>
                            <div class="trucker__input-flexing">
                                <?php if (isset($component)) { $__componentOriginalee8575ac7ae80e2f656884a30289c8fb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalee8575ac7ae80e2f656884a30289c8fb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.site.field','data' => ['name' => 'email','type' => 'email','label' => 'E-mail','required' => true,'autocomplete' => 'email','placeholder' => 'nome@exemplo.ao']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('site.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'email','type' => 'email','label' => 'E-mail','required' => true,'autocomplete' => 'email','placeholder' => 'nome@exemplo.ao']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalee8575ac7ae80e2f656884a30289c8fb)): ?>
<?php $attributes = $__attributesOriginalee8575ac7ae80e2f656884a30289c8fb; ?>
<?php unset($__attributesOriginalee8575ac7ae80e2f656884a30289c8fb); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalee8575ac7ae80e2f656884a30289c8fb)): ?>
<?php $component = $__componentOriginalee8575ac7ae80e2f656884a30289c8fb; ?>
<?php unset($__componentOriginalee8575ac7ae80e2f656884a30289c8fb); ?>
<?php endif; ?>
                                <?php if (isset($component)) { $__componentOriginalee8575ac7ae80e2f656884a30289c8fb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalee8575ac7ae80e2f656884a30289c8fb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.site.field','data' => ['name' => 'phone','type' => 'tel','label' => 'Telefone','autocomplete' => 'tel','placeholder' => '+244 9XX XXX XXX']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('site.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'phone','type' => 'tel','label' => 'Telefone','autocomplete' => 'tel','placeholder' => '+244 9XX XXX XXX']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalee8575ac7ae80e2f656884a30289c8fb)): ?>
<?php $attributes = $__attributesOriginalee8575ac7ae80e2f656884a30289c8fb; ?>
<?php unset($__attributesOriginalee8575ac7ae80e2f656884a30289c8fb); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalee8575ac7ae80e2f656884a30289c8fb)): ?>
<?php $component = $__componentOriginalee8575ac7ae80e2f656884a30289c8fb; ?>
<?php unset($__componentOriginalee8575ac7ae80e2f656884a30289c8fb); ?>
<?php endif; ?>
                            </div>
                            <div class="trucker__input-flexing">
                                <?php if (isset($component)) { $__componentOriginalee8575ac7ae80e2f656884a30289c8fb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalee8575ac7ae80e2f656884a30289c8fb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.site.field','data' => ['name' => 'subject','label' => 'Assunto','required' => true,'placeholder' => 'Assunto da mensagem']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('site.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'subject','label' => 'Assunto','required' => true,'placeholder' => 'Assunto da mensagem']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalee8575ac7ae80e2f656884a30289c8fb)): ?>
<?php $attributes = $__attributesOriginalee8575ac7ae80e2f656884a30289c8fb; ?>
<?php unset($__attributesOriginalee8575ac7ae80e2f656884a30289c8fb); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalee8575ac7ae80e2f656884a30289c8fb)): ?>
<?php $component = $__componentOriginalee8575ac7ae80e2f656884a30289c8fb; ?>
<?php unset($__componentOriginalee8575ac7ae80e2f656884a30289c8fb); ?>
<?php endif; ?>
                            </div>
                            <div class="trucker__input-textarea">
                                <?php if (isset($component)) { $__componentOriginalee8575ac7ae80e2f656884a30289c8fb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalee8575ac7ae80e2f656884a30289c8fb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.site.field','data' => ['name' => 'message','type' => 'textarea','label' => 'Mensagem','required' => true,'placeholder' => 'Escreva a sua mensagem']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('site.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'message','type' => 'textarea','label' => 'Mensagem','required' => true,'placeholder' => 'Escreva a sua mensagem']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalee8575ac7ae80e2f656884a30289c8fb)): ?>
<?php $attributes = $__attributesOriginalee8575ac7ae80e2f656884a30289c8fb; ?>
<?php unset($__attributesOriginalee8575ac7ae80e2f656884a30289c8fb); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalee8575ac7ae80e2f656884a30289c8fb)): ?>
<?php $component = $__componentOriginalee8575ac7ae80e2f656884a30289c8fb; ?>
<?php unset($__componentOriginalee8575ac7ae80e2f656884a30289c8fb); ?>
<?php endif; ?>
                            </div>
                            <?php echo $__env->make('site.partials.form-extras', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                            <div class="trucker__input-form-submit text-center">
                                <button type="submit" class="trucker__btn-style-1">Enviar mensagem <i class="fa-light fa-arrow-up-right" aria-hidden="true"></i></button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Contact Form Area -->

    <?php if(setting('contact.map_query')): ?>
        <!-- Start Map Area -->
        <div class="trucker__office-map-area">
            <iframe class="trucker__contact-map" title="Localização da <?php echo e(setting('company.name', 'EDROLAINE')); ?> no mapa" style="border:0;" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen
                    src="https://maps.google.com/maps?q=<?php echo e(rawurlencode(setting('contact.map_query'))); ?>&t=&z=14&ie=UTF8&iwloc=&output=embed"></iframe>
        </div>
        <!-- End Map Area -->
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('site.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/site/contact.blade.php ENDPATH**/ ?>