<?php
  $phone = setting('contact_phone');
  $email = setting('contact_email');
  $contactSocials = \App\Support\SiteData::socials('in_contact');
?>
<div class="contact-grid">
    <?php if(setting('contact_form_enabled', true)): ?>
    <form class="form-card reveal" data-reveal="end" method="post" action="<?php echo e(lurl('contact', null, false)); ?>" data-contact-form novalidate>
        <div class="form-alert" data-form-alert role="status" aria-live="polite" <?php if(!session('site_success') && !$errors->any()): ?> hidden <?php endif; ?>>
            <?php if(session('site_success')): ?>
                <?php echo e(icon('circle-check')); ?><span><?php echo e(session('site_success')); ?></span>
                
                <script>window.dtTrack && window.dtTrack('lead', { form: 'contact' });</script>
            <?php elseif($errors->any()): ?>
                <?php echo e(icon('alert-circle')); ?><span><?php echo e($errors->first()); ?></span>
            <?php endif; ?>
        </div>
        <div class="form-grid">
            <div class="field">
                <label for="cf-name"><?php echo e(__('site.name')); ?></label>
                <input id="cf-name" name="name" type="text" value="<?php echo e(old('name')); ?>" placeholder="<?php echo e(__('site.name_placeholder')); ?>" autocomplete="name" required maxlength="120">
            </div>
            <div class="field">
                <label for="cf-phone"><?php echo e(__('site.phone')); ?></label>
                <input id="cf-phone" name="phone" type="tel" value="<?php echo e(old('phone')); ?>" placeholder="05xxxxxxxx" autocomplete="tel" dir="<?php echo e(is_rtl() ? 'rtl' : 'ltr'); ?>" maxlength="30">
            </div>
            <div class="field field--full">
                <label for="cf-email"><?php echo e(__('site.email')); ?></label>
                <input id="cf-email" name="email" type="email" value="<?php echo e(old('email')); ?>" placeholder="name@example.com" autocomplete="email" required maxlength="150">
            </div>
            <div class="field field--full">
                <label for="cf-message"><?php echo e(__('site.message')); ?></label>
                <textarea id="cf-message" name="message" placeholder="<?php echo e(__('site.message_placeholder')); ?>" required maxlength="3000"><?php echo e(old('message')); ?></textarea>
            </div>
            <div class="hp-field" aria-hidden="true">
                <label for="cf-website">Website</label>
                <input id="cf-website" name="website" type="text" tabindex="-1" autocomplete="off">
            </div>
            <input type="hidden" name="source_url" value="<?php echo e(url()->current()); ?>">
        </div>
        <button class="btn btn--primary" type="submit"><?php echo e(__('site.send')); ?> <?php echo e(icon('send', 'btn__arrow')); ?></button>
    </form>
    <?php endif; ?>

    <div class="contact-info">
        <?php if($phone): ?>
        <a class="info-card reveal" data-reveal="start" href="tel:<?php echo e($phone); ?>">
            <span class="info-card__icon"><?php echo e(icon('phone')); ?></span>
            <span>
                <span class="info-card__label"><?php echo e(__('site.by_phone')); ?></span>
                <span class="info-card__value" dir="ltr"><?php echo e($phone); ?></span>
            </span>
        </a>
        <?php endif; ?>
        <?php if($email): ?>
        <a class="info-card reveal" data-reveal="start" href="mailto:<?php echo e($email); ?>">
            <span class="info-card__icon"><?php echo e(icon('mail')); ?></span>
            <span>
                <span class="info-card__label"><?php echo e(__('site.email')); ?></span>
                <span class="info-card__value"><?php echo e($email); ?></span>
            </span>
        </a>
        <?php endif; ?>
        <?php if($contactSocials->isNotEmpty()): ?>
        <div class="info-card reveal" data-reveal="start">
            <span class="info-card__icon"><?php echo e(icon('share')); ?></span>
            <span>
                <span class="info-card__label"><?php echo e(__('site.follow_us')); ?></span>
                <?php echo $__env->make('front.partials.socials', ['links' => $contactSocials, 'class' => 'socials'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </span>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php /**PATH C:\laragon\www\herniaclub\resources\views/front/partials/contact-block.blade.php ENDPATH**/ ?>