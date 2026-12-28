<!DOCTYPE html>
<html lang="<?php echo e(app()->getLocale()); ?>" dir="<?php echo e(is_rtl() ? 'rtl' : 'ltr'); ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
  <meta name="robots" content="noindex, nofollow">
  <title><?php echo $__env->yieldContent('title', __('admin.dashboard')); ?> · <?php echo e(tsetting('site_short_name', config('app.name'))); ?></title>
  <link rel="icon" href="<?php echo e(media(setting('favicon'), 'assets/media/2023/05/cropped-WhatsApp_Image_2022-11-02_at_13.50.01-removebg-preview-1_500x500-192x192.png')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('assets/fonts/arabic.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset(is_rtl() ? 'vendor/bootstrap/bootstrap.rtl.min.css' : 'vendor/bootstrap/bootstrap.min.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('vendor/bootstrap-icons/bootstrap-icons.min.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('vendor/toastr/toastr.min.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('assets/admin/admin.css')); ?>?v=<?php echo e(config('app.asset_version')); ?>">
  <?php echo $__env->yieldPushContent('head'); ?>
</head>
<body class="admin-body">
<?php
  $user = auth()->user();
  $nav = [
    ['header' => null, 'items' => [['admin.dashboard', 'bi-speedometer2', 'dashboard', null]]],
    ['header' => 'content', 'items' => [
      ['admin.posts.index', 'bi-journal-medical', 'posts', 'posts'],
      ['admin.news.index', 'bi-newspaper', 'news', 'news'],
      ['admin.members.index', 'bi-person-vcard', 'members', 'members'],
      ['admin.pages.index', 'bi-file-earmark-richtext', 'pages', 'pages'],
    ]],
    ['header' => 'media', 'items' => [
      ['admin.hero-slides.index', 'bi-collection', 'hero-slides', 'hero-slides'],
      ['admin.videos.index', 'bi-camera-video', 'videos', 'videos'],
      ['admin.gallery-images.index', 'bi-images', 'gallery-images', 'gallery-images'],
    ]],
    ['header' => 'inbox', 'items' => [
      ['admin.messages.index', 'bi-envelope-paper', 'messages', 'messages', \App\Models\Message::where('status', 'new')->count()],
    ]],
    ['header' => 'site', 'items' => [
      ['admin.menu-items.index', 'bi-menu-button-wide', 'menu-items', 'menu-items'],
      ['admin.social-links.index', 'bi-share', 'social-links', 'social-links'],
    ]],
  ];
  if ($user->isAdmin()) {
    $nav[] = ['header' => 'system', 'items' => [
      ['admin.settings', 'bi-sliders', 'settings', 'settings'],
      ['admin.redirects.index', 'bi-signpost-split', 'redirects', 'redirects'],
      ['admin.users.index', 'bi-people', 'users', 'users'],
    ]];
  }
?>

<aside class="admin-sidebar" id="adminSidebar">
  <a href="<?php echo e(route('admin.dashboard')); ?>" class="sidebar-brand">
    <img src="<?php echo e(media(setting('logo'), 'assets/media/2023/02/WhatsApp_Image_2022-11-02_at_13.50.01-removebg-preview-1.png')); ?>" alt="">
    <span><?php echo e(tsetting('site_short_name', 'Jeddah Hernia Club')); ?></span>
  </a>
  <nav class="sidebar-nav">
    <?php $__currentLoopData = $nav; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <?php if($group['header']): ?><div class="nav-header"><?php echo e(__('admin.nav.'.$group['header'])); ?></div><?php endif; ?>
      <?php $__currentLoopData = $group['items']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $entry): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php [$route, $icon, $label, $seg] = $entry; $badge = $entry[4] ?? 0; $active = $seg ? request()->routeIs("admin.$seg", "admin.$seg.*") : request()->routeIs('admin.dashboard'); ?>
        <a href="<?php echo e(route($route)); ?>" class="nav-link <?php echo e($active ? 'active' : ''); ?>">
          <i class="bi <?php echo e($icon); ?>"></i><span><?php echo e(__('admin.nav.'.$label)); ?></span>
          <?php if($badge): ?><span class="badge rounded-pill bg-danger ms-auto"><?php echo e($badge); ?></span><?php endif; ?>
        </a>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </nav>
</aside>
<div class="sidebar-backdrop" data-sidebar-close></div>

<div class="admin-main">
  <header class="admin-topbar">
    <button class="btn btn-light d-lg-none" type="button" data-sidebar-toggle aria-label="menu"><i class="bi bi-list fs-5"></i></button>
    <h1 class="topbar-title"><?php echo $__env->yieldContent('title', __('admin.dashboard')); ?></h1>
    <div class="ms-auto d-flex align-items-center gap-2">
      <a href="<?php echo e(lurl('', 'ar')); ?>" target="_blank" class="btn btn-sm btn-outline-secondary d-none d-sm-inline-flex align-items-center gap-1"><i class="bi bi-box-arrow-up-right"></i> <?php echo e(__('admin.open_site')); ?></a>
      <div class="dropdown">
        <button class="btn btn-sm btn-light dropdown-toggle" data-bs-toggle="dropdown"><i class="bi bi-translate"></i> <?php echo e(__('admin.lang.'.app()->getLocale())); ?></button>
        <ul class="dropdown-menu dropdown-menu-end">
          <li><a class="dropdown-item" href="<?php echo e(route('admin.locale', 'ar')); ?>">العربية</a></li>
          <li><a class="dropdown-item" href="<?php echo e(route('admin.locale', 'en')); ?>">English</a></li>
        </ul>
      </div>
      <div class="dropdown">
        <button class="btn btn-sm btn-light d-flex align-items-center gap-2" data-bs-toggle="dropdown">
          <?php if($user->avatar): ?><img src="<?php echo e(media($user->avatar)); ?>" class="avatar" alt=""><?php else: ?><span class="avatar avatar-text"><?php echo e(mb_substr($user->name, 0, 1)); ?></span><?php endif; ?>
          <span class="d-none d-md-inline"><?php echo e($user->name); ?></span>
        </button>
        <ul class="dropdown-menu dropdown-menu-end">
          <li><span class="dropdown-item-text small text-muted"><?php echo e(__('admin.roles.'.$user->role)); ?></span></li>
          <li><a class="dropdown-item" href="<?php echo e(route('admin.profile')); ?>"><i class="bi bi-person me-2"></i><?php echo e(__('admin.nav.profile')); ?></a></li>
          <li><hr class="dropdown-divider"></li>
          <li>
            <form method="POST" action="<?php echo e(route('admin.logout')); ?>"><?php echo csrf_field(); ?>
              <button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i><?php echo e(__('admin.logout')); ?></button>
            </form>
          </li>
        </ul>
      </div>
    </div>
  </header>

  <main class="admin-content">
    <?php echo $__env->yieldContent('content'); ?>
  </main>
</div>

<?php
  $adminJs = [
    'rtl' => is_rtl(),
    'locale' => app()->getLocale(),
    'uploadUrl' => route('admin.upload'),
    'flash' => array_filter(['success' => session('success'), 'error' => session('error'), 'warning' => session('warning'), 'info' => session('info')]),
    'errors' => $errors->any() ? $errors->all() : [],
    't' => [
      'confirmTitle' => __('admin.confirm_delete_title'), 'confirmText' => __('admin.confirm_delete_text'), 'confirmBulk' => __('admin.confirm_bulk_text'),
      'yes' => __('admin.confirm_yes'), 'cancel' => __('admin.cancel'), 'chooseRows' => __('admin.choose_rows'), 'chooseAction' => __('admin.choose_action'),
      'failed' => __('admin.request_failed'), 'unsaved' => __('admin.unsaved'), 'chars' => __('admin.chars'), 'copied' => __('admin.copied'),
    ],
  ];
?>
<script>window.Admin = <?php echo json_encode($adminJs, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;</script>
<script src="<?php echo e(asset('vendor/jquery/jquery.min.js')); ?>"></script>
<script src="<?php echo e(asset('vendor/bootstrap/bootstrap.bundle.min.js')); ?>"></script>
<script src="<?php echo e(asset('vendor/toastr/toastr.min.js')); ?>"></script>
<script src="<?php echo e(asset('vendor/sweetalert2/sweetalert2.all.min.js')); ?>"></script>
<?php echo $__env->yieldPushContent('vendor'); ?>
<script src="<?php echo e(asset('assets/admin/admin.js')); ?>?v=<?php echo e(config('app.asset_version')); ?>"></script>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\laragon\www\herniaclub\resources\views/admin/layout.blade.php ENDPATH**/ ?>