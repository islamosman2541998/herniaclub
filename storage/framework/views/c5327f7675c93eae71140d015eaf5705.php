<?php
  $navCurrent = $navCurrent ?? null;
  $siteName = tsetting('site_name', 'نادي جدة لجراحة الفتق');
  $siteJs = ['t' => ['openMenu' => __('site.open_menu'), 'closeMenu' => __('site.close_menu'), 'close' => __('site.close'), 'failed' => __('site.send_failed')]];
?>
<!DOCTYPE html>
<html lang="<?php echo e(app()->getLocale()); ?>" dir="<?php echo e(is_rtl() ? 'rtl' : 'ltr'); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php echo $__env->make('front.partials.seo', ['seo' => $seo ?? []], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <link rel="preconnect" href="https://fonts.cdnfonts.com" crossorigin>
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.61.0/dist/tabler-icons.min.css">
    <?php if(!empty($swiper)): ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <?php endif; ?>
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/fonts.css')); ?>?v=<?php echo e(config('app.asset_version')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/app.css')); ?>?v=<?php echo e(config('app.asset_version')); ?>">
    <?php echo $__env->make('front.partials.tracking-head', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</head>
<?php
    $animOn = (bool) setting('anim_enabled', true);
    $animStyle = in_array(setting('anim_style', 'rise'), ['rise', 'fade', 'zoom', 'slide', 'flip'], true) ? setting('anim_style', 'rise') : 'rise';
    $bodyClasses = collect([
        'page-'.($bodyClass ?? 'inner'),
        $animOn ? 'anim-on anim-'.$animStyle : null,
        $animOn && setting('anim_image_reveal', true) ? 'fx-images' : null,
        setting('anim_card_effects', true) ? 'fx-cards' : null,
    ])->filter()->implode(' ');
?>
<body class="<?php echo e($bodyClasses); ?>" <?php if($animOn): ?> style="--anim-speed: <?php echo e(max(200, min(2500, (int) setting('anim_speed', 800)))); ?>ms" data-anim-stagger="<?php echo e(max(0, min(500, (int) setting('anim_stagger', 110)))); ?>" <?php endif; ?>>
<?php if($animOn): ?>
<script>
if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches && !(<?php echo e(setting('anim_mobile', true) ? 'false' : 'true'); ?> && window.matchMedia('(max-width: 640px)').matches)) document.body.classList.add('anim-js');
</script>
<?php endif; ?>
<?php echo $__env->make('front.partials.tracking-body', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php echo $__env->make('front.partials.loader', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<a class="skip-link" href="#main"><?php echo e(__('site.skip')); ?></a>
<?php echo $__env->make('front.partials.header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<main id="main">
    <?php echo $__env->yieldContent('content'); ?>
</main>
<?php echo $__env->make('front.partials.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<button class="to-top" type="button" aria-label="<?php echo e(__('site.to_top')); ?>" data-to-top><?php echo e(icon('arrow-up')); ?></button>

<script>window.Site = <?php echo json_encode($siteJs, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;</script>
<?php if(!empty($swiper)): ?>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js" defer></script>
<?php endif; ?>
<script src="<?php echo e(asset('assets/js/app.js')); ?>?v=<?php echo e(config('app.asset_version')); ?>" defer></script>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\laragon\www\herniaclub\resources\views/front/layout.blade.php ENDPATH**/ ?>