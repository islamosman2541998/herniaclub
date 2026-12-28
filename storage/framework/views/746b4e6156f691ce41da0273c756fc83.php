<?php
  $siteName = tsetting('site_name', 'نادي جدة لجراحة الفتق');
  $headerSocials = \App\Support\SiteData::socials('in_header');
  $showSwitcher = setting('english_enabled', true) && setting('show_language_switcher', true);
  $otherLocale = is_rtl() ? 'en' : 'ar';
?>
<header class="site-header" data-header>
    <div class="container site-header__inner">
        <a class="brand" href="<?php echo e(lurl()); ?>" aria-label="<?php echo e($siteName); ?>">
            <img src="<?php echo e(media(setting('logo'))); ?>" alt="<?php echo e($siteName); ?>" width="150" height="150">
        </a>

        <nav class="main-nav" id="main-nav" aria-label="<?php echo e(__('site.main_menu')); ?>" data-nav>
            <ul class="main-nav__list">
                <?php $__currentLoopData = \App\Support\SiteData::menu('header'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><a href="<?php echo e($item->href()); ?>" <?php if($item->new_tab): ?> target="_blank" rel="noopener" <?php endif; ?> <?php if($item->isCurrent($navCurrent ?? null)): ?> class="is-active" aria-current="page" <?php endif; ?>><?php echo e($item->label); ?></a></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
            <?php echo $__env->make('front.partials.socials', ['links' => $headerSocials, 'class' => 'socials socials--nav'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php if($showSwitcher): ?>
                <a class="lang-switch" href="<?php echo e(switch_locale_url($otherLocale)); ?>" hreflang="<?php echo e($otherLocale); ?>" lang="<?php echo e($otherLocale); ?>"><?php echo e(icon('world')); ?> <?php echo e(__('site.switch_language')); ?></a>
            <?php endif; ?>
        </nav>

        <div class="site-header__aside">
            <?php echo $__env->make('front.partials.socials', ['links' => $headerSocials, 'class' => 'socials socials--header'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php if($showSwitcher): ?>
                <a class="lang-switch" href="<?php echo e(switch_locale_url($otherLocale)); ?>" hreflang="<?php echo e($otherLocale); ?>" lang="<?php echo e($otherLocale); ?>" title="<?php echo e(__('site.switch_language')); ?>"><?php echo e(icon('world')); ?> <?php echo e(__('site.switch_language_short')); ?></a>
            <?php endif; ?>
            <button class="nav-toggle" type="button" aria-controls="main-nav" aria-expanded="false" aria-label="<?php echo e(__('site.open_menu')); ?>" data-nav-toggle>
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
</header>
<div class="nav-backdrop" data-nav-backdrop></div>
<?php /**PATH C:\laragon\www\herniaclub\resources\views/front/partials/header.blade.php ENDPATH**/ ?>