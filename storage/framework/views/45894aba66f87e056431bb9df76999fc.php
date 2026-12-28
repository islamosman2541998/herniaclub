<?php $__env->startSection('content'); ?>
<?php echo $__env->make('front.partials.page-hero', ['title' => $page->title], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php if($president): ?>
<section class="section">
    <div class="container">
        <?php echo $__env->make('front.partials.profile', [
            'person' => $president,
            'showBio' => false,
            'actions' => $president->website ? [[__('site.more_short'), $president->website, 'btn--dark', true, 'external-link']] : [],
        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>
</section>
<?php endif; ?>

<section class="section section--soft">
    <div class="container">
        <?php echo $__env->make('front.partials.section-title', ['title' => $page->heading ?: $page->title], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php if($page->content): ?><div class="prose mb-lg"><?php echo $page->content; ?></div><?php endif; ?>
        <div class="grid grid--4">
            <?php $__currentLoopData = $members; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php echo $__env->make('front.cards.member', ['member' => $member], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('front.layout', ['navCurrent' => 'members', 'bodyClass' => 'members'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\herniaclub\resources\views/front/pages/members.blade.php ENDPATH**/ ?>