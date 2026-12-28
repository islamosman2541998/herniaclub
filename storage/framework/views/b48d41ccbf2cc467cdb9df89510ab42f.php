
<div class="profile">
    <div class="profile-card reveal" data-reveal="start">
        <div class="profile-card__photo">
            <img src="<?php echo e($person->photoUrl()); ?>" alt="<?php echo e($person->name); ?>">
        </div>
        <?php echo $__env->make('front.partials.socials', ['links' => $person->socialLinks(), 'class' => 'socials socials--dark'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>

    <div class="profile__info reveal" data-reveal="end">
        <h2 class="profile__name">
            <?php if($person->website): ?>
                <a href="<?php echo e($person->website); ?>" target="_blank" rel="noopener"><?php echo e($person->name); ?></a>
            <?php else: ?>
                <?php echo e($person->name); ?>

            <?php endif; ?>
        </h2>
        <?php if($person->role): ?>
            <p class="profile__role"><?php echo e($person->role); ?></p>
        <?php endif; ?>
        <div class="profile__divider"></div>
        <?php if(!empty($showBio) && $person->bio): ?>
            <div class="profile__bio"><?php echo $person->bio; ?></div>
        <?php endif; ?>
        <?php if(!empty($actions)): ?>
            <div class="profile__actions">
                <?php $__currentLoopData = $actions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a class="btn <?php echo e($a[2] ?? 'btn--dark'); ?>" href="<?php echo e($a[1]); ?>" <?php if(!empty($a[3])): ?> target="_blank" rel="noopener" <?php endif; ?>>
                        <?php echo e($a[0]); ?> <?php echo e(icon(!empty($a[4]) ? $a[4] : flip_icon('arrow-left'), 'btn__arrow')); ?>

                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php /**PATH C:\laragon\www\herniaclub\resources\views/front/partials/profile.blade.php ENDPATH**/ ?>