<?php
  $seo = $seo ?? [];
  $siteName = tsetting('site_name', 'نادي جدة لجراحة الفتق');
  $pageTitle = trim(strip_tags($seo['title'] ?? ''));
  $fullTitle = $pageTitle === '' ? (tsetting('seo_home_title') ?: $siteName)
      : (!empty($seo['raw_title']) ? $pageTitle : str_replace(['%title%', '%site%'], [$pageTitle, $siteName], tsetting('seo_title_format', '%title% - %site%')));
  $shareTitle = trim(strip_tags($seo['share_title'] ?? '')) ?: ($pageTitle ?: $fullTitle);
  $description = trim($seo['description'] ?? '') ?: tsetting('seo_description');
  $keywords = trim($seo['keywords'] ?? '') ?: tsetting('seo_keywords');
  $image = media($seo['image'] ?? null) ?: media(setting('seo_og_image', setting('logo')));
  $canonical = $seo['canonical'] ?? rtrim(url()->current(), '/').'/';
  $noindex = !empty($seo['noindex']) || !setting('seo_indexing', true);
  $path = trim(preg_replace('#^en(/|$)#', '', rawurldecode(request()->path())), '/');
  $ogLocale = is_rtl() ? 'ar_SA' : 'en_US';
  $twitter = ltrim((string) setting('seo_twitter_handle'), '@');
?>
<title><?php echo e($fullTitle); ?></title>
<?php if($description): ?><meta name="description" content="<?php echo e(\Illuminate\Support\Str::limit($description, 300, '')); ?>"><?php endif; ?>

<?php if($keywords): ?><meta name="keywords" content="<?php echo e($keywords); ?>"><?php endif; ?>

<meta name="robots" content="<?php echo e($noindex ? 'noindex, nofollow' : 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1'); ?>">
<link rel="canonical" href="<?php echo e($canonical); ?>">
<?php if(empty($seo['no_alternates'])): ?>
<link rel="alternate" hreflang="ar" href="<?php echo e(lurl($path, 'ar')); ?>">
<link rel="alternate" hreflang="en" href="<?php echo e(lurl($path, 'en')); ?>">
<link rel="alternate" hreflang="x-default" href="<?php echo e(lurl($path, 'ar')); ?>">
<?php endif; ?>
<meta name="author" content="<?php echo e($seo['author'] ?? $siteName); ?>">
<meta name="theme-color" content="<?php echo e(setting('theme_color', '#e3161e')); ?>">
<link rel="icon" href="<?php echo e(media(setting('favicon'))); ?>" sizes="192x192">
<link rel="apple-touch-icon" href="<?php echo e(media(setting('favicon'))); ?>">
<link rel="manifest" href="<?php echo e(url('site.webmanifest')); ?>">
<link rel="alternate" type="application/rss+xml" title="<?php echo e($siteName); ?>" href="<?php echo e(url('feed')); ?>">

<meta property="og:site_name" content="<?php echo e($siteName); ?>">
<meta property="og:locale" content="<?php echo e($ogLocale); ?>">
<meta property="og:locale:alternate" content="<?php echo e(is_rtl() ? 'en_US' : 'ar_SA'); ?>">
<meta property="og:type" content="<?php echo e($seo['type'] ?? 'website'); ?>">
<meta property="og:title" content="<?php echo e($shareTitle); ?>">
<?php if($description): ?><meta property="og:description" content="<?php echo e(\Illuminate\Support\Str::limit($description, 300, '')); ?>"><?php endif; ?>

<meta property="og:url" content="<?php echo e($canonical); ?>">
<meta property="og:image" content="<?php echo e($image); ?>">
<meta property="og:image:secure_url" content="<?php echo e(str_replace('http://', 'https://', $image)); ?>">
<meta property="og:image:alt" content="<?php echo e($pageTitle ?: $siteName); ?>">
<?php if($size = \App\Support\Seo::imageSize($seo['image'] ?? setting('seo_og_image', setting('logo')))): ?>
<meta property="og:image:width" content="<?php echo e($size[0]); ?>">
<meta property="og:image:height" content="<?php echo e($size[1]); ?>">
<?php endif; ?>
<?php if(($seo['type'] ?? '') === 'article'): ?>
<?php if(!empty($seo['published'])): ?><meta property="article:published_time" content="<?php echo e($seo['published']); ?>"><?php endif; ?>

<?php if(!empty($seo['modified'])): ?><meta property="article:modified_time" content="<?php echo e($seo['modified']); ?>"><?php endif; ?>

<?php if(!empty($seo['section'])): ?><meta property="article:section" content="<?php echo e($seo['section']); ?>"><?php endif; ?>

<?php if($fb = setting('social_facebook_url')): ?><meta property="article:publisher" content="<?php echo e($fb); ?>"><?php endif; ?>
<?php endif; ?>
<?php if($appId = setting('seo_facebook_app_id')): ?><meta property="fb:app_id" content="<?php echo e($appId); ?>"><?php endif; ?>

<meta name="twitter:card" content="summary_large_image">
<?php if($twitter): ?><meta name="twitter:site" content="<?php echo e('@'.$twitter); ?>"><?php endif; ?>

<meta name="twitter:title" content="<?php echo e($shareTitle); ?>">
<?php if($description): ?><meta name="twitter:description" content="<?php echo e(\Illuminate\Support\Str::limit($description, 200, '')); ?>"><?php endif; ?>

<meta name="twitter:image" content="<?php echo e($image); ?>">

<?php $__currentLoopData = ['google' => 'google-site-verification', 'bing' => 'msvalidate.01', 'yandex' => 'yandex-verification', 'pinterest' => 'p:domain_verify', 'facebook' => 'facebook-domain-verification']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<?php if($code = setting('verify_'.$key)): ?><meta name="<?php echo e($name); ?>" content="<?php echo e($code); ?>"><?php endif; ?>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

<script type="application/ld+json"><?php echo \App\Support\Seo::jsonLd($seo, $fullTitle, $description, $image, $canonical); ?></script>
<?php /**PATH C:\laragon\www\herniaclub\resources\views/front/partials/seo.blade.php ENDPATH**/ ?>