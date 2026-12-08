

<?php $isHome = $section === 'homepage'; ?>
<?php $__env->startSection('title', $isHome ? 'Homepage' : 'Configurações'); ?>
<?php $__env->startSection('breadcrumbs'); ?><li><?php echo e($isHome ? 'Homepage' : 'Configurações'); ?></li><?php $__env->stopSection(); ?>
<?php $__env->startSection('actions'); ?>
    <a href="<?php echo e(route('home')); ?>" target="_blank" class="btn btn-light"><i class="fas fa-external-link-alt me-1"></i>Ver website</a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<?php if (! ($isHome)): ?>
    <nav class="a-tabs" aria-label="Secções">
        <?php $__currentLoopData = $sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $sec): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies($sec['ability'])): ?> <?php continue; ?> <?php endif; ?>
            <a href="<?php echo e(route('admin.settings.edit', $key)); ?>" class="<?php echo e($section === $key ? 'active' : ''); ?>"><i class="fas <?php echo e($sec['icon']); ?> me-1"></i><?php echo e($sec['title']); ?></a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </nav>
<?php endif; ?>
<?php if(! empty($config['intro'])): ?>
    <div class="alert alert-info small"><i class="fas fa-info-circle me-1"></i><?php echo e($config['intro']); ?>

        <?php if($isHome): ?> <a href="<?php echo e(route('admin.blocks.index')); ?>">Abrir Conteúdos institucionais</a>.<?php endif; ?>
    </div>
<?php endif; ?>

<form method="post" action="<?php echo e($isHome ? route('admin.homepage.update') : route('admin.settings.update', $section)); ?>" novalidate>
    <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
    <div class="a-card">
        <div class="a-card__body">
            <div class="row">
                <?php $__currentLoopData = $config['fields']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $field): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $name = str_replace('.', '__', $key);
                        $value = $values[$key] ?? null;
                        $wide = in_array($field['type'], ['textarea', 'media'], true);
                    ?>
                    <?php if(! empty($field['section'])): ?>
                        <div class="col-12"><div class="a-section-title"><?php echo e($field['section']); ?></div></div>
                    <?php endif; ?>
                    <div class="<?php echo e($field['type'] === 'media' ? 'col-md-6 col-xl-4' : ($wide ? 'col-12' : 'col-md-6')); ?>">
                        <?php if($field['type'] === 'textarea'): ?>
                                <?php if (isset($component)) { $__componentOriginal694712473b787cd740db4e46be9da3f9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal694712473b787cd740db4e46be9da3f9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.textarea','data' => ['name' => $name,'label' => $field['label'],'value' => $value,'rows' => '3','maxlength' => $field['max'] ?? null,'counter' => isset($field['max']),'help' => $field['help'] ?? null,'required' => ! empty($field['required'])]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.textarea'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($name),'label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($field['label']),'value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($value),'rows' => '3','maxlength' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($field['max'] ?? null),'counter' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(isset($field['max'])),'help' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($field['help'] ?? null),'required' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(! empty($field['required']))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal694712473b787cd740db4e46be9da3f9)): ?>
<?php $attributes = $__attributesOriginal694712473b787cd740db4e46be9da3f9; ?>
<?php unset($__attributesOriginal694712473b787cd740db4e46be9da3f9); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal694712473b787cd740db4e46be9da3f9)): ?>
<?php $component = $__componentOriginal694712473b787cd740db4e46be9da3f9; ?>
<?php unset($__componentOriginal694712473b787cd740db4e46be9da3f9); ?>
<?php endif; ?>
                            <?php elseif($field['type'] === 'media'): ?>
                                <?php if (isset($component)) { $__componentOriginald7a44942e94dec8720e2550239b03147 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald7a44942e94dec8720e2550239b03147 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.media','data' => ['name' => $name,'label' => $field['label'],'media' => $value ? \App\Models\Media::find($value) : null,'help' => $field['help'] ?? null,'folder' => $isHome ? 'homepage' : null]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.media'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($name),'label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($field['label']),'media' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($value ? \App\Models\Media::find($value) : null),'help' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($field['help'] ?? null),'folder' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($isHome ? 'homepage' : null)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald7a44942e94dec8720e2550239b03147)): ?>
<?php $attributes = $__attributesOriginald7a44942e94dec8720e2550239b03147; ?>
<?php unset($__attributesOriginald7a44942e94dec8720e2550239b03147); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald7a44942e94dec8720e2550239b03147)): ?>
<?php $component = $__componentOriginald7a44942e94dec8720e2550239b03147; ?>
<?php unset($__componentOriginald7a44942e94dec8720e2550239b03147); ?>
<?php endif; ?>
                            <?php elseif($field['type'] === 'boolean'): ?>
                                <?php if (isset($component)) { $__componentOriginal3ac63cebb29d2e595958e8cb368d65bb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3ac63cebb29d2e595958e8cb368d65bb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.switch','data' => ['name' => $name,'label' => $field['label'],'checked' => (bool) (int) $value,'help' => $field['help'] ?? null]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.switch'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($name),'label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($field['label']),'checked' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute((bool) (int) $value),'help' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($field['help'] ?? null)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3ac63cebb29d2e595958e8cb368d65bb)): ?>
<?php $attributes = $__attributesOriginal3ac63cebb29d2e595958e8cb368d65bb; ?>
<?php unset($__attributesOriginal3ac63cebb29d2e595958e8cb368d65bb); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3ac63cebb29d2e595958e8cb368d65bb)): ?>
<?php $component = $__componentOriginal3ac63cebb29d2e595958e8cb368d65bb; ?>
<?php unset($__componentOriginal3ac63cebb29d2e595958e8cb368d65bb); ?>
<?php endif; ?>
                            <?php else: ?>
                                <?php if (isset($component)) { $__componentOriginal187e7f8ae725d0d7c586a97e85953c03 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal187e7f8ae725d0d7c586a97e85953c03 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.input','data' => ['name' => $name,'label' => $field['label'],'value' => $value,'type' => $field['type'] === 'number' ? 'number' : $field['type'],'maxlength' => $field['max'] ?? null,'counter' => isset($field['max']),'help' => $field['help'] ?? null,'required' => ! empty($field['required'])]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($name),'label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($field['label']),'value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($value),'type' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($field['type'] === 'number' ? 'number' : $field['type']),'maxlength' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($field['max'] ?? null),'counter' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(isset($field['max'])),'help' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($field['help'] ?? null),'required' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(! empty($field['required']))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal187e7f8ae725d0d7c586a97e85953c03)): ?>
<?php $attributes = $__attributesOriginal187e7f8ae725d0d7c586a97e85953c03; ?>
<?php unset($__attributesOriginal187e7f8ae725d0d7c586a97e85953c03); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal187e7f8ae725d0d7c586a97e85953c03)): ?>
<?php $component = $__componentOriginal187e7f8ae725d0d7c586a97e85953c03; ?>
<?php unset($__componentOriginal187e7f8ae725d0d7c586a97e85953c03); ?>
<?php endif; ?>
                        <?php endif; ?>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>
    <div class="mt-3">
        <button type="submit" class="btn btn-primary"><i class="far fa-save me-1"></i>Guardar alterações</button>
    </div>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/admin/settings/form.blade.php ENDPATH**/ ?>