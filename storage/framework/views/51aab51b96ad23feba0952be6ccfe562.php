<?php
    $siteName = tsetting('site_name', 'نادي جدة لجراحة الفتق');
    $contactSlug = \App\Support\SiteData::pageSlugs()['contact'] ?? null;
    $phone = setting('contact_phone');
    $email = setting('contact_email');
    $city = tsetting('address_city');
    // only this language's own text: an empty one falls back to the translated default, not to Arabic
    $own = fn ($key) => trim((string) ((array) setting($key, []))[app()->getLocale()] ?? '');
    $about = $own('footer_about') ?: tsetting('site_tagline');
    $linksTitle = $own('footer_links_title') ?: __('site.quick_links');
    $links = \App\Support\SiteData::menu('footer');
    $topicsCount = max(1, min(8, (int) setting('footer_topics_count', 4)));
    $topics = setting('footer_topics_enabled', true)
        ? \App\Support\SiteCache::remember('site.footer_topics', fn () => \App\Models\Post::published()->orderByDesc('published_at')->take(8)->get(['id', 'title', 'slug', 'published_at']))->take($topicsCount)
        : collect();
    $showContact = setting('footer_contact_enabled', true) && ($phone || $email || $city);
    $ctaUrl = trim((string) setting('footer_cta_url'));
    $ctaHref = $ctaUrl === '' ? ($contactSlug ? lurl($contactSlug) : null)
        : (preg_match('#^(https?:|mailto:|tel:|\#)#', $ctaUrl) ? $ctaUrl : lurl(ltrim($ctaUrl, '/')));
    $showCta = setting('footer_cta_enabled', true) && tsetting('footer_cta_title');
    $arrow = flip_icon('chevron-left');
?>
<footer class="site-footer<?php echo e(setting('footer_watermark', true) ? ' site-footer--mark' : ''); ?>">
    <?php if($showCta): ?>
        <div class="container">
            <div class="footer-cta reveal">
                <div class="footer-cta__text">
                    <h2 class="footer-cta__title"><?php echo e(tsetting('footer_cta_title')); ?></h2>
                    <?php if($ctaText = tsetting('footer_cta_text')): ?><p><?php echo e($ctaText); ?></p><?php endif; ?>
                </div>
                <div class="footer-cta__actions">
                    <?php if($ctaHref && ($ctaButton = tsetting('footer_cta_button'))): ?>
                        <a class="btn btn--white" href="<?php echo e($ctaHref); ?>"><?php echo e($ctaButton); ?> <?php echo e(icon(flip_icon('arrow-left'), 'btn__arrow')); ?></a>
                    <?php endif; ?>
                    <?php if($phone && setting('footer_cta_phone', true)): ?>
                        <a class="btn btn--light" href="tel:<?php echo e(preg_replace('/[^0-9+]/', '', $phone)); ?>" dir="ltr"><?php echo e(icon('phone')); ?> <?php echo e($phone); ?></a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <div class="container site-footer__grid">
        <div class="site-footer__col site-footer__col--brand">
            <a class="site-footer__brand" href="<?php echo e(lurl()); ?>" aria-label="<?php echo e($siteName); ?>">
                <img src="<?php echo e(media(setting('footer_logo', setting('logo')))); ?>" alt="<?php echo e($siteName); ?>" width="150" height="150" loading="lazy">
            </a>
            <?php if($about): ?><p class="site-footer__about"><?php echo e($about); ?></p><?php endif; ?>
            <?php echo $__env->make('front.partials.socials', ['links' => \App\Support\SiteData::socials('in_footer'), 'class' => 'socials socials--footer'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>

        <?php if($links->isNotEmpty()): ?>
            <nav class="site-footer__col" aria-label="<?php echo e($linksTitle); ?>">
                <h3 class="site-footer__heading"><?php echo e($linksTitle); ?></h3>
                <ul class="site-footer__links">
                    <?php $__currentLoopData = $links; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><a href="<?php echo e($item->href()); ?>" <?php if($item->new_tab): ?> target="_blank" rel="noopener" <?php endif; ?>><?php echo e(icon($arrow)); ?><span><?php echo e($item->label); ?></span></a></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </nav>
        <?php endif; ?>

        <?php if($topics->isNotEmpty()): ?>
            <div class="site-footer__col">
                <h3 class="site-footer__heading"><?php echo e($own('footer_topics_title') ?: __('site.latest_topics')); ?></h3>
                <ul class="site-footer__links site-footer__links--topics">
                    <?php $__currentLoopData = $topics; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $topic): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><a href="<?php echo e($topic->url()); ?>"><?php echo e(icon($arrow)); ?><span><?php echo e($topic->title); ?></span></a></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if($showContact): ?>
            <div class="site-footer__col">
                <h3 class="site-footer__heading"><?php echo e($own('footer_contact_title') ?: __('site.contact_us')); ?></h3>
                <ul class="site-footer__contact">
                    <?php if($phone): ?>
                        <li><span class="site-footer__icon"><?php echo e(icon('phone')); ?></span><a href="tel:<?php echo e(preg_replace('/[^0-9+]/', '', $phone)); ?>" dir="ltr"><?php echo e($phone); ?></a></li>
                    <?php endif; ?>
                    <?php if($email): ?>
                        <li><span class="site-footer__icon"><?php echo e(icon('mail')); ?></span><a href="mailto:<?php echo e($email); ?>" dir="ltr"><?php echo e($email); ?></a></li>
                    <?php endif; ?>
                    <?php if($city): ?>
                        <li><span class="site-footer__icon"><?php echo e(icon('map-pin')); ?></span><span><?php echo e($city); ?><?php echo e(app()->getLocale() === 'ar' ? '، ' : ', '); ?><?php echo e(__('site.country')); ?></span></li>
                    <?php endif; ?>
                </ul>
            </div>
        <?php endif; ?>
    </div>

    <div class="site-footer__bottom">
        <div class="container">
            <p><?php echo e(tsetting('copyright')); ?> &copy; <?php echo e(date('Y')); ?></p>
            <div class="site-footer__legal">
                <?php if($privacy = \App\Support\SiteData::pages()->firstWhere('slug', 'privacy-policy')): ?>
                    <a href="<?php echo e($privacy->url()); ?>"><?php echo e($privacy->title); ?></a>
                <?php endif; ?>
                <?php if($contactSlug): ?>
                    <a href="<?php echo e(lurl($contactSlug)); ?>"><?php echo e(__('site.contact_us')); ?></a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</footer>
<?php /**PATH C:\laragon\www\herniaclub\resources\views/front/partials/footer.blade.php ENDPATH**/ ?>