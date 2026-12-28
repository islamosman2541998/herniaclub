<?php $__env->startSection('content'); ?>
<?php echo $__env->make('front.partials.page-hero', [
    'title' => $news->title,
    'crumbs' => [[__('site.news'), lurl().'#news']],
    'meta' => $news->published_at ? '<span>'.icon('calendar').e(ar_date($news->published_at)).'</span>' : '',
], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<article class="section">
    <div class="container">
        <?php if($news->content): ?>
            <div class="prose"><?php echo $news->content; ?></div>
        <?php endif; ?>

        <?php $__currentLoopData = $news->videoList(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $video): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="mt-lg"><?php echo $__env->make('front.partials.video-tile', ['video' => $video, 'wide' => true], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        <?php if(!empty($news->gallery)): ?>
            <div class="mt-lg">
                <?php echo $__env->make('front.partials.gallery', ['images' => $news->gallery, 'alt' => $news->cardTitle()], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>
        <?php endif; ?>

        <footer class="article-footer">
            <span></span>
            <a class="btn btn--outline" href="<?php echo e(lurl()); ?>#news"><?php echo e(__('site.all_news')); ?> <?php echo e(icon(flip_icon('arrow-left'), 'btn__arrow')); ?></a>
        </footer>
    </div>
</article>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('front.layout', ['navCurrent' => 'home', 'bodyClass' => 'news', 'swiper' => !empty($news->gallery)], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\herniaclub\resources\views/front/news.blade.php ENDPATH**/ ?>