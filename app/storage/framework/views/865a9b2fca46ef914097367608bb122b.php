
<?php
    $sidebarServices = \App\Models\Service::published()->ordered()->get(['id', 'title', 'slug', 'category_id']);
    $sidebarCategories = \App\Models\ServiceCategory::query()->where('is_published', true)
        ->whereHas('services', fn ($q) => $q->published())->ordered()->get(['id', 'name', 'slug']);
?>
<aside class="trucker__blog-details-right-site trucker__main-sitebar" aria-label="Barra lateral">
    <div class="trucker__search-field wow img-custom-anim-top">
        <form action="<?php echo e(route('search')); ?>" method="get" role="search">
            <label for="sidebar-search" class="visually-hidden">Pesquisar no site</label>
            <input type="text" id="sidebar-search" name="q" placeholder="Pesquisar" minlength="2" maxlength="80" required>
            <button type="submit" aria-label="Pesquisar"><?php echo $__env->make('site.svg.search', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></button>
        </form>
    </div>

    <?php if(! empty($communication)): ?>
        <?php
            $sidebarComm = ['news' => [route('news.index'), 'Notícias'], 'gallery' => [route('gallery.index'), 'Galeria'], 'contact' => [route('contact'), 'Contactos']];
            $sidebarNews = $communication === 'news'
                ? \App\Models\NewsPost::published()->when($currentNews ?? null, fn ($q, $id) => $q->whereKeyNot($id))->latestFirst()->take(4)->get(['id', 'title', 'slug', 'published_at'])
                : collect();
        ?>
        <nav class="trucker__category-wrapper wow img-custom-anim-left" aria-label="Comunicação">
            <h2 class="trucker__blog-details-under-line-title trucker__fs-24 trucker__fw-700 trucker__deep-sea-blue">Comunicação</h2>
            <?php $__currentLoopData = $sidebarComm; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => [$url, $label]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e($url); ?>" class="trucker__category-text trucker__fs-17 trucker__fw-700 trucker__black <?php echo e($communication === $key ? 'is-active' : ''); ?>" <?php if($communication === $key): ?> aria-current="true" <?php endif; ?>><?php echo e($label); ?><i class="fa-light fa-angle-right" aria-hidden="true"></i></a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </nav>
        <?php if($sidebarNews->isNotEmpty()): ?>
            <nav class="trucker__category-wrapper wow img-custom-anim-left" aria-label="Notícias recentes">
                <h2 class="trucker__blog-details-under-line-title trucker__fs-24 trucker__fw-700 trucker__deep-sea-blue">Notícias recentes</h2>
                <?php $__currentLoopData = $sidebarNews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e($item->url()); ?>" class="trucker__category-text trucker__fs-17 trucker__fw-700 trucker__black ed-sidebar-post">
                        <span><?php echo e($item->title); ?><small class="ed-sidebar-post__date trucker__gray"><?php echo e($item->dateLabel()); ?></small></span><i class="fa-light fa-angle-right" aria-hidden="true"></i>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </nav>
        <?php endif; ?>
    <?php endif; ?>

    <?php if(! empty($projectCategories) && $projectCategories->count() > 1): ?>
        <nav class="trucker__category-wrapper wow img-custom-anim-left" aria-label="Categorias de projectos">
            <h2 class="trucker__blog-details-under-line-title trucker__fs-24 trucker__fw-700 trucker__deep-sea-blue">Categorias</h2>
            <a href="<?php echo e(route('projects.index')); ?>" class="trucker__category-text trucker__fs-17 trucker__fw-700 trucker__black <?php echo e(empty($currentCategory) ? 'is-active' : ''); ?>" <?php if(empty($currentCategory)): ?> aria-current="true" <?php endif; ?>>Todos os projectos<i class="fa-light fa-angle-right" aria-hidden="true"></i></a>
            <?php $__currentLoopData = $projectCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php ($active = ($currentCategory ?? null)?->id === $category->id); ?>
                <a href="<?php echo e(route('projects.index', ['categoria' => $category->slug])); ?>" class="trucker__category-text trucker__fs-17 trucker__fw-700 trucker__black <?php echo e($active ? 'is-active' : ''); ?>" <?php if($active): ?> aria-current="true" <?php endif; ?>><?php echo e($category->name); ?><i class="fa-light fa-angle-right" aria-hidden="true"></i></a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </nav>
    <?php endif; ?>

    <?php if($sidebarServices->isNotEmpty()): ?>
        <nav class="trucker__category-wrapper wow img-custom-anim-left" aria-label="Serviços">
            <h2 class="trucker__blog-details-under-line-title trucker__fs-24 trucker__fw-700 trucker__deep-sea-blue">Serviços</h2>
            <?php $__currentLoopData = $sidebarServices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('services.show', $item->slug)); ?>"
                   class="trucker__category-text trucker__fs-17 trucker__fw-700 trucker__black <?php echo e(($current ?? null) === $item->slug ? 'is-active' : ''); ?>"
                   <?php if(($current ?? null) === $item->slug): ?> aria-current="page" <?php endif; ?>><?php echo e($item->title); ?><i class="fa-light fa-angle-right" aria-hidden="true"></i></a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </nav>
    <?php endif; ?>

    <div class="trucker__sitebar-banner ed-sitebar-cta wow img-custom-anim-right">
        <span class="ed-sitebar-cta__icon" aria-hidden="true"><i class="fa-light fa-file-signature"></i></span>
        <h2 class="trucker__fs-24 trucker__fw-700 trucker__white">Precisa de uma proposta?</h2>
        <p>Descreva a necessidade da sua instituição e enviamos uma proposta adaptada.</p>
        <a href="<?php echo e(route('quotation', array_filter(['servico' => $ctaService ?? null]))); ?>" class="trucker__btn-style-1">Solicitar proposta <i class="fa-light fa-arrow-up-right" aria-hidden="true"></i></a>
        <?php if(setting('contact.phone')): ?>
            <a href="tel:<?php echo e(phone_href(setting('contact.phone'))); ?>" class="ed-sitebar-cta__phone"><i class="fa-light fa-phone-volume" aria-hidden="true"></i> <?php echo e(setting('contact.phone')); ?></a>
        <?php endif; ?>
    </div>

    <?php if($sidebarCategories->isNotEmpty()): ?>
        <div class="trucker__sitebar-tags-wrapper">
            <h2 class="trucker__blog-details-under-line-title trucker__fs-24 trucker__fw-700 trucker__deep-sea-blue">Áreas de actuação</h2>
            <div class="trucker__sitebar-tag-inner">
                <?php $__currentLoopData = $sidebarCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php ($first = $sidebarServices->firstWhere('category_id', $category->id)); ?>
                    <a href="<?php echo e($first ? route('services.show', $first->slug) : route('services.index')); ?>" class="trucker__fs-15 trucker__fw-500 trucker__black"><?php echo e($category->name); ?></a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    <?php endif; ?>
</aside>
<?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/site/partials/sidebar.blade.php ENDPATH**/ ?>