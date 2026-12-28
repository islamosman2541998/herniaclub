

<?php $__env->startSection('content'); ?>
<?php $__currentLoopData = $sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php switch($section):
        case ('hero'): ?>
            <?php if($slides->isNotEmpty()): ?>
            <?php
                $heroMulti = $slides->count() > 1;
                $heroFlag = fn ($key) => (bool) setting('home_hero_'.$key, true);
                $heroClasses = collect([
                    'home-hero',
                    $heroMulti ? 'home-hero--slider' : null,
                    $heroFlag('zoom') ? null : 'home-hero--no-zoom',
                    $heroFlag('text_animation') ? null : 'home-hero--no-anim',
                    $heroFlag('title_line') ? null : 'home-hero--no-title-line',
                    $heroFlag('bottom_line') ? null : 'home-hero--no-bottom-line',
                ])->filter()->implode(' ');
                $heroVars = sprintf('--hero-h: %dvh; --hero-h-m: %dpx; --hero-title: %dpx;',
                    max(40, min(100, (int) setting('home_hero_height', 82))),
                    max(360, min(900, (int) setting('home_hero_height_mobile', 560))),
                    max(28, min(90, (int) setting('home_hero_title_size', 58))));
            ?>
            <section class="<?php echo e($heroClasses); ?>" style="<?php echo e($heroVars); ?>" aria-label="<?php echo e(tsetting('site_name')); ?>">
                <div class="swiper home-hero__swiper"
                    <?php if($heroMulti): ?>
                        data-hero
                        data-autoplay="<?php echo e($heroFlag('autoplay') ? max(3, (int) setting('home_hero_interval', 7)) * 1000 : 0); ?>"
                        data-effect="<?php echo e(setting('home_hero_effect', 'fade') === 'slide' ? 'slide' : 'fade'); ?>"
                        data-speed="<?php echo e(max(200, min(3000, (int) setting('home_hero_speed', 1100)))); ?>"
                        data-pause="<?php echo e($heroFlag('pause_hover') ? 1 : 0); ?>"
                        data-loop="<?php echo e($heroFlag('loop') ? 1 : 0); ?>"
                    <?php endif; ?>>
                    <div class="swiper-wrapper">
                        <?php $__currentLoopData = $slides; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $slide): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="swiper-slide home-hero__slide <?php echo e($slide->classes()); ?>" style="<?php echo e($slide->styleVars()); ?>">
                                <picture>
                                    <?php if($slide->image_mobile): ?><source media="(max-width: 640px)" srcset="<?php echo e(media($slide->image_mobile)); ?>"><?php endif; ?>
                                    <img class="home-hero__img" src="<?php echo e(media($slide->image)); ?>" alt="" style="object-position: <?php echo e($slide->position()); ?>"
                                        <?php if($i === 0): ?> fetchpriority="high" <?php else: ?> loading="lazy" <?php endif; ?>>
                                </picture>
                                <div class="container home-hero__content">
                                    <?php if($slide->title): ?>
                                        <?php if($i === 0): ?><h1 class="home-hero__title"><?php echo e($slide->title); ?></h1><?php else: ?><h2 class="home-hero__title"><?php echo e($slide->title); ?></h2><?php endif; ?>
                                    <?php endif; ?>
                                    <?php if($slide->text): ?><p class="home-hero__text"><?php echo e($slide->text); ?></p><?php endif; ?>
                                    <?php if($buttons = $slide->buttons()): ?>
                                        <div class="home-hero__actions">
                                            <?php $__currentLoopData = $buttons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $button): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <a href="<?php echo e($button['url']); ?>" class="btn btn--<?php echo e($button['style']); ?>" <?php if($button['external']): ?> target="_blank" rel="noopener" <?php endif; ?>>
                                                    <?php echo e($button['label']); ?> <?php if($button['style'] === 'primary'): ?><i class="ti ti-arrow-left btn__arrow" aria-hidden="true"></i><?php endif; ?>
                                                </a>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <?php if($heroMulti && ($heroFlag('dots') || $heroFlag('arrows'))): ?>
                        <div class="container home-hero__controls">
                            <?php if($heroFlag('dots')): ?><div class="swiper-pagination home-hero__dots"></div><?php endif; ?>
                            <?php if($heroFlag('arrows')): ?>
                                <button type="button" class="home-hero__nav home-hero__nav--prev" aria-label="<?php echo e(__('site.prev')); ?>"><i class="ti ti-chevron-right" aria-hidden="true"></i></button>
                                <button type="button" class="home-hero__nav home-hero__nav--next" aria-label="<?php echo e(__('site.next')); ?>"><i class="ti ti-chevron-left" aria-hidden="true"></i></button>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </section>
            <?php endif; ?>
            <?php break; ?>

        <?php case ('about'): ?>
            <section class="section home-about" <?php if(setting('home_about_bg')): ?> style="background-image:url('<?php echo e(media(setting('home_about_bg'))); ?>')" <?php endif; ?>>
                <div class="container home-about__grid">
                    <div class="reveal">
                        <?php echo $__env->make('front.partials.section-title', ['title' => tsetting('home_about_title', $about?->title), 'href' => $about?->url(), 'tone' => 'start'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        <div class="home-about__text"><?php echo $about?->content; ?></div>
                    </div>
                    <?php if($about?->image): ?>
                        <div class="home-about__logo reveal" data-reveal="zoom">
                            <img src="<?php echo e(media($about->image)); ?>" alt="<?php echo e(tsetting('site_name')); ?>" loading="lazy">
                        </div>
                    <?php endif; ?>
                </div>
            </section>
            <?php break; ?>

        <?php case ('news'): ?>
            <?php if($news->isNotEmpty()): ?>
            <section class="section" id="news">
                <div class="container">
                    <?php echo $__env->make('front.partials.section-title', ['title' => tsetting('home_news_title', __('site.news'))], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <div class="grid grid--3">
                        <?php $__currentLoopData = $news; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php echo $__env->make('front.cards.news', ['item' => $item], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </section>
            <?php endif; ?>
            <?php break; ?>

        <?php case ('activities'): ?>
            <?php if($videos->isNotEmpty() || $gallery->isNotEmpty()): ?>
            <section class="section home-activities">
                <div class="container">
                    <?php echo $__env->make('front.partials.section-title', ['title' => tsetting('home_activities_title', \App\Models\Page::titleFor('activities')), 'href' => \App\Models\Page::urlFor('activities')], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php if($videos->isNotEmpty()): ?>
                        <div class="video-grid">
                            <?php $__currentLoopData = $videos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $video): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php echo $__env->make('front.partials.video-tile', ['video' => $video->tile()], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php endif; ?>
                    <?php if($gallery->isNotEmpty()): ?>
                        <div class="mt-lg">
                            <?php echo $__env->make('front.partials.gallery', ['images' => $gallery->map(fn ($g) => [$g->image, $g->caption])->all(), 'alt' => __('site.activities_gallery')], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        </div>
                    <?php endif; ?>
                    <div class="text-center mt-lg">
                        <a class="btn btn--primary" href="<?php echo e(\App\Models\Page::urlFor('activities')); ?>"><?php echo e(__('site.more')); ?> <?php echo e(icon(flip_icon('arrow-left'), 'btn__arrow')); ?></a>
                    </div>
                </div>
            </section>
            <?php endif; ?>
            <?php break; ?>

        <?php case ('topics'): ?>
            <?php if($topics->isNotEmpty()): ?>
            <section class="section">
                <div class="container">
                    <?php echo $__env->make('front.partials.section-title', ['title' => tsetting('home_topics_title', \App\Models\Page::titleFor('topics')), 'href' => \App\Models\Page::urlFor('topics')], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <div class="grid grid--3">
                        <?php $__currentLoopData = $topics; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $topic): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php echo $__env->make('front.cards.topic', ['topic' => $topic], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <div class="text-center mt-lg">
                        <a class="btn btn--outline" href="<?php echo e(\App\Models\Page::urlFor('topics')); ?>"><?php echo e(__('site.more')); ?> <?php echo e(icon(flip_icon('arrow-left'), 'btn__arrow')); ?></a>
                    </div>
                </div>
            </section>
            <?php endif; ?>
            <?php break; ?>

        <?php case ('contact'): ?>
            <section class="section home-contact" <?php if(setting('home_contact_bg')): ?> style="background-image:url('<?php echo e(media(setting('home_contact_bg'))); ?>')" <?php endif; ?>>
                <div class="container">
                    <?php echo $__env->make('front.partials.section-title', ['title' => tsetting('home_contact_title', \App\Models\Page::titleFor('contact'))], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php echo $__env->make('front.partials.contact-block', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
            </section>
            <?php break; ?>
    <?php endswitch; ?>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('front.layout', ['navCurrent' => 'home', 'bodyClass' => 'index', 'swiper' => (in_array('activities', $sections, true) && $gallery->isNotEmpty()) || (in_array('hero', $sections, true) && $slides->count() > 1)], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\herniaclub\resources\views/front/home.blade.php ENDPATH**/ ?>