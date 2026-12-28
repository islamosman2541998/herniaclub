<?php $__env->startSection('content'); ?>
<?php echo $__env->make('front.partials.page-hero', ['title' => $page->title], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php if($page->content): ?>
<section class="section section--tight">
    <div class="container"><div class="prose"><?php echo $page->content; ?></div></div>
</section>
<?php endif; ?>

<?php if($president): ?>
<section class="section">
    <div class="container">
        <?php echo $__env->make('front.partials.profile', [
            'person' => $president,
            'showBio' => true,
            'actions' => $president->website ? [[__('site.more_short'), $president->website, 'btn--dark', true, 'external-link']] : [],
        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>
</section>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('front.layout', ['navCurrent' => 'management', 'bodyClass' => 'management'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\herniaclub\resources\views/front/pages/management.blade.php ENDPATH**/ ?>