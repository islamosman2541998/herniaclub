<?php $href = $post->url(); ?>
<article class="card post-row reveal">
    <a class="post-row__media<?php echo e($post->featured_image ? '' : ' post-row__media--icon'); ?>" href="<?php echo e($href); ?>" tabindex="-1" aria-hidden="true">
        <img src="<?php echo e(media($post->featured_image ?: setting('topic_icon'))); ?>" alt="" loading="lazy">
    </a>
    <div class="post-row__body">
        <div class="post-row__meta">
            <?php if($author = $post->authorLabel()): ?>
                <span><?php echo e(icon('stethoscope')); ?><?php echo e($author); ?></span>
            <?php endif; ?>
            <?php if($post->published_at): ?>
                <span><?php echo e(icon('calendar')); ?><?php echo e(ar_date($post->published_at)); ?></span>
            <?php endif; ?>
        </div>
        <h2 class="post-row__title"><a class="stretched" href="<?php echo e($href); ?>"><?php echo e($post->title); ?></a></h2>
        <p class="post-row__excerpt"><?php echo e($post->summary(34)); ?></p>
        <span class="link-arrow"><?php echo e(__('site.read_more')); ?> <?php echo e(icon(flip_icon('arrow-left'))); ?></span>
    </div>
</article>
<?php /**PATH C:\laragon\www\herniaclub\resources\views/front/cards/post-row.blade.php ENDPATH**/ ?>