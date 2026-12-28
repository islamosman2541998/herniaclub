
<div class="gallery reveal">
    <div class="swiper" data-gallery dir="<?php echo e(is_rtl() ? 'rtl' : 'ltr'); ?>">
        <div class="swiper-wrapper">
            <?php $__currentLoopData = $images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php [$src, $caption] = is_array($image) ? $image : [$image, null]; $src = media($src); ?>
                <div class="swiper-slide">
                    <a class="gallery__item" href="<?php echo e($src); ?>" data-lightbox aria-label="<?php echo e(__('site.view_image', ['n' => $i + 1])); ?>">
                        <img src="<?php echo e($src); ?>" alt="<?php echo e($caption ?: ($alt ?? __('site.image_n', ['n' => ''])).' '.($i + 1)); ?>" loading="lazy">
                    </a>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
    <button class="gallery__nav gallery__nav--prev" type="button" aria-label="<?php echo e(__('site.prev')); ?>"><?php echo e(icon(flip_icon('chevron-right'))); ?></button>
    <button class="gallery__nav gallery__nav--next" type="button" aria-label="<?php echo e(__('site.next')); ?>"><?php echo e(icon(flip_icon('chevron-left'))); ?></button>
    <div class="swiper-pagination"></div>
</div>
<?php /**PATH C:\laragon\www\herniaclub\resources\views/front/partials/gallery.blade.php ENDPATH**/ ?>