<?php helper('url'); ?>
<header class="crostabite-header">
  <div class="crostabite-header-inner">
    <a href="<?= base_url('/') ?>" class="crostabite-brand" aria-label="Crostabite home">
      <img  class="h-20 py-2" src="<?= base_url('/assets/images/logo.png') ?>">
    </a>

    <nav class="crostabite-nav" aria-label="Primary navigation">
      <?php foreach (['home' => '', 'menu' => 'menu', 'offers' => 'offers', 'about' => 'about', 'contact' => 'contact'] as $navPage => $path): ?>
        <a href="<?= $path === '' ? base_url('/') : base_url($path) ?>"
           class="<?= ($page ?? '') === $navPage ? 'is-active' : '' ?>">
          <?= ucfirst($navPage) ?>
        </a>
      <?php endforeach; ?>
    </nav>

    <div class="crostabite-header-actions">
      <a class="crostabite-phone" href="tel:+919876543210">
        <i data-lucide="phone"></i>
        <span>+91 98765 43210</span>
      </a>
      <a href="<?= base_url('cart') ?>" class="crostabite-cart" aria-label="Cart">
        <i data-lucide="shopping-bag"></i>
        <span>Cart</span>
        <span id="cart-count-badge" class="<?= ($cartCount ?? 0) > 0 ? '' : 'hidden' ?> crostabite-cart-count">
          <?= ($cartCount ?? 0) > 9 ? '9+' : (int) ($cartCount ?? 0) ?>
        </span>
      </a>
      <a href="<?= base_url('menu') ?>" class="crostabite-order-btn">Order Online</a>
      <button id="mobile-menu-toggle" type="button" class="crostabite-mobile-toggle" aria-label="Open menu">
        <i data-lucide="menu"></i>
      </button>
    </div>
  </div>

  <div id="mobile-menu" class="crostabite-mobile-menu hidden">
    <?php foreach (['home' => '', 'menu' => 'menu', 'offers' => 'offers', 'about' => 'about', 'contact' => 'contact'] as $navPage => $path): ?>
      <a href="<?= $path === '' ? base_url('/') : base_url($path) ?>"
         class="<?= ($page ?? '') === $navPage ? 'is-active' : '' ?>">
        <?= ucfirst($navPage) ?>
      </a>
    <?php endforeach; ?>
    <a href="<?= base_url('menu') ?>" class="crostabite-mobile-order">Order Online</a>
  </div>
</header>
