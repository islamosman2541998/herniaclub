<?php ($u = fn ($url) => preg_replace_callback('/[^\x21-\x7E]+/u', fn ($m) => rawurlencode($m[0]), $url)); ?>
<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>

<?php echo '<?xml-stylesheet type="text/xsl" href="'.asset('sitemap.xsl').'"?>'; ?>

<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">
<?php $__currentLoopData = $entries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<?php $__currentLoopData = $english ? ['ar', 'en'] : ['ar']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lang): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<url>
<loc><?php echo e($u(lurl($e['path'], $lang))); ?></loc>
<?php if(!empty($e['date'])): ?><lastmod><?php echo e(\Illuminate\Support\Carbon::parse($e['date'])->toAtomString()); ?></lastmod><?php endif; ?>

<changefreq><?php echo e($e['freq']); ?></changefreq>
<priority><?php echo e($lang === 'ar' ? $e['priority'] : number_format(max(0.1, $e['priority'] - 0.2), 1)); ?></priority>
<?php if($english): ?>
<xhtml:link rel="alternate" hreflang="ar" href="<?php echo e($u(lurl($e['path'], 'ar'))); ?>"/>
<xhtml:link rel="alternate" hreflang="en" href="<?php echo e($u(lurl($e['path'], 'en'))); ?>"/>
<xhtml:link rel="alternate" hreflang="x-default" href="<?php echo e($u(lurl($e['path'], 'ar'))); ?>"/>
<?php endif; ?>
<?php if(!empty($e['image']) && $lang === 'ar'): ?>
<image:image><image:loc><?php echo e($u(media($e['image']))); ?></image:loc></image:image>
<?php endif; ?>
</url>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</urlset>
<?php /**PATH C:\laragon\www\herniaclub\resources\views/front/sitemap.blade.php ENDPATH**/ ?>