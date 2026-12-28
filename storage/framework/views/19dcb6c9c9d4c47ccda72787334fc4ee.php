<?php $href = $member->url(); ?>
<article class="card member-card reveal<?php echo e($href ? '' : ' member-card--placeholder'); ?>">
    <div class="member-card__photo">
        <img src="<?php echo e($member->photoUrl()); ?>" alt="<?php echo e($member->name); ?>" loading="lazy">
    </div>
    <div class="card__body">
        <h3 class="member-card__name">
            <?php if($href): ?>
                <a class="stretched" href="<?php echo e($href); ?>"><?php echo e($member->name); ?></a>
            <?php else: ?>
                <?php echo e($member->name); ?>

            <?php endif; ?>
        </h3>
        <?php if($href): ?>
            <span class="btn btn--outline btn--sm"><?php echo e(__('site.more_short')); ?> <?php echo e(icon(flip_icon('arrow-left'), 'btn__arrow')); ?></span>
        <?php endif; ?>
    </div>
</article>
<?php /**PATH C:\laragon\www\herniaclub\resources\views/front/cards/member.blade.php ENDPATH**/ ?>