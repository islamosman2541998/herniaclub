

<?php $__env->startSection('content'); ?>
<?php echo $__env->make('front.partials.page-hero', ['title' => $page->title], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<section class="section">
    <div class="container">
        <?php if($page->content && $posts->currentPage() === 1): ?><div class="prose mb-lg"><?php echo $page->content; ?></div><?php endif; ?>
        <div class="blog-list">
            <?php $__empty_1 = true; $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php echo $__env->make('front.cards.post-row', ['post' => $post], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="empty-state"><?php echo e(__('site.no_items')); ?></p>
            <?php endif; ?>
        </div>

        <?php if($posts->lastPage() > 1): ?>
            <?php $pageUrl = fn ($n) => $n > 1 ? lurl($page->slug.'/page/'.$n) : $page->url(); ?>
            <nav class="pagination" aria-label="<?php echo e(__('site.pages')); ?>">
                <?php if(! $posts->onFirstPage()): ?>
                    <a class="pagination__arrow" href="<?php echo e($pageUrl($posts->currentPage() - 1)); ?>" aria-label="<?php echo e(__('site.prev')); ?>" rel="prev"><?php echo e(icon(flip_icon('chevron-right'))); ?></a>
                <?php endif; ?>
                <?php for($i = 1; $i <= $posts->lastPage(); $i++): ?>
                    <a href="<?php echo e($pageUrl($i)); ?>" <?php if($i === $posts->currentPage()): ?> class="is-active" aria-current="page" <?php endif; ?>><?php echo e($i); ?></a>
                <?php endfor; ?>
                <?php if($posts->hasMorePages()): ?>
                    <a class="pagination__arrow" href="<?php echo e($pageUrl($posts->currentPage() + 1)); ?>" aria-label="<?php echo e(__('site.next')); ?>" rel="next"><?php echo e(icon(flip_icon('chevron-left'))); ?></a>
                <?php endif; ?>
            </nav>
        <?php endif; ?>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('front.layout', ['navCurrent' => 'activities', 'bodyClass' => 'activities'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\herniaclub\resources\views/front/pages/activities.blade.php ENDPATH**/ ?>