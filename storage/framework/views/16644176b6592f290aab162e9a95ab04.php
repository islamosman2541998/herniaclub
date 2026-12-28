<?php $href = $item->url(); ?>
<article class="card reveal">
    <a class="card__media" href="<?php echo e($href); ?>" tabindex="-1" aria-hidden="true">
        <img src="<?php echo e($item->cardImage()); ?>" alt="" loading="lazy">
    </a>
    <div class="card__body">
        <?php if($item->published_at): ?>
            <span class="card__meta"><?php echo e(icon('calendar')); ?><?php echo e(ar_date($item->published_at)); ?></span>
        <?php endif; ?>
        <h3 class="card__title"><a class="stretched" href="<?php echo e($href); ?>"><?php echo e($item->cardTitle()); ?></a></h3>
        <div class="card__footer">
            <span class="btn btn--outline btn--sm"><?php echo e(__('site.more')); ?> <?php echo e(icon(flip_icon('arrow-left'), 'btn__arrow')); ?></span>
        </div>
    </div>
</article>
<?php /**PATH C:\laragon\www\herniaclub\resources\views/front/cards/news.blade.php ENDPATH**/ ?>