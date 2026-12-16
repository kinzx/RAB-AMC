<!-- Menu -->
<aside id="layout-menu" class="layout-menu menu-vertical menu">
  <div class="app-brand demo">
    <a href="<?= base_url('/') ?>" class="app-brand-link">
      <span class="app-brand-logo demo">
        <img src="<?= base_url('Logo-amc.png') ?>" alt="RS AMC" style="max-height: 36px; width: auto; object-fit: contain;" />
      </span>
    </a>

    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
      <i class="icon-base bx bx-chevron-left"></i>
    </a>
  </div>

  <div class="menu-inner-shadow"></div>

  <?php $uri = uri_string(); $user = auth()->user(); ?>
  <ul class="menu-inner py-1">
    <li class="menu-item <?= $uri === '' ? 'active' : '' ?>">
      <a href="<?= base_url('/') ?>" class="menu-link">
        <i class="menu-icon icon-base bx bx-home-smile"></i>
        <div>Dashboard</div>
      </a>
    </li>

    <?php if ($user && $user->inGroup('admin', 'estimator')): ?>
      <li class="menu-header small text-uppercase">
        <span class="menu-header-text">Master Data</span>
      </li>
      <li class="menu-item <?= str_starts_with($uri, 'master/units') ? 'active' : '' ?>">
        <a href="<?= base_url('master/units') ?>" class="menu-link">
          <i class="menu-icon icon-base bx bx-buildings"></i>
          <div>Unit RS</div>
        </a>
      </li>
      <li class="menu-item <?= str_starts_with($uri, 'master/categories') ? 'active' : '' ?>">
        <a href="<?= base_url('master/categories') ?>" class="menu-link">
          <i class="menu-icon icon-base bx bx-category"></i>
          <div>Kategori</div>
        </a>
      </li>
      <li class="menu-item <?= str_starts_with($uri, 'master/vendors') ? 'active' : '' ?>">
        <a href="<?= base_url('master/vendors') ?>" class="menu-link">
          <i class="menu-icon icon-base bx bx-store"></i>
          <div>Vendor</div>
        </a>
      </li>
      <li class="menu-item <?= str_starts_with($uri, 'master/price-items') ? 'active' : '' ?>">
        <a href="<?= base_url('master/price-items') ?>" class="menu-link">
          <i class="menu-icon icon-base bx bx-purchase-tag"></i>
          <div>Item Harga</div>
        </a>
      </li>
      <li class="menu-item <?= str_starts_with($uri, 'master/ahsp') ? 'active' : '' ?>">
        <a href="<?= base_url('master/ahsp') ?>" class="menu-link">
          <i class="menu-icon icon-base bx bx-calculator"></i>
          <div>Template AHSP</div>
        </a>
      </li>

      <li class="menu-header small text-uppercase">
        <span class="menu-header-text">Anggaran</span>
      </li>
      <li class="menu-item <?= str_starts_with($uri, 'projects') || str_starts_with($uri, 'rab') ? 'active' : '' ?>">
        <a href="<?= base_url('projects') ?>" class="menu-link">
          <i class="menu-icon icon-base bx bx-folder"></i>
          <div>Proyek &amp; RAB</div>
        </a>
      </li>
    <?php endif; ?>

    <?php if ($user && $user->inGroup('manajer', 'keuangan', 'direktur', 'admin')): ?>
      <li class="menu-item <?= str_starts_with($uri, 'approvals') ? 'active' : '' ?>">
        <a href="<?= base_url('approvals') ?>" class="menu-link">
          <i class="menu-icon icon-base bx bx-check-shield"></i>
          <div>Inbox Approval</div>
        </a>
      </li>
    <?php endif; ?>

    <li class="menu-item <?= str_starts_with($uri, 'reports') ? 'active' : '' ?>">
      <a href="<?= base_url('reports') ?>" class="menu-link">
        <i class="menu-icon icon-base bx bx-file"></i>
        <div>Laporan RAB</div>
      </a>
    </li>

    <?php if ($user && $user->inGroup('admin')): ?>
      <li class="menu-header small text-uppercase">
        <span class="menu-header-text">Administrasi</span>
      </li>
      <li class="menu-item <?= str_starts_with($uri, 'admin/users') ? 'active' : '' ?>">
        <a href="<?= base_url('admin/users') ?>" class="menu-link">
          <i class="menu-icon icon-base bx bx-user"></i>
          <div>Manajemen User</div>
        </a>
      </li>
      <li class="menu-item <?= str_starts_with($uri, 'admin/audit') ? 'active' : '' ?>">
        <a href="<?= base_url('admin/audit') ?>" class="menu-link">
          <i class="menu-icon icon-base bx bx-history"></i>
          <div>Audit Log</div>
        </a>
      </li>
    <?php endif; ?>
  </ul>
</aside>

<div class="menu-mobile-toggler d-xl-none rounded-1">
  <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large text-bg-secondary p-2 rounded-1">
    <i class="bx bx-menu icon-base"></i>
    <i class="bx bx-chevron-right icon-base"></i>
  </a>
</div>
<!-- / Menu -->
