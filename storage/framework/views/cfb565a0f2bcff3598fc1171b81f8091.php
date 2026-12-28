<?php $href = $topic->url(); ?>
<article class="card topic-card reveal">
    <div class="topic-card__icon">
        <img src="<?php echo e(media(setting('topic_icon'))); ?>" alt="" width="70" height="70" loading="lazy">
    </div>
    <h3 class="topic-card__title"><a class="stretched" href="<?php echo e($href); ?>"><?php echo e($topic->title); ?></a></h3>
    <?php if($author = $topic->authorLabel()): ?>
        <span class="topic-card__author"><?php echo e(icon('stethoscope')); ?><?php echo e($author); ?></span>
    <?php endif; ?>
    <span class="link-arrow"><?php echo e(__('site.read_topic')); ?> <?php echo e(icon(flip_icon('arrow-left'))); ?></span>
</article>
<?php /**PATH C:\laragon\www\herniaclub\resources\views/front/cards/topic.blade.php ENDPATH**/ ?>