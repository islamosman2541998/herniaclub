
<?php
    $heroImage = media(setting('page_hero_image'));
    [$r, $g, $b] = sscanf(ltrim((string) setting('page_hero_overlay', '#1c1f24'), '#'), '%02x%02x%02x') + [28, 31, 36];
    $alpha = max(0, min(100, (int) setting('page_hero_opacity', 75))) / 100;
?>
<section class="page-hero<?php echo e($heroImage ? ' page-hero--image' : ''); ?>"
    style="--hero-rgb: <?php echo e((int) $r); ?>, <?php echo e((int) $g); ?>, <?php echo e((int) $b); ?>; --hero-alpha: <?php echo e($alpha); ?>;<?php if($heroImage): ?> --hero-img: url('<?php echo e($heroImage); ?>');<?php endif; ?>">
    <div class="container">
        <nav class="breadcrumb" aria-label="<?php echo e(__('site.breadcrumb')); ?>">
            <ol>
                <li><a href="<?php echo e(lurl()); ?>"><?php echo e(icon('home')); ?> <?php echo e(__('site.home')); ?></a></li>
                <?php $__currentLoopData = $crumbs ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label, $href]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><a href="<?php echo e($href); ?>"><?php echo e($label); ?></a></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <li aria-current="page"><?php echo e($title); ?></li>
            </ol>
        </nav>
        <h1 class="page-hero__title"><?php echo e($title); ?></h1>
        <?php if(!empty($meta)): ?>
            <div class="page-hero__meta"><?php echo $meta; ?></div>
        <?php endif; ?>
    </div>
</section>
<?php /**PATH C:\laragon\www\herniaclub\resources\views/front/partials/page-hero.blade.php ENDPATH**/ ?>