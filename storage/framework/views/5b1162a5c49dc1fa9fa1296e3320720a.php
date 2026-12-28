
<?php
  $name = $field['name'];
  $type = $field['type'] ?? 'text';
  $trans = !empty($field['trans']);
  $id = 'f_'.preg_replace('/[^a-z0-9_]/i', '_', $name);
  $required = !empty($field['required']);
  $help = $field['help'] ?? null;
  $dir = $field['dir'] ?? null;
  $locales = $trans ? ['ar', 'en'] : [null];
  $hasError = $errors->has($name) || $errors->has($name.'.*') || $errors->has($name.'.ar') || $errors->has($name.'.en') || $errors->has($name.'_file');
?>

<?php if($type === 'toggle'): ?>
  <div class="form-check form-switch form-switch-lg mb-1">
    <input type="hidden" name="<?php echo e($name); ?>" value="0">
    <input class="form-check-input" type="checkbox" role="switch" id="<?php echo e($id); ?>" name="<?php echo e($name); ?>" value="1" <?php if(old($name, $value)): echo 'checked'; endif; ?>>
    <label class="form-check-label fw-semibold" for="<?php echo e($id); ?>"><?php echo e($label); ?></label>
  </div>
  <?php if($help): ?><div class="form-text mt-0 mb-2"><?php echo e($help); ?></div><?php endif; ?>
<?php elseif($type === 'gallery'): ?>
  <?php $images = array_values(array_filter((array) old($name, $value ?? []))); ?>
  <div class="field-wrap" data-field="<?php echo e($name); ?>">
    <label class="form-label fw-semibold mb-1" for="<?php echo e($id); ?>"><?php echo e($label); ?></label>
    <div class="gallery-field" data-gallery-field>
      <input type="hidden" name="<?php echo e($name); ?>_present" value="1">
      <div class="gallery-grid" data-gallery-list>
        <?php $__currentLoopData = $images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $path): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <div class="gallery-thumb" draggable="true">
            <img src="<?php echo e(media($path)); ?>" alt="">
            <input type="hidden" name="<?php echo e($name); ?>[]" value="<?php echo e($path); ?>">
            <button type="button" class="btn btn-sm btn-danger" data-gallery-remove title="<?php echo e(__('admin.remove')); ?>"><i class="bi bi-x-lg"></i></button>
          </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
      <input type="file" class="form-control form-control-sm mt-2 <?php echo e($errors->has($name.'_files.*') ? 'is-invalid' : ''); ?>" id="<?php echo e($id); ?>" name="<?php echo e($name); ?>_files[]" accept="image/*" multiple data-gallery-input>
      <?php $__currentLoopData = $errors->get($name.'_files.*'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $messages): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div class="invalid-feedback d-block"><?php echo e($messages[0]); ?></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <?php if($help): ?><div class="form-text"><?php echo e($help); ?></div><?php endif; ?>
  </div>
<?php elseif($type === 'heading'): ?>
  <div class="form-heading d-flex align-items-center gap-2 pt-2 border-top">
    <?php if(!empty($field['icon'])): ?><i class="bi <?php echo e($field['icon']); ?> text-primary"></i><?php endif; ?>
    <span class="fw-bold"><?php echo e($label); ?></span>
    <?php if($help): ?><span class="small text-muted ms-2"><?php echo e($help); ?></span><?php endif; ?>
  </div>
<?php elseif($type === 'info'): ?>
  <?php if(!empty($value)): ?>
    <dl class="small mb-0 info-list">
      <?php $__currentLoopData = $value; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <dt class="text-muted fw-normal"><?php echo e($k); ?></dt>
        <dd class="text-break"><?php if(is_string($v) && str_starts_with($v, 'http')): ?><a href="<?php echo e($v); ?>" target="_blank" rel="noopener" dir="ltr"><?php echo e(rawurldecode($v)); ?></a><?php else: ?><?php echo e($v); ?><?php endif; ?></dd>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </dl>
  <?php endif; ?>
<?php else: ?>
  <div class="field-wrap <?php echo e($trans ? 'trans-field' : ''); ?>" data-field="<?php echo e($name); ?>">
    <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
      <label class="form-label fw-semibold mb-0" for="<?php echo e($id); ?><?php echo e($trans ? '_ar' : ''); ?>"><?php echo e($label); ?> <?php if($required): ?><span class="text-danger">*</span><?php endif; ?></label>
      <?php if($trans): ?>
        <div class="btn-group btn-group-sm lang-switch" role="group">
          <button type="button" class="btn btn-outline-secondary active" data-lang-btn="ar">ع</button>
          <button type="button" class="btn btn-outline-secondary" data-lang-btn="en">EN</button>
        </div>
      <?php endif; ?>
    </div>

    <?php $__currentLoopData = $locales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $locale): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <?php
        $inputName = $locale ? "{$name}[{$locale}]" : $name;
        $oldKey = $locale ? "$name.$locale" : $name;
        $current = $locale ? (is_array($value) ? ($value[$locale] ?? '') : ($locale === 'ar' ? $value : '')) : $value;
        $current = old($oldKey, $current);
        $inputId = $id.($locale ? '_'.$locale : '');
        $inputDir = $locale ? ($locale === 'ar' ? 'rtl' : 'ltr') : $dir;
        $invalid = $errors->has($oldKey) ? 'is-invalid' : '';
        $counter = $field['counter'] ?? (in_array($name, ['meta_title']) ? 60 : (in_array($name, ['meta_description']) ? 160 : null));
      ?>
      <div class="lang-pane" <?php if($locale): ?> data-lang="<?php echo e($locale); ?>" <?php endif; ?> <?php if($locale === 'en'): ?> hidden <?php endif; ?>>
        <?php switch($type):
          case ('lines'): ?>
            <textarea class="form-control <?php echo e($invalid); ?> small" id="<?php echo e($inputId); ?>" name="<?php echo e($inputName); ?>" rows="<?php echo e($field['rows'] ?? 4); ?>" dir="ltr"
              <?php if(!empty($field['placeholder'])): ?> placeholder="<?php echo e($field['placeholder']); ?>" <?php endif; ?>><?php echo e(is_array($current) ? implode("\n", $current) : $current); ?></textarea>
            <?php break; ?>
          <?php case ('textarea'): ?>
          <?php case ('code'): ?>
            <textarea class="form-control <?php echo e($invalid); ?> <?php echo e($type === 'code' ? 'font-monospace small' : ''); ?>" id="<?php echo e($inputId); ?>" name="<?php echo e($inputName); ?>" rows="<?php echo e($field['rows'] ?? 3); ?>"
              <?php if($inputDir): ?> dir="<?php echo e($type === 'code' ? 'ltr' : $inputDir); ?>" <?php elseif($type === 'code'): ?> dir="ltr" <?php endif; ?>
              <?php if($counter): ?> data-counter="<?php echo e($counter); ?>" <?php endif; ?> <?php if(!empty($field['placeholder'])): ?> placeholder="<?php echo e($field['placeholder']); ?>" <?php endif; ?>><?php echo e($current); ?></textarea>
            <?php break; ?>
          <?php case ('editor'): ?>
            <textarea class="form-control js-editor <?php echo e($invalid); ?>" id="<?php echo e($inputId); ?>" name="<?php echo e($inputName); ?>" rows="12" data-dir="<?php echo e($inputDir ?? (is_rtl() ? 'rtl' : 'ltr')); ?>" <?php if(!empty($field['mini'])): ?> data-mini="1" <?php endif; ?>><?php echo e($current); ?></textarea>
            <?php break; ?>
          <?php case ('select'): ?>
            <select class="form-select <?php echo e($invalid); ?>" id="<?php echo e($inputId); ?>" name="<?php echo e($inputName); ?>">
              <?php if(($field['placeholder'] ?? true) !== false): ?><option value=""><?php echo e(__('admin.select')); ?></option><?php endif; ?>
              <?php $__currentLoopData = $field['options'] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $optValue => $optLabel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($optValue); ?>" <?php if((string) $current === (string) $optValue): echo 'selected'; endif; ?>><?php echo e($optLabel); ?></option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <?php break; ?>
          <?php case ('multiselect'): ?>
            <?php $selected = array_map('strval', (array) old($name, $value ?? [])); ?>
            <div class="multi-check border rounded p-2 <?php echo e($errors->has($name) ? 'border-danger' : ''); ?>">
              <?php $__empty_1 = true; $__currentLoopData = $field['options'] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $optValue => $optLabel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="<?php echo e($name); ?>[]" value="<?php echo e($optValue); ?>" id="<?php echo e($id); ?>_<?php echo e($optValue); ?>" <?php if(in_array((string) $optValue, $selected, true)): echo 'checked'; endif; ?>>
                  <label class="form-check-label" for="<?php echo e($id); ?>_<?php echo e($optValue); ?>"><?php echo e($optLabel); ?></label>
                </div>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <span class="text-muted small"><?php echo e(__('admin.nothing_here')); ?></span>
              <?php endif; ?>
            </div>
            <?php break; ?>
          <?php case ('image'): ?>
          <?php case ('file'): ?>
            <div class="media-field" data-media>
              <div class="media-preview mb-2 <?php echo e($current ? '' : 'd-none'); ?>">
                <?php if($type === 'image'): ?>
                  <img src="<?php echo e($current ? media($current) : ''); ?>" alt="" class="img-thumbnail">
                <?php else: ?>
                  <a href="<?php echo e($current ? media($current) : '#'); ?>" target="_blank" rel="noopener" class="small text-break" data-file-link><i class="bi bi-file-earmark"></i> <?php echo e($current ? basename($current) : ''); ?></a>
                <?php endif; ?>
              </div>
              <input type="file" class="form-control form-control-sm <?php echo e($errors->has($name.'_file') ? 'is-invalid' : ''); ?>" name="<?php echo e($name); ?>_file" id="<?php echo e($inputId); ?>" <?php if($type === 'image'): ?> accept="image/*" <?php endif; ?>>
              <div class="input-group input-group-sm mt-1">
                <input type="text" class="form-control text-muted" name="<?php echo e($name); ?>" value="<?php echo e($current); ?>" dir="ltr" placeholder="<?php echo e(__('admin.or_path')); ?>" data-media-path>
                <?php if($current): ?>
                  <span class="input-group-text">
                    <input class="form-check-input mt-0 me-1" type="checkbox" name="<?php echo e($name); ?>_remove" value="1" id="<?php echo e($inputId); ?>_rm" data-media-remove>
                    <label for="<?php echo e($inputId); ?>_rm" class="small mb-0"><?php echo e(__('admin.remove')); ?></label>
                  </span>
                <?php endif; ?>
              </div>
              <?php $__errorArgs = [$name.'_file'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback d-block"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <?php break; ?>
          <?php case ('color'): ?>
            <div class="input-group">
              <input type="color" class="form-control form-control-color" value="<?php echo e($current ?: '#000000'); ?>" data-color-sync="<?php echo e($inputId); ?>">
              <input type="text" class="form-control <?php echo e($invalid); ?>" id="<?php echo e($inputId); ?>" name="<?php echo e($inputName); ?>" value="<?php echo e($current); ?>" dir="ltr">
            </div>
            <?php break; ?>
          <?php case ('datetime'): ?>
            <input type="datetime-local" class="form-control <?php echo e($invalid); ?>" id="<?php echo e($inputId); ?>" name="<?php echo e($inputName); ?>"
              value="<?php echo e($current ? \Illuminate\Support\Carbon::parse($current)->format('Y-m-d\TH:i') : ''); ?>">
            <?php break; ?>
          <?php case ('slug'): ?>
            <div class="input-group" dir="ltr">
              <span class="input-group-text small text-muted"><?php echo e(rtrim(url('/'), '/')); ?>/</span>
              <input type="text" class="form-control <?php echo e($invalid); ?>" id="<?php echo e($inputId); ?>" name="<?php echo e($inputName); ?>" value="<?php echo e($current ? rawurldecode($current) : ''); ?>"
                data-slug-source="<?php echo e($field['source'] ?? 'title'); ?>" data-slug-url="<?php echo e(route('admin.slug')); ?>" dir="auto">
            </div>
            <?php break; ?>
          <?php default: ?>
            <input type="<?php echo e(in_array($type, ['email', 'url', 'number', 'password']) ? $type : 'text'); ?>" class="form-control <?php echo e($invalid); ?>" id="<?php echo e($inputId); ?>" name="<?php echo e($inputName); ?>"
              value="<?php echo e($type === 'password' ? '' : $current); ?>" <?php if($inputDir): ?> dir="<?php echo e($inputDir); ?>" <?php endif; ?>
              <?php if(isset($field['min'])): ?> min="<?php echo e($field['min']); ?>" <?php endif; ?> <?php if(isset($field['max'])): ?> max="<?php echo e($field['max']); ?>" <?php endif; ?>
              <?php if($type === 'password'): ?> autocomplete="new-password" <?php endif; ?>
              <?php if($counter): ?> data-counter="<?php echo e($counter); ?>" <?php endif; ?> <?php if(!empty($field['placeholder'])): ?> placeholder="<?php echo e($field['placeholder']); ?>" <?php endif; ?>>
        <?php endswitch; ?>
        <?php if($locale && $errors->has($oldKey)): ?><div class="invalid-feedback d-block"><?php echo e($errors->first($oldKey)); ?></div><?php endif; ?>
        <?php if($locale === 'en'): ?><div class="form-text"><?php echo e(__('admin.english_optional')); ?></div><?php endif; ?>
      </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <?php if(!$trans && $type !== 'image' && $type !== 'file'): ?>
      <?php $__errorArgs = [$name];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback d-block"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    <?php endif; ?>
    <?php if($help): ?><div class="form-text"><?php echo e($help); ?></div><?php endif; ?>
  </div>
<?php endif; ?>
<?php /**PATH C:\laragon\www\herniaclub\resources\views/admin/partials/field.blade.php ENDPATH**/ ?>