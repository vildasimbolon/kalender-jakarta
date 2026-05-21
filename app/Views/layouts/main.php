<!doctype html>
<html lang="id">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <title><?= esc($title ?? 'Kalender BPS DKI Jakarta') ?> | Kalender BPS DKI Jakarta</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
  <meta name="color-scheme" content="light dark" />
  <link rel="icon" href="<?= base_url('public/images/logo.png') ?>" type="image/png" />

  <!-- Fonts -->
  <link rel="stylesheet" href="<?= base_url('public/css/source-sans-3.css') ?>" media="print" onload="this.media='all'" />

  <!-- OverlayScrollbars -->
  <link rel="stylesheet" href="<?= base_url('public/css/overlayscrollbars.min.css') ?>" />

  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="<?= base_url('public/css/bootstrap-icons.min.css') ?>" />

  <!-- AdminLTE 4 -->
  <link rel="stylesheet" href="<?= base_url('public/css/adminlte.min.css') ?>" />

  <!-- Flatpickr -->
  <link rel="stylesheet" href="<?= base_url('public/css/flatpickr.min.css') ?>">
  <style> .flatpickr-input { background-color: #fff !important; } </style>

  <?= $this->renderSection('styles') ?>
</head>
<body class="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">
<div class="app-wrapper">

  <!-- ===== HEADER ===== -->
  <nav class="app-header navbar navbar-expand bg-body">
    <div class="container-fluid">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
            <i class="bi bi-list"></i>
          </a>
        </li>
      </ul>

      <ul class="navbar-nav ms-auto">
        <!-- Fullscreen -->
        <li class="nav-item">
          <a class="nav-link" href="#" data-lte-toggle="fullscreen">
            <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
            <i data-lte-icon="minimize" class="bi bi-fullscreen-exit" style="display:none"></i>
          </a>
        </li>

        <!-- User Dropdown -->
        <li class="nav-item dropdown">
          <a class="nav-link d-flex align-items-center gap-2" data-bs-toggle="dropdown" href="#">
            <div class="d-flex align-items-center justify-content-center rounded-circle bg-primary text-white fw-bold"
                 style="width:32px;height:32px;font-size:0.85rem;">
              <?= strtoupper(substr(session()->get('user_nama') ?? 'U', 0, 1)) ?>
            </div>
            <span class="d-none d-md-inline" style="font-size:0.875rem;">
              <?= esc(session()->get('user_nama') ?? 'User') ?>
            </span>
          </a>
          <div class="dropdown-menu dropdown-menu-end">
            <div class="dropdown-header px-3 py-2">
              <div class="fw-semibold" style="font-size:0.875rem;"><?= esc(session()->get('user_nama')) ?></div>
              <div class="text-muted" style="font-size:0.75rem;"><?= esc(session()->get('user_email')) ?></div>
              <?php if (session()->get('user_role') === 'admin'): ?>
              <span class="badge text-bg-warning mt-1" style="font-size:0.65rem;">Admin</span>
              <?php endif; ?>
            </div>
            <div class="dropdown-divider"></div>
            <a href="<?= base_url('/logout') ?>" class="dropdown-item text-danger">
              <i class="bi bi-box-arrow-right me-2"></i>Keluar
            </a>
          </div>
        </li>
      </ul>
    </div>
  </nav>
  <!-- ===== END HEADER ===== -->

  <!-- ===== SIDEBAR ===== -->
  <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <div class="sidebar-brand">
      <a href="<?= base_url('/') ?>" class="brand-link">
        <span class="brand-text fw-semibold" style="font-size:0.85rem;letter-spacing:0.3px;">Kalender BPS DKI Jakarta</span>
      </a>
    </div>

    <div class="sidebar-wrapper">
      <nav class="mt-2">
        <ul class="nav sidebar-menu flex-column"
            data-lte-toggle="treeview"
            role="navigation"
            aria-label="Main navigation"
            data-accordion="false">

          <!-- Beranda / Kalender -->
          <li class="nav-item">
            <a href="<?= base_url('/') ?>" class="nav-link <?= (uri_string() === '' || uri_string() === 'kalender') ? 'active' : '' ?>">
              <i class="nav-icon bi bi-calendar3"></i>
              <p>Beranda</p>
            </a>
          </li>

          <!-- Daftar (dengan submenu) -->
          <li class="nav-item <?= str_starts_with(uri_string(), 'daftar') ? 'menu-open' : '' ?>">
            <a href="#" class="nav-link <?= str_starts_with(uri_string(), 'daftar') ? 'active' : '' ?>">
              <i class="nav-icon bi bi-clipboard-data-fill"></i>
              <p>
                Daftar
                <i class="nav-arrow bi bi-chevron-right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="<?= base_url('/daftar/rapat') ?>" class="nav-link <?= uri_string() === 'daftar/rapat' ? 'active' : '' ?>">
                  <i class="nav-icon bi bi-camera-video-fill"></i>
                  <p>Daftar Rapat</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?= base_url('/daftar/perjalanan') ?>" class="nav-link <?= uri_string() === 'daftar/perjalanan' ? 'active' : '' ?>">
                  <i class="nav-icon bi bi-airplane-fill"></i>
                  <p>Daftar Perjalanan</p>
                </a>
              </li>
            </ul>
          </li>

          <!-- Ketersediaan Resource -->
          <li class="nav-item">
            <a href="<?= base_url('/ketersediaan') ?>" class="nav-link <?= uri_string() === 'ketersediaan' ? 'active' : '' ?>">
              <i class="nav-icon bi bi-view-stacked"></i>
              <p>Ketersediaan</p>
            </a>
          </li>

          <!-- Admin Only - User Management -->
          <?php if (session()->get('user_role') === 'admin'): ?>
          <li class="nav-item">
            <a href="<?= base_url('/user-management') ?>" class="nav-link <?= str_starts_with(uri_string(), 'user-management') ? 'active' : '' ?>">
              <i class="nav-icon bi bi-people-fill"></i>
              <p>User Management</p>
            </a>
          </li>
          <?php endif; ?>

        </ul>
      </nav>
    </div>
  </aside>
  <!-- ===== END SIDEBAR ===== -->

  <!-- ===== MAIN CONTENT ===== -->
  <main class="app-main">
    <div class="app-content-header">
      <div class="container-fluid">
        <?= $this->renderSection('content') ?>
      </div>
    </div>
  </main>
  <!-- ===== END MAIN CONTENT ===== -->

  <!-- ===== FOOTER ===== -->
  <footer class="app-footer">
    <div class="float-end d-none d-sm-inline">
      <b>Version</b> 1.0.0
    </div>
    <strong>
      Copyright &copy; <?= date('Y') ?> <a href="#" class="text-decoration-none">BPS Provinsi DKI Jakarta</a>.
    </strong>
    All rights reserved.
  </footer>
  <!-- ===== END FOOTER ===== -->

</div><!-- /.app-wrapper -->

<!-- OverlayScrollbars -->
<script src="<?= base_url('public/js/overlayscrollbars.min.js') ?>"></script>

<!-- Bootstrap 5 bundle (includes Popper) -->
<script src="<?= base_url('public/js/bootstrap.bundle.min.js') ?>"></script>

<!-- jQuery -->
<script src="<?= base_url('public/js/jquery.min.js') ?>"></script>

<!-- AdminLTE 4 -->
<script src="<?= base_url('public/js/adminlte.min.js') ?>"></script>

<!-- FullCalendar -->
<script src="<?= base_url('public/js/fullcalendar.global.min.js') ?>"></script>

<!-- Flatpickr -->
<script src="<?= base_url('public/js/flatpickr.min.js') ?>"></script>
<script src="<?= base_url('public/js/flatpickr.id.min.js') ?>"></script>

<!-- OverlayScrollbars Init -->
<script>
  const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
  document.addEventListener('DOMContentLoaded', function () {
    const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);
    if (sidebarWrapper && OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined) {
      OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
        scrollbars: {
          theme: 'os-theme-light',
          autoHide: 'leave',
          clickScroll: true,
        },
      });
    }
  });
</script>

<?= $this->renderSection('scripts') ?>

</body>
</html>
