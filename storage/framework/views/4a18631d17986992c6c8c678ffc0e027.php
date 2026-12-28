<?php
  $author = $post->authorLabel();
  $meta = '';
  if ($author) { $meta .= '<span>'.icon('stethoscope').e($author).'</span>'; }
  if ($post->published_at) { $meta .= '<span>'.icon('calendar').e(ar_date($post->published_at)).'</span>'; }
?>


<?php $__env->startSection('content'); ?>
<?php echo $__env->make('front.partials.page-hero', ['title' => $post->title, 'crumbs' => [[\App\Models\Page::titleFor('topics', __('site.all_topics')), \App\Models\Page::urlFor('topics')]], 'meta' => $meta], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<article class="section">
    <div class="container">
        <?php if($post->featured_image): ?>
            <figure class="prose" style="margin-bottom:2rem">
                <img src="<?php echo e(media($post->featured_image)); ?>" alt="<?php echo e($post->title); ?>">
            </figure>
        <?php endif; ?>

        <div class="prose"><?php echo $post->content; ?></div>

        <footer class="article-footer">
            <?php if($author): ?>
                <?php $authorUrl = $post->member?->url(); ?>
                <?php if($authorUrl): ?>
                    <a class="author-chip" href="<?php echo e($authorUrl); ?>">
                <?php else: ?>
                    <span class="author-chip">
                <?php endif; ?>
                    <span class="author-chip__icon"><?php echo e(icon('stethoscope')); ?></span>
                    <span><small><?php echo e(__('site.by')); ?></small><?php echo e($author); ?></span>
                <?php echo $authorUrl ? '</a>' : '</span>'; ?>

            <?php endif; ?>
            <a class="btn btn--outline" href="<?php echo e(\App\Models\Page::urlFor('topics')); ?>"><?php echo e(__('site.all_topics')); ?> <?php echo e(icon(flip_icon('arrow-left'), 'btn__arrow')); ?></a>
        </footer>
    </div>
</article>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('front.layout', ['navCurrent' => 'topics', 'bodyClass' => 'topic'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\herniaclub\resources\views/front/post.blade.php ENDPATH**/ ?>