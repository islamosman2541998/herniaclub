<?php $__env->startSection('content'); ?>
<?php echo $__env->make('front.partials.page-hero', ['title' => $page->title], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<section class="section">
    <div class="container">
        <?php if($page->content): ?><div class="prose mb-lg"><?php echo $page->content; ?></div><?php endif; ?>
        <div class="grid grid--3">
            <?php $__empty_1 = true; $__currentLoopData = $topics; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $topic): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php echo $__env->make('front.cards.topic', ['topic' => $topic], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="empty-state"><?php echo e(__('site.no_items')); ?></p>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('front.layout', ['navCurrent' => 'topics', 'bodyClass' => 'topics'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\herniaclub\resources\views/front/pages/topics.blade.php ENDPATH**/ ?>