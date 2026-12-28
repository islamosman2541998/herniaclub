

<?php $__env->startSection('content'); ?>
<?php echo $__env->make('front.partials.page-hero', ['title' => $page->title], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<section class="section">
    <div class="container home-about__grid">
        <div class="reveal">
            <?php echo $__env->make('front.partials.section-title', ['title' => $page->heading ?: $page->title, 'tone' => 'start'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <div class="home-about__text"><?php echo $page->content; ?></div>
        </div>
        <?php if($page->image): ?>
            <div class="home-about__logo reveal" data-reveal="zoom">
                <img src="<?php echo e(media($page->image)); ?>" alt="<?php echo e(tsetting('site_name')); ?>">
            </div>
        <?php endif; ?>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('front.layout', ['navCurrent' => 'about', 'bodyClass' => 'about'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\herniaclub\resources\views/front/pages/about.blade.php ENDPATH**/ ?>