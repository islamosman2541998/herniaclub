
<div class="video-tile reveal<?php echo e(!empty($wide) ? ' video-tile--wide' : ''); ?>">
    <?php if($video['type'] === 'youtube'): ?>
        <button class="video-tile__play" type="button" data-youtube="<?php echo e($video['src']); ?>" aria-label="<?php echo e(__('site.play_video')); ?>">
            <img src="https://i.ytimg.com/vi/<?php echo e($video['src']); ?>/hqdefault.jpg" alt="" loading="lazy">
            <span><?php echo e(icon('player-play-filled')); ?></span>
        </button>
    <?php else: ?>
        <video src="<?php echo e($video['src']); ?>#t=0.1" controls preload="metadata" playsinline></video>
    <?php endif; ?>
</div>
<?php /**PATH C:\laragon\www\herniaclub\resources\views/front/partials/video-tile.blade.php ENDPATH**/ ?>