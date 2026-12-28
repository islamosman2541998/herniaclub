

<?php $__env->startSection('content'); ?>
<?php echo $__env->make('front.partials.page-hero', ['title' => $member->name, 'crumbs' => array_filter([$membersPage ? [$membersPage->title, $membersPage->url()] : null])], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<section class="section">
    <div class="container">
        <?php echo $__env->make('front.partials.profile', [
            'person' => $member,
            'showBio' => true,
            'actions' => $membersPage ? [[__('site.all_members'), $membersPage->url(), 'btn--outline']] : [],
        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>
</section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('front.layout', ['navCurrent' => 'members', 'bodyClass' => 'member'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\herniaclub\resources\views/front/member.blade.php ENDPATH**/ ?>