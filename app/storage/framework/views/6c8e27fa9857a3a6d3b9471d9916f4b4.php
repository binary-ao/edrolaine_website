
<?php
    $tabs = $areas->take(3);
    $tabIcons = ['site.svg.tab-truck', 'site.svg.tab-plane', 'site.svg.tab-ship'];
    $activeTab = old('_tab', $tabs->first()?->slug);
    $isHomeForm = old('_form') === 'home';
?>
<!-- Start Booking System Area -->
<section class="trucker__booking-system-area jarallax" id="pedido-rapido" data-background="<?php echo e(asset('assets/trucker/images/home-1/booking-bg.jpg')); ?>">
    <div class="trucker__container">
        <div class="trucker__booking-system-wrapper">
            <div class="trucker__booking-info">
                <p class="trucker__booking-sub-title trucker__fs-24 trucker__fw-500 trucker__white wow img-custom-anim-left"><?php echo e(setting('home.booking_eyebrow')); ?></p>
                <h2 class="trucker__booking-title trucker__fs-45 trucker__fw-700 trucker__white wow img-custom-anim-right"><?php echo e(setting('home.booking_title')); ?></h2>
                <?php if(setting('home.booking_text')): ?>
                    <p class="trucker__booking-peragraph trucker__fs-16 trucker__fw-400 trucker__white wow img-custom-anim-top"><?php echo e(setting('home.booking_text')); ?></p>
                <?php endif; ?>
                <?php if($differentials->isNotEmpty()): ?>
                    <ul class="trucker__booking-faselity wow img-custom-anim-right">
                        <?php $__currentLoopData = $differentials->take(6); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li>
                                <span class="trucker__booking-faselity-icon"><i class="fa-regular fa-check" aria-hidden="true"></i></span>
                                <span class="trucker__booking-system-feselity-text trucker__fs-16 trucker__fw-500 trucker__white"><?php echo e($item->title); ?></span>
                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                <?php endif; ?>
                <?php if(setting('home.booking_button') && ($btnUrl = link_href(setting('home.booking_button_url')))): ?>
                    <div class="trucker__application-download-btn wow img-custom-anim-top">
                        <a href="<?php echo e($btnUrl); ?>" class="trucker__btn-style-1"><?php echo e(setting('home.booking_button')); ?> <i class="fa-light fa-arrow-up-right" aria-hidden="true"></i></a>
                    </div>
                <?php endif; ?>
            </div>
            <div class="trucker__booking-form wow fadeInRight ed-on-dark">
                <?php if($tabs->count() > 1): ?>
                    <ul class="nav nav-pills" id="pills-tab" role="tablist">
                        <?php $__currentLoopData = $tabs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li class="nav-item" role="presentation">
                                <button class="<?php echo \Illuminate\Support\Arr::toCssClasses(['nav-link', 'active' => $tab->slug === $activeTab]); ?>" id="tab-<?php echo e($tab->slug); ?>" data-bs-toggle="pill" data-bs-target="#pane-<?php echo e($tab->slug); ?>"
                                        type="button" role="tab" aria-controls="pane-<?php echo e($tab->slug); ?>" aria-selected="<?php echo e($tab->slug === $activeTab ? 'true' : 'false'); ?>">
                                    <span class="trucker__booking-system-tab-btn-icon"><i class="<?php echo e($tab->publishedServices->first()->iconClass()); ?> ed-fa-icon" aria-hidden="true"></i></span>
                                    <?php echo e($tab->name); ?>

                                </button>
                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                <?php endif; ?>
                <div class="tab-content" id="pills-tabContent">
                    <?php $__currentLoopData = $tabs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php ($own = $isHomeForm && old('_tab') === $tab->slug); ?>
                        <div class="<?php echo \Illuminate\Support\Arr::toCssClasses(['tab-pane fade', 'show active' => $tab->slug === $activeTab]); ?>" id="pane-<?php echo e($tab->slug); ?>" role="tabpanel" aria-labelledby="tab-<?php echo e($tab->slug); ?>">
                            <div class="trucker__booking-form-wrapper">
                                <?php if($own && $errors->any()): ?>
                                    <div class="ed-alert ed-alert--error" role="alert" tabindex="-1" data-focus>
                                        <i class="fa-light fa-circle-exclamation" aria-hidden="true"></i>
                                        <div>Verifique os campos assinalados e tente novamente.</div>
                                    </div>
                                <?php endif; ?>
                                <form action="<?php echo e(route('quotation.store')); ?>" method="POST" data-submit-lock novalidate>
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="_form" value="home">
                                    <input type="hidden" name="_tab" value="<?php echo e($tab->slug); ?>">
                                    <div class="ed-hp" aria-hidden="true">
                                        <label for="hp-<?php echo e($tab->slug); ?>">Deixe este campo vazio</label>
                                        <input type="text" id="hp-<?php echo e($tab->slug); ?>" name="website" tabindex="-1" autocomplete="off">
                                    </div>
                                    <div class="<?php echo \Illuminate\Support\Arr::toCssClasses(['trucker__booking-form-full-width-input-field', 'has-error' => $own && $errors->has('name')]); ?>">
                                        <label for="name-<?php echo e($tab->slug); ?>" class="trucker__fs-14 trucker__fw-500 trucker__white">Nome:</label>
                                        <input type="text" id="name-<?php echo e($tab->slug); ?>" name="name" value="<?php echo e($own ? old('name') : ''); ?>" required maxlength="120" autocomplete="name">
                                        <?php if($own): ?><?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="ed-field-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <?php endif; ?>
                                    </div>
                                    <div class="trucker__booking-from-colums-input-field">
                                        <div class="<?php echo \Illuminate\Support\Arr::toCssClasses(['trucker__booking-from-colums-input-item', 'has-error' => $own && $errors->has('email')]); ?>">
                                            <label for="email-<?php echo e($tab->slug); ?>" class="trucker__fs-14 trucker__fw-500 trucker__white">E-mail:</label>
                                            <input type="email" id="email-<?php echo e($tab->slug); ?>" name="email" value="<?php echo e($own ? old('email') : ''); ?>" required maxlength="150" autocomplete="email">
                                            <?php if($own): ?><?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="ed-field-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <?php endif; ?>
                                        </div>
                                        <div class="<?php echo \Illuminate\Support\Arr::toCssClasses(['trucker__booking-from-colums-input-item', 'has-error' => $own && $errors->has('phone')]); ?>">
                                            <label for="phone-<?php echo e($tab->slug); ?>" class="trucker__fs-14 trucker__fw-500 trucker__white">Telefone:</label>
                                            <input type="tel" id="phone-<?php echo e($tab->slug); ?>" name="phone" value="<?php echo e($own ? old('phone') : ''); ?>" required maxlength="30" autocomplete="tel">
                                            <?php if($own): ?><?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="ed-field-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="<?php echo \Illuminate\Support\Arr::toCssClasses(['trucker__booking-form-full-width-input-field', 'has-error' => $own && $errors->has('organization')]); ?>">
                                        <label for="org-<?php echo e($tab->slug); ?>" class="trucker__fs-14 trucker__fw-500 trucker__white">Instituição / empresa:</label>
                                        <input type="text" id="org-<?php echo e($tab->slug); ?>" name="organization" value="<?php echo e($own ? old('organization') : ''); ?>" required maxlength="150" autocomplete="organization">
                                        <?php if($own): ?><?php $__errorArgs = ['organization'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="ed-field-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <?php endif; ?>
                                    </div>
                                    <div class="trucker__booking-select-box-wrapper">
                                        <div class="trucker__booking-select-box-item">
                                            <label for="service-<?php echo e($tab->slug); ?>" class="trucker__fs-14 trucker__fw-500 trucker__white trucker__booking-system-select-title">Serviço:</label>
                                            <select class="trucker__booking-type-one" id="service-<?php echo e($tab->slug); ?>" name="service_id">
                                                <?php $__currentLoopData = $tab->publishedServices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <option value="<?php echo e($service->id); ?>" <?php if($own && (string) old('service_id') === (string) $service->id): echo 'selected'; endif; ?>><?php echo e($service->title); ?></option>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="<?php echo \Illuminate\Support\Arr::toCssClasses(['trucker__booking-form-full-width-input-field', 'has-error' => $own && $errors->has('description')]); ?>">
                                        <label for="desc-<?php echo e($tab->slug); ?>" class="trucker__fs-14 trucker__fw-500 trucker__white">O que precisa:</label>
                                        <textarea id="desc-<?php echo e($tab->slug); ?>" name="description" required minlength="20" maxlength="6000" placeholder="Produtos ou serviço, quantidades, local e prazo pretendido."><?php echo e($own ? old('description') : ''); ?></textarea>
                                        <?php if($own): ?><?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="ed-field-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <?php endif; ?>
                                    </div>
                                    <div class="<?php echo \Illuminate\Support\Arr::toCssClasses(['ed-consent', 'has-error' => $own && $errors->has('consent')]); ?>">
                                        <input type="checkbox" id="consent-<?php echo e($tab->slug); ?>" name="consent" value="1" <?php if($own && old('consent')): echo 'checked'; endif; ?> required>
                                        <label for="consent-<?php echo e($tab->slug); ?>">Autorizo o tratamento destes dados para resposta ao pedido <?php if($privacy): ?> nos termos da <a href="<?php echo e(route('pages.show', $privacy)); ?>" target="_blank" rel="noopener">política de privacidade</a><?php endif; ?>.</label>
                                        <?php if($own): ?><?php $__errorArgs = ['consent'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="ed-field-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <?php endif; ?>
                                    </div>
                                    <div class="trucker__booking-submit-btn">
                                        <button type="submit" class="trucker__btn-style-1 trucker__booking-submit-button">Enviar pedido <i class="fa-light fa-arrow-up-right" aria-hidden="true"></i></button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- End Booking System Area -->
<?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/site/home/booking.blade.php ENDPATH**/ ?>