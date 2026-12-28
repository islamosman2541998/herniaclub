
<?php $__env->startSection('title', __('admin.nav.settings').' — '.__('admin.tabs.'.$tab)); ?>

<?php $__env->startSection('content'); ?>
<?php
  $hasEditor = collect($groups)->flatten(1)->contains(fn ($f) => $f['type'] === 'editor');
  $hasTrans = collect($groups)->flatten(1)->contains(fn ($f) => !empty($f['trans']));
?>
<div class="row g-3">
  <div class="col-lg-3">
    <div class="list-group shadow-sm settings-tabs sticky-lg-top">
      <?php $__currentLoopData = $tabs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $def): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route('admin.settings', $key)); ?>" class="list-group-item list-group-item-action d-flex align-items-center gap-2 <?php echo e($key === $tab ? 'active' : ''); ?>">
          <i class="bi <?php echo e($def['icon']); ?>"></i> <?php echo e(__('admin.tabs.'.$key)); ?>

        </a>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
  </div>
  <div class="col-lg-9">
    <form method="POST" action="<?php echo e(route('admin.settings.update', $tab)); ?>" enctype="multipart/form-data" data-unsaved>
      <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
      <?php if($hasTrans): ?>
        <div class="d-flex justify-content-end mb-2">
          <div class="btn-group btn-group-sm" role="group" data-lang-all>
            <button type="button" class="btn btn-outline-success active" data-lang-all-btn="ar">العربية</button>
            <button type="button" class="btn btn-outline-success" data-lang-all-btn="en">English</button>
          </div>
        </div>
      <?php endif; ?>

      <?php $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group => $fields): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="card shadow-sm border-0 mb-3">
          <div class="card-header bg-white fw-semibold"><?php echo e(__('admin.sg.'.$group)); ?></div>
          <div class="card-body">
            <div class="row g-3">
              <?php $__currentLoopData = $fields; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $field): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php $value = $values[$field['name']] ?? null; $label = __('admin.s.'.$field['name']); ?>
                <div class="col-md-<?php echo e($field['col'] ?? 12); ?>">
                  <?php switch($field['type']):
                    case ('sections'): ?>
                      <?php
                        $order = array_values(array_unique(array_merge((array) ($values['home_sections_order'] ?? []), \App\Http\Controllers\Admin\SettingsController::HOME_SECTIONS)));
                      ?>
                      <ul class="list-group sections-order" data-sections>
                        <?php $__currentLoopData = $order; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                          <?php if(!in_array($section, \App\Http\Controllers\Admin\SettingsController::HOME_SECTIONS, true)) continue; ?>
                          <li class="list-group-item d-flex align-items-center gap-2" draggable="true">
                            <i class="bi bi-grip-vertical text-muted drag-handle"></i>
                            <input type="hidden" name="home_sections_order[]" value="<?php echo e($section); ?>">
                            <div class="form-check form-switch m-0">
                              <input type="hidden" name="home_<?php echo e($section); ?>_enabled" value="0">
                              <input class="form-check-input" type="checkbox" role="switch" name="home_<?php echo e($section); ?>_enabled" value="1" id="sec_<?php echo e($section); ?>" <?php if($values["home_{$section}_enabled"] ?? true): echo 'checked'; endif; ?>>
                              <label class="form-check-label" for="sec_<?php echo e($section); ?>"><?php echo e(__('admin.sections.'.$section)); ?></label>
                            </div>
                            <div class="ms-auto btn-group btn-group-sm">
                              <button type="button" class="btn btn-light" data-move="up" title="<?php echo e(__('admin.move_up')); ?>"><i class="bi bi-arrow-up"></i></button>
                              <button type="button" class="btn btn-light" data-move="down" title="<?php echo e(__('admin.move_down')); ?>"><i class="bi bi-arrow-down"></i></button>
                            </div>
                          </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                      </ul>
                      <?php break; ?>
                    <?php case ('hero_note'): ?>
                      <?php $slideCount = \App\Models\HeroSlide::active()->count(); ?>
                      <div class="alert alert-light border d-flex flex-wrap align-items-center gap-3 mb-0">
                        <i class="bi bi-collection fs-4 text-primary"></i>
                        <div class="flex-grow-1">
                          <div class="fw-semibold"><?php echo e(__('admin.hero.note_title', ['n' => $slideCount])); ?></div>
                          <div class="small text-muted"><?php echo e(__('admin.hero.note_text')); ?></div>
                        </div>
                        <a href="<?php echo e(route('admin.hero-slides.index')); ?>" class="btn btn-primary btn-sm"><i class="bi bi-pencil-square"></i> <?php echo e(__('admin.hero.manage')); ?></a>
                      </div>
                      <?php break; ?>
                    <?php case ('preloader_preview'): ?>
                      <label class="form-label fw-semibold"><?php echo e($label); ?></label>
                      <div class="loader-preview border rounded" data-loader-preview
                        style="--loader-bg:<?php echo e($values['preloader_bg'] ?? '#ffffff'); ?>;--loader-color:<?php echo e($values['preloader_accent'] ?? '#e3161e'); ?>">
                        <div class="lp-inner"><span class="lp-ring"></span><img class="lp-logo" src="<?php echo e(media($values['preloader_logo'] ?? null, 'assets/img/logo-mark.png')); ?>" alt="" data-lp-logo></div>
                        <p class="lp-text" data-lp-text><?php echo e($values['preloader_text']['ar'] ?? ''); ?></p>
                      </div>
                      <?php break; ?>
                    <?php case ('google_preview'): ?>
                      <label class="form-label fw-semibold"><?php echo e(__('admin.google_preview')); ?></label>
                      <div class="google-preview" data-google-preview data-settings="1">
                        <div class="gp-url" dir="ltr"><?php echo e(url('/')); ?></div>
                        <div class="gp-title"></div>
                        <div class="gp-desc"></div>
                      </div>
                      <?php break; ?>
                    <?php case ('share_preview'): ?>
                      <label class="form-label fw-semibold"><?php echo e(__('admin.share_preview')); ?></label>
                      <div class="share-preview border rounded overflow-hidden" style="max-width:520px">
                        <img src="<?php echo e(media($values['seo_home_image'] ?? null, $values['seo_og_image'] ?? setting('logo'))); ?>" alt="" class="w-100" style="aspect-ratio:1.91/1;object-fit:cover">
                        <div class="p-2 bg-light">
                          <div class="small text-muted text-uppercase" dir="ltr"><?php echo e(parse_url(url('/'), PHP_URL_HOST)); ?></div>
                          <div class="fw-semibold"><?php echo e(($values['seo_share_title']['ar'] ?? '') ?: ($values['site_name']['ar'] ?? '')); ?></div>
                          <div class="small text-muted"><?php echo e(\Illuminate\Support\Str::limit(($values['seo_home_description']['ar'] ?? '') ?: ($values['seo_description']['ar'] ?? ''), 110)); ?></div>
                        </div>
                      </div>
                      <?php break; ?>
                    <?php case ('seo_links'): ?>
                      <label class="form-label fw-semibold"><?php echo e($label); ?></label>
                      <div class="d-flex flex-column gap-1 small" dir="ltr">
                        <?php $__currentLoopData = ['sitemap.xml', 'robots.txt', 'feed', 'site.webmanifest']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $path): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                          <a href="<?php echo e(url($path)); ?>" target="_blank" rel="noopener"><i class="bi bi-link-45deg"></i> <?php echo e(url($path)); ?></a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <a href="https://search.google.com/search-console" target="_blank" rel="noopener"><i class="bi bi-google"></i> Google Search Console</a>
                        <a href="https://search.google.com/test/rich-results?url=<?php echo e(urlencode(url('/'))); ?>" target="_blank" rel="noopener"><i class="bi bi-check2-circle"></i> Rich Results Test</a>
                        <a href="https://developers.facebook.com/tools/debug/?q=<?php echo e(urlencode(url('/'))); ?>" target="_blank" rel="noopener"><i class="bi bi-facebook"></i> Facebook Sharing Debugger</a>
                      </div>
                      <?php break; ?>
                    <?php case ('tracking_events'): ?>
                      <label class="form-label fw-semibold"><?php echo e($label); ?></label>
                      <ul class="small text-muted mb-0">
                        <?php $__currentLoopData = __('admin.events'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $text): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($text); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                      </ul>
                      <?php break; ?>
                    <?php case ('login_url'): ?>
                      <div class="alert alert-light border small mb-0">
                        <?php echo e(__('admin.login_url_text')); ?>

                        <div class="input-group input-group-sm mt-1" dir="ltr">
                          <input class="form-control" value="<?php echo e(route('admin.login')); ?>" readonly>
                          <button type="button" class="btn btn-outline-secondary" data-copy-text="<?php echo e(route('admin.login')); ?>"><i class="bi bi-clipboard"></i></button>
                        </div>
                      </div>
                      <?php break; ?>
                    <?php case ('cache_tools'): ?>
                      <label class="form-label fw-semibold"><?php echo e($label); ?></label>
                      <div class="row g-2">
                        <?php $__currentLoopData = ['clear' => ['bi-trash3', 'danger'], 'optimize' => ['bi-lightning-charge', 'primary'], 'warm' => ['bi-fire', 'warning']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $action => [$icon, $color]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                          <div class="col-md-4">
                            <div class="border rounded p-2 h-100 d-flex flex-column">
                              <button type="submit" form="cache_<?php echo e($action); ?>" class="btn btn-outline-<?php echo e($color); ?> btn-sm"><i class="bi <?php echo e($icon); ?>"></i> <?php echo e(__('admin.cache.'.$action)); ?></button>
                              <div class="form-text"><?php echo e(__('admin.cache.'.$action.'_help')); ?></div>
                            </div>
                          </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                      </div>
                      <?php break; ?>
                    <?php default: ?>
                      <?php echo $__env->make('admin.partials.field', ['field' => $field, 'value' => $value, 'label' => $label], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                  <?php endswitch; ?>
                </div>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
          </div>
        </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

      <div class="sticky-save">
        <button class="btn btn-success px-4"><i class="bi bi-check2"></i> <?php echo e(__('admin.save')); ?></button>
      </div>
    </form>

    <?php if($tab === 'performance'): ?>
      <?php $__currentLoopData = ['clear', 'optimize', 'warm']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $action): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <form method="POST" action="<?php echo e(route('admin.cache.'.$action)); ?>" id="cache_<?php echo e($action); ?>" class="d-none"><?php echo csrf_field(); ?></form>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php if($hasEditor): ?>
  <?php $__env->startPush('vendor'); ?><script src="<?php echo e(asset('vendor/tinymce/tinymce.min.js')); ?>"></script><?php $__env->stopPush(); ?>
<?php endif; ?>

<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\herniaclub\resources\views/admin/settings/edit.blade.php ENDPATH**/ ?>