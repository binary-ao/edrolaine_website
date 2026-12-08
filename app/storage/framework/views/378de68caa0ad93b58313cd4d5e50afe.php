
<?php if($paginator->hasPages()): ?>
    <nav class="ed-pagination" aria-label="Paginação">
        <?php if($paginator->onFirstPage()): ?>
            <span class="ed-pagination__item is-disabled" aria-hidden="true"><i class="fa-light fa-angle-left"></i></span>
        <?php else: ?>
            <a href="<?php echo e($paginator->previousPageUrl()); ?>" class="ed-pagination__item" rel="prev" aria-label="Página anterior"><i class="fa-light fa-angle-left" aria-hidden="true"></i></a>
        <?php endif; ?>

        <?php $__currentLoopData = $elements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $element): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if(is_string($element)): ?>
                <span class="ed-pagination__item is-disabled"><?php echo e($element); ?></span>
            <?php endif; ?>
            <?php if(is_array($element)): ?>
                <?php $__currentLoopData = $element; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($page == $paginator->currentPage()): ?>
                        <span class="ed-pagination__item is-active" aria-current="page"><?php echo e($page); ?></span>
                    <?php else: ?>
                        <a href="<?php echo e($url); ?>" class="ed-pagination__item" aria-label="Página <?php echo e($page); ?>"><?php echo e($page); ?></a>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        <?php if($paginator->hasMorePages()): ?>
            <a href="<?php echo e($paginator->nextPageUrl()); ?>" class="ed-pagination__item" rel="next" aria-label="Página seguinte"><i class="fa-light fa-angle-right" aria-hidden="true"></i></a>
        <?php else: ?>
            <span class="ed-pagination__item is-disabled" aria-hidden="true"><i class="fa-light fa-angle-right"></i></span>
        <?php endif; ?>
    </nav>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/site/partials/pagination.blade.php ENDPATH**/ ?>