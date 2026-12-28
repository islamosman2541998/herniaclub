<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>

<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom" xmlns:media="http://search.yahoo.com/mrss/">
<channel>
<title><?php echo e(tsetting('site_name')); ?></title>
<link><?php echo e(lurl()); ?></link>
<description><?php echo e(tsetting('seo_description')); ?></description>
<language><?php echo e(app()->getLocale()); ?></language>
<atom:link href="<?php echo e(url('feed')); ?>" rel="self" type="application/rss+xml"/>
<?php $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<item>
<title><?php echo e($post->title); ?></title>
<link><?php echo e($post->url()); ?></link>
<guid isPermaLink="true"><?php echo e($post->url()); ?></guid>
<?php if($post->published_at): ?><pubDate><?php echo e($post->published_at->toRfc2822String()); ?></pubDate><?php endif; ?>

<description><![CDATA[<?php echo $post->seoDescription(); ?>]]></description>
<?php if($post->featured_image): ?><media:content url="<?php echo e(media($post->featured_image)); ?>" medium="image"/><?php endif; ?>

</item>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</channel>
</rss>
<?php /**PATH C:\laragon\www\herniaclub\resources\views/front/feed.blade.php ENDPATH**/ ?>