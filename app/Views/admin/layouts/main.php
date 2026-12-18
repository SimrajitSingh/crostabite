<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= esc($title ?? 'Admin') ?> | Crostabite Admin</title>
  <link rel="stylesheet" href="<?= base_url('assets/css/admin.css') ?>">
</head>
<body>
<div class="admin-shell">
  <aside class="admin-sidebar" id="adminSidebar">
    <a class="admin-brand" href="<?= base_url('admin') ?>"><img height="60" src="<?= base_url('/assets/images/logo.png') ?>">
    <span><small>Admin Panel</small></span></a>
    <?php $path = service('uri')->getPath(); ?>
    <nav class="admin-nav">
      <a class="<?= $path === 'admin' ? 'active' : '' ?>" href="<?= base_url('admin') ?>"><span>01</span> Dashboard</a>
      <div class="nav-label">Menu Management</div>
      <a class="<?= str_contains($path, 'admin/categories') ? 'active' : '' ?>" href="<?= base_url('admin/categories') ?>"><span>02</span> Categories</a>
      <a class="<?= str_contains($path, 'admin/products') ? 'active' : '' ?>" href="<?= base_url('admin/products') ?>"><span>03</span> Products</a>
      <a class="<?= str_contains($path, 'admin/toppings') ? 'active' : '' ?>" href="<?= base_url('admin/toppings') ?>"><span>04</span> Toppings</a>
      <div class="nav-label">Marketing</div>
      <a class="<?= str_contains($path, 'admin/deals') ? 'active' : '' ?>" href="<?= base_url('admin/deals') ?>"><span>05</span> Deals & Offers</a>
      <a class="<?= str_contains($path, 'admin/deal-sections') ? 'active' : '' ?>" href="<?= base_url('admin/deal-sections') ?>"><span>05A</span> Deal Sections</a>
      <a class="<?= str_contains($path, 'admin/banners') ? 'active' : '' ?>" href="<?= base_url('admin/banners') ?>"><span>06</span> Banners</a>
    </nav>
    <div class="sidebar-footer">
      <a href="<?= base_url('/') ?>" target="_blank">View Website</a>
      <form method="post" action="<?= base_url('admin/logout') ?>"><?= csrf_field() ?><button type="submit">Sign Out</button></form>
    </div>
  </aside>
  <main class="admin-main">
    <header class="admin-topbar">
      <button class="menu-toggle" type="button" data-sidebar-toggle>☰</button>
      <div><h1><?= esc($title ?? 'Admin') ?></h1><p>Manage Crostabite menu and promotions.</p></div>
      <div class="admin-user"><span><?= esc(strtoupper(substr($adminName ?? 'A', 0, 1))) ?></span><div><strong><?= esc($adminName ?? 'Admin') ?></strong><small><?= esc(ucwords(str_replace('_', ' ', $adminRole ?? 'admin'))) ?></small></div></div>
    </header>
    <section class="admin-content">
      <?php if (session()->getFlashdata('success')): ?><div class="alert success"><?= esc(session()->getFlashdata('success')) ?></div><?php endif; ?>
      <?php if (session()->getFlashdata('error')): ?><div class="alert error"><?= esc(session()->getFlashdata('error')) ?></div><?php endif; ?>
      <?= $this->renderSection('content') ?>
    </section>
  </main>
</div>
<script src="<?= base_url('assets/js/admin.js') ?>"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
