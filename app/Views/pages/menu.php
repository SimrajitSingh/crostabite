<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<link rel="stylesheet" href="<?= base_url('assets/css/menu-popup.css?v=3') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/deal-flow.css?v=1') ?>">

<section class="bg-[#151718] text-white border-b border-white/5">
  <div class="max-w-7xl mx-auto px-4 py-12 md:py-16">
    <p class="text-[#FFA13D] font-bold text-xs uppercase tracking-[0.22em] mb-2">Fresh from the oven</p>
    <h1 class="text-5xl md:text-7xl font-black display-font uppercase leading-none">Our <span class="text-[#FFA13D]">Menu</span></h1>
    <p class="text-white/55 max-w-xl mt-4">Choose your pizza, size, crust and toppings, all controlled from the Crostabite admin panel.</p>
  </div>
</section>

<section class="max-w-7xl mx-auto px-4 py-10 md:py-12">
  <?php if (session()->getFlashdata('deal_success')): ?>
    <div class="deal-flash success"><?= esc(session()->getFlashdata('deal_success')) ?></div>
  <?php endif; ?>
  <?php if (session()->getFlashdata('cart_success')): ?>
    <div class="deal-flash success">
      <?= esc(session()->getFlashdata('cart_success')) ?>
      <a href="<?= base_url('cart') ?>">View Cart</a>
    </div>
  <?php endif; ?>
  <?php if (session()->getFlashdata('cart_error')): ?>
    <div class="deal-flash error"><?= esc(session()->getFlashdata('cart_error')) ?></div>
  <?php endif; ?>

  <?php if (! empty($activeDeal)): ?>
    <?php $progress = $activeDeal['progress']; ?>
    <div class="active-deal-banner">
      <div class="active-deal-top">
        <div>
          <span class="active-deal-eyebrow"><?= esc($activeDeal['deal']['badge_text'] ?: 'ACTIVE DEAL') ?></span>
          <h2><?= esc($activeDeal['deal']['title']) ?></h2>
          <p><?= esc($progress['message']) ?></p>
        </div>
        <div class="active-deal-counter">
          <strong><?= (int) $progress['selected'] ?>/<?= (int) $progress['total'] ?></strong>
          <span>items selected</span>
        </div>
      </div>

      <div class="active-deal-progress"><span style="width:<?= (int) $progress['percent'] ?>%"></span></div>

      <div class="active-deal-requirements">
        <?php foreach ($progress['requirements'] as $requirement): ?>
          <div class="active-deal-requirement <?= ! empty($requirement['complete']) ? 'done' : '' ?>">
            <span><?= ! empty($requirement['complete']) ? '✓' : (int) $requirement['remaining'] ?></span>
            <div>
              <strong><?= esc($requirement['label']) ?></strong>
              <small>
                <?= (int) $requirement['selected_count'] ?> of <?= (int) $requirement['required_qty'] ?> selected
                <?php if (! empty($requirement['size_label'])): ?> · <?= esc($requirement['size_label']) ?><?php endif; ?>
              </small>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="active-deal-actions">
        <a href="<?= base_url('cart') ?>">View Deal in Cart</a>
        <form method="post" action="<?= base_url('cart/deal/cancel') ?>" onsubmit="return confirm('Remove this deal and its selected items?');">
          <?= csrf_field() ?>
          <input type="hidden" name="deal_key" value="<?= esc($activeDeal['key']) ?>">
          <button type="submit">Cancel Deal</button>
        </form>
      </div>
    </div>
  <?php endif; ?>

  <nav class="flex gap-2 overflow-x-auto pb-4 mb-7 scrollbar-hide">
    <a href="<?= base_url('menu') ?>" class="flex-shrink-0 px-5 py-2.5 rounded-full text-sm font-bold border-2 transition-colors <?= $selectedCategorySlug === 'all' ? 'bg-[#E6392F] border-[#E6392F] text-white' : 'border-gray-200 text-gray-600 bg-white hover:border-[#E6392F]' ?>">All</a>
    <?php foreach ($menuCategories as $category): ?>
      <a href="<?= base_url('menu?category=' . urlencode($category['slug'])) ?>" class="flex-shrink-0 px-5 py-2.5 rounded-full text-sm font-bold border-2 transition-colors <?= $selectedCategorySlug === strtolower($category['slug']) ? 'bg-[#E6392F] border-[#E6392F] text-white' : 'border-gray-200 text-gray-600 bg-white hover:border-[#E6392F]' ?>">
        <?= esc($category['name']) ?>
      </a>
    <?php endforeach; ?>
  </nav>

  <?php if (! $menuProducts): ?>
    <div class="bg-white border border-gray-100 rounded-3xl text-center py-20 px-6 shadow-sm">
      <h2 class="text-3xl font-black display-font uppercase">No menu items here yet</h2>
      <p class="text-gray-400 mt-2">Add an active product and at least one active variant from Admin → Products.</p>
    </div>
  <?php else: ?>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
      <?php foreach ($menuProducts as $product): ?>
        <?php $dealRequirement = $dealEligibility[(int) $product['id']] ?? null; ?>
        <?= view('components/menu_product_card', [
          'product' => $product,
          'dealRequirement' => $dealRequirement,
          'activeDeal' => $activeDeal,
        ]) ?>
      <?php endforeach; ?>
    </div>

    <?php foreach ($menuProducts as $product): ?>
      <?php $dealRequirement = $dealEligibility[(int) $product['id']] ?? null; ?>
      <?= view('components/menu_product_dialog', [
        'product' => $product,
        'dealRequirement' => $dealRequirement,
        'activeDeal' => $activeDeal,
      ]) ?>
    <?php endforeach; ?>
  <?php endif; ?>
</section>

<?= $this->endSection() ?>
