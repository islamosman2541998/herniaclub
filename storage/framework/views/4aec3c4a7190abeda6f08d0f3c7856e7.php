
<?php if(count($links)): ?>
<ul class="<?php echo e($class ?? 'socials'); ?>">
    <?php $__currentLoopData = $links; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
          if (is_array($link)) {
              $key = $link['icon'] ?? 'website';
              $iconName = \App\Models\Member::SOCIALS[$key] ?? \App\Models\SocialLink::PLATFORMS[$key] ?? 'link';
              $url = $link['url'];
          } else {
              $key = $link->platform;
              $iconName = $link->icon ?: (\App\Models\SocialLink::PLATFORMS[$key] ?? 'link');
              $url = $link->url;
          }
          $label = __('site.social.'.$key);
          $external = str_starts_with($url, 'http');
        ?>
        <li><a href="<?php echo e($url); ?>" aria-label="<?php echo e($label); ?>" title="<?php echo e($label); ?>" <?php if($external): ?> target="_blank" rel="noopener" <?php endif; ?>><?php echo e(icon($iconName)); ?></a></li>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</ul>
<?php endif; ?>
<?php /**PATH C:\laragon\www\herniaclub\resources\views/front/partials/socials.blade.php ENDPATH**/ ?>