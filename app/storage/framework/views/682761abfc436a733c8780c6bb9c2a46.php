<?php $__env->startSection('content'); ?>
    <?php echo $__env->make('site.home.hero', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <?php if($show('about')): ?>
        <?php echo $__env->make('site.home.about', [
            'title' => setting('home.about_title'),
            'text' => setting('home.about_text'),
            'image' => setting_media('home.about_image'),
            'highlights' => [setting('home.about_highlight_1'), setting('home.about_highlight_2')],
            'points' => lines_to_array(setting('home.about_points')),
            'signature' => $show('about_signature'),
        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php endif; ?>

    <?php if($show('banner') || $stats->isNotEmpty()): ?>
        <?php echo $__env->make('site.home.counter', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php endif; ?>

    <?php if($show('areas') && $areas->isNotEmpty()): ?>
        <?php echo $__env->make('site.home.areas', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php endif; ?>

    <?php if($show('booking') && $areas->isNotEmpty()): ?>
        <?php echo $__env->make('site.home.booking', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php endif; ?>

    <?php if($team->isNotEmpty()): ?>
        <?php echo $__env->make('site.partials.team', ['eyebrow' => setting('home.team_eyebrow'), 'title' => setting('home.team_title')], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php endif; ?>

    <?php if($carousel->isNotEmpty()): ?>
        <?php echo $__env->make('site.home.carousel', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php endif; ?>

    <?php if($process->isNotEmpty()): ?>
        <?php echo $__env->make('site.home.process', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php endif; ?>

    <?php if($faqs->isNotEmpty()): ?>
        <?php echo $__env->make('site.partials.faq', ['title' => setting('home.faq_title')], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php endif; ?>

    <?php if($plans->isNotEmpty()): ?>
        <?php echo $__env->make('site.home.pricing', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php endif; ?>

    <?php if($testimonials->isNotEmpty()): ?>
        <?php echo $__env->make('site.partials.testimonials', ['eyebrow' => setting('home.testimonials_eyebrow'), 'title' => setting('home.testimonials_title')], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php endif; ?>

    <?php if($news->isNotEmpty()): ?>
        <?php echo $__env->make('site.home.news', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php endif; ?>

    <?php if($show('map')): ?>
        <?php echo $__env->make('site.home.map', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php endif; ?>

    <?php if($brands->isNotEmpty()): ?>
        <?php echo $__env->make('site.partials.brands', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('site.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/site/home.blade.php ENDPATH**/ ?>