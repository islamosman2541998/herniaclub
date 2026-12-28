<?php $__env->startSection('content'); ?>
<?php echo $__env->make('front.partials.page-hero', ['title' => $page->title], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<section class="section">
    <div class="container">
        <?php if($page->image): ?>
            <figure class="prose" style="margin-bottom:2rem"><img src="<?php echo e(media($page->image)); ?>" alt="<?php echo e($page->title); ?>"></figure>
        <?php endif; ?>
        <div class="prose"><?php echo $page->content; ?></div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('front.layout', ['navCurrent' => $page->template === 'default' ? $page->slug : $page->template, 'bodyClass' => $page->template], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\herniaclub\resources\views/front/pages/default.blade.php ENDPATH**/ ?>