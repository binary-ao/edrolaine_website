


<?php $__env->startSection('content'); ?>
    <?php
        $maxMb = round(\App\Services\AttachmentService::maxKb() / 1024);
        $prefillEmail = filter_var(request()->query('email'), FILTER_VALIDATE_EMAIL) ?: null;
        $steps = [
            ['fa-light fa-comments', 'Consulta inicial', 'Identificamos as necessidades específicas da sua instituição.'],
            ['fa-light fa-file-signature', 'Elaboração da proposta', 'Preparamos uma solução à medida, com eficiência e custo-benefício.'],
            ['fa-light fa-handshake', 'Acompanhamento', 'Acompanhamos a execução, com a qualidade e os ajustes necessários.'],
        ];
    ?>

    <?php if (isset($component)) { $__componentOriginala9d931d4f11b4d2850df99e991db1dca = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala9d931d4f11b4d2850df99e991db1dca = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-hero','data' => ['title' => $page?->title ?? 'Solicitar proposta','image' => $page?->image,'crumbs' => ['Solicitar proposta' => null]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-hero'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($page?->title ?? 'Solicitar proposta'),'image' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($page?->image),'crumbs' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['Solicitar proposta' => null])]); ?>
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

    <!-- Start Contact Form Area -->
    <section class="trucker__contact-form-area ed-quote-area" id="formulario">
        <div class="trucker__container">
            <div class="trucker__contact-form-wrapper">
                <div class="trucker__title-wrapper">
                    <p class="trucker__align-center trucker__sub-titel wow img-custom-anim-left">Pedido de proposta</p>
                    <h2 class="trucker__main-title trucker__align-center wow img-custom-anim-right"><?php echo e($page?->subtitle ?: 'Diga-nos o que a sua instituição precisa'); ?></h2>
                    <?php if($page?->excerpt): ?>
                        <p class="ed-section-intro trucker__fs-18 trucker__fw-400 trucker__gray"><?php echo e($page->excerpt); ?></p>
                    <?php endif; ?>

                    <ol class="ed-steps">
                        <?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$icon, $title, $text]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li class="ed-steps__item wow fadeInUp">
                                <span class="ed-steps__icon" aria-hidden="true"><i class="<?php echo e($icon); ?>"></i></span>
                                <span class="ed-steps__num" aria-hidden="true"><?php echo e(str_pad($loop->iteration, 2, '0', STR_PAD_LEFT)); ?></span>
                                <h3 class="trucker__fs-20 trucker__fw-600 trucker__deep-sea-blue"><?php echo e($title); ?></h3>
                                <p class="trucker__fs-16 trucker__gray"><?php echo e($text); ?></p>
                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ol>

                    <div class="trucker__contact-form-inner">
                        <?php echo $__env->make('site.partials.form-alerts', ['successTitle' => 'Pedido recebido.', 'successText' => 'Entraremos em contacto brevemente.'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                        <form action="<?php echo e(route('quotation.store')); ?>#formulario" method="post" enctype="multipart/form-data" novalidate data-submit-lock>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.site.field','data' => ['name' => 'organization','label' => 'Instituição / empresa','required' => true,'autocomplete' => 'organization','placeholder' => 'Nome da instituição']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('site.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'organization','label' => 'Instituição / empresa','required' => true,'autocomplete' => 'organization','placeholder' => 'Nome da instituição']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.site.field','data' => ['name' => 'email','type' => 'email','label' => 'E-mail','required' => true,'autocomplete' => 'email','placeholder' => 'nome@exemplo.ao','value' => $prefillEmail]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('site.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'email','type' => 'email','label' => 'E-mail','required' => true,'autocomplete' => 'email','placeholder' => 'nome@exemplo.ao','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($prefillEmail)]); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.site.field','data' => ['name' => 'phone','type' => 'tel','label' => 'Telefone','required' => true,'autocomplete' => 'tel','placeholder' => '+244 9XX XXX XXX']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('site.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'phone','type' => 'tel','label' => 'Telefone','required' => true,'autocomplete' => 'tel','placeholder' => '+244 9XX XXX XXX']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.site.field','data' => ['name' => 'service_id','type' => 'select','label' => 'Serviço pretendido','placeholder' => 'Seleccione o serviço (opcional)','options' => $services->pluck('title', 'id')->all(),'value' => $services->firstWhere('slug', $selected)?->id]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('site.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'service_id','type' => 'select','label' => 'Serviço pretendido','placeholder' => 'Seleccione o serviço (opcional)','options' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($services->pluck('title', 'id')->all()),'value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($services->firstWhere('slug', $selected)?->id)]); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.site.field','data' => ['name' => 'description','type' => 'textarea','label' => 'Descrição da necessidade','required' => true,'rows' => '7','placeholder' => 'Indique os bens ou serviços, quantidades aproximadas, local e prazo de entrega…']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('site.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'description','type' => 'textarea','label' => 'Descrição da necessidade','required' => true,'rows' => '7','placeholder' => 'Indique os bens ou serviços, quantidades aproximadas, local e prazo de entrega…']); ?>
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
                            <div class="ed-field ed-upload <?php echo e($errors->has('attachments') || $errors->has('attachments.*') ? 'has-error' : ''); ?>">
                                <label for="f_attachments" class="trucker__input-field-name trucker__fs-17 trucker__fw-600 trucker__deep-sea-blue">Anexar documentos <span class="ed-optional">(opcional)</span></label>
                                <input type="file" id="f_attachments" name="attachments[]" multiple accept="<?php echo e(\App\Services\AttachmentService::acceptAttribute()); ?>" aria-describedby="f_attachments_help" data-max-files="<?php echo e(\App\Services\AttachmentService::maxFiles()); ?>" data-max-kb="<?php echo e(\App\Services\AttachmentService::maxKb()); ?>">
                                <small class="ed-upload__help" id="f_attachments_help">Até <?php echo e(\App\Services\AttachmentService::maxFiles()); ?> ficheiros, máx. <?php echo e($maxMb); ?> MB cada. Formatos: PDF, JPG, PNG, WEBP, DOCX, XLSX (ex.: caderno de encargos, lista de produtos).</small>
                                <ul class="ed-upload__list" aria-live="polite"></ul>
                                <?php $__currentLoopData = $errors->get('attachments.*'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $messages): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php $__currentLoopData = $messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><small class="ed-field-error"><?php echo e($message); ?></small><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                            <?php echo $__env->make('site.partials.form-extras', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                            <div class="trucker__input-form-submit text-center">
                                <button type="submit" class="trucker__btn-style-1">Enviar pedido de proposta <i class="fa-light fa-arrow-up-right" aria-hidden="true"></i></button>
                            </div>
                        </form>

                        <?php if(setting('contact.phone')): ?>
                            <p class="ed-form-aside-contact">Prefere falar connosco? Ligue <a href="tel:<?php echo e(phone_href(setting('contact.phone'))); ?>"><?php echo e(setting('contact.phone')); ?></a><?php if(setting('contact.email')): ?> ou escreva para <a href="mailto:<?php echo e(setting('contact.email')); ?>"><?php echo e(setting('contact.email')); ?></a><?php endif; ?>.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Contact Form Area -->
<?php $__env->stopSection(); ?>

<?php echo $__env->make('site.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/site/quotation.blade.php ENDPATH**/ ?>