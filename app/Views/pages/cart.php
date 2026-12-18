<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<link rel="stylesheet" href="<?= base_url('assets/css/deal-flow.css?v=1') ?>">

<?php
$imageUrl = static function (array $item) use ($catalog): string {
    $image = (string) ($item['pizza']['img'] ?? '');
    if ($image === '') return 'https://images.unsplash.com/photo-1579751626657-72bc17010498?w=300&h=300&fit=crop&auto=format';
    if (preg_match('#^https?://#i', $image)) return $image;
    if (str_contains($image, '/') || str_contains($image, '.')) return base_url(ltrim($image, '/'));
    return $catalog->imageUrl($image, 160, 160);
};
?>

<?php if (! $cart): ?>
<div class="max-w-lg mx-auto px-4 py-24 text-center">
  <div class="text-8xl mb-6">🍕</div>
  <h2 class="text-4xl font-black text-[#171717] mb-2 display-font">YOUR CART IS EMPTY</h2>
  <p class="text-gray-400 mb-8">Looks like you haven't added any pizzas or deals yet.</p>
  <div class="flex justify-center gap-3 flex-wrap">
    <a href="<?= base_url('menu') ?>" class="inline-block bg-[#E6392F] text-white font-bold rounded-full px-8 py-4">Browse Menu</a>
    <a href="<?= base_url('offers') ?>" class="inline-block bg-[#171717] text-white font-bold rounded-full px-8 py-4">View Deals</a>
  </div>
</div>
<?php else: ?>
<div class="max-w-7xl mx-auto px-4 py-10" id="cart-page">
  <h1 class="text-4xl md:text-5xl font-black text-[#171717] mb-8 display-font">YOUR CART</h1>

  <?php if (session()->getFlashdata('cart_success')): ?>
    <div class="deal-flash success"><?= esc(session()->getFlashdata('cart_success')) ?></div>
  <?php endif; ?>
  <?php if (session()->getFlashdata('cart_error')): ?>
    <div class="deal-flash error"><?= esc(session()->getFlashdata('cart_error')) ?></div>
  <?php endif; ?>

  <?php if (! empty($hasIncompleteDeals)): ?>
    <div class="cart-deal-warning">
      <strong>Your deal is not complete yet.</strong>
      <span>Select the remaining required items before checkout.</span>
    </div>
  <?php endif; ?>

  <div class="grid md:grid-cols-3 gap-8">
    <div class="md:col-span-2 space-y-5" id="cart-items">
      <?php foreach ($cart as $item): ?>
        <?php if (($item['source'] ?? '') === 'deal'): ?>
          <?php
            $progress = $item['progress'] ?? ['percent'=>0,'complete'=>false,'message'=>'','requirements'=>[]];
            $next = $progress['next'] ?? null;
            $nextCategory = trim((string) ($next['category_slug'] ?? ''));
            $continueUrl = base_url('menu') . ($nextCategory !== '' ? '?category=' . urlencode($nextCategory) : '');
          ?>
          <article class="cart-deal-card <?= ! empty($progress['complete']) ? 'complete' : '' ?>">
            <div class="cart-deal-head">
              <div>
                <span class="cart-deal-badge"><?= esc($item['deal']['badge_text'] ?: 'CROSTABITE DEAL') ?></span>
                <h2><?= esc($item['deal']['title']) ?></h2>
                <p><?= esc($progress['message']) ?></p>
              </div>
              <div class="cart-deal-price">
                <span><?= esc($item['deal']['currency_symbol'] ?? '₹') ?></span><?= number_format((float) ($item['base_price'] ?? $item['unit']), 0) ?>
                <?php if ((float) ($item['extras_total'] ?? 0) > 0): ?>
                  <small>+ ₹<?= number_format((float) $item['extras_total'], 0) ?> toppings</small>
                <?php endif; ?>
              </div>
            </div>

            <div class="cart-deal-progress"><span style="width:<?= (int) ($progress['percent'] ?? 0) ?>%"></span></div>

            <div class="cart-deal-requirements">
              <?php foreach (($progress['requirements'] ?? []) as $requirement): ?>
                <section class="cart-deal-requirement <?= ! empty($requirement['complete']) ? 'done' : '' ?>">
                  <div class="cart-deal-req-title">
                    <div>
                      <strong><?= esc($requirement['label']) ?></strong>
                      <small><?= (int) $requirement['selected_count'] ?>/<?= (int) $requirement['required_qty'] ?> selected<?php if (! empty($requirement['size_label'])): ?> · <?= esc($requirement['size_label']) ?><?php endif; ?></small>
                    </div>
                    <span><?= ! empty($requirement['complete']) ? '✓ Complete' : ((int) $requirement['remaining'] . ' left') ?></span>
                  </div>

                  <?php if (! empty($requirement['selections'])): ?>
                    <div class="cart-deal-selections">
                      <?php foreach ($requirement['selections'] as $selection): ?>
                        <div>
                          <img src="<?= esc($selection['image'] ?: 'https://images.unsplash.com/photo-1579751626657-72bc17010498?w=100&h=100&fit=crop&auto=format') ?>" alt="<?= esc($selection['name']) ?>">
                          <p>
                            <strong><?= (int) $selection['qty'] ?> × <?= esc($selection['name']) ?></strong>
                            <small><?= esc($selection['size']) ?><?= ! empty($selection['crust']) ? ' · ' . esc($selection['crust']) : '' ?><?php if (! empty($selection['toppings'])): ?> · + <?= esc(implode(', ', $selection['toppings'])) ?><?php endif; ?></small>
                          </p>
                        </div>
                      <?php endforeach; ?>
                    </div>
                  <?php endif; ?>
                </section>
              <?php endforeach; ?>
            </div>

            <div class="cart-deal-actions">
              <?php if (empty($progress['complete'])): ?>
                <a href="<?= esc($continueUrl) ?>">Continue Selecting</a>
              <?php else: ?>
                <span class="deal-complete-label">Deal Complete ✓</span>
              <?php endif; ?>
              <form method="post" action="<?= base_url('cart/deal/cancel') ?>" onsubmit="return confirm('Remove this deal and all selected items?');">
                <?= csrf_field() ?>
                <input type="hidden" name="deal_key" value="<?= esc($item['key']) ?>">
                <button type="submit">Remove Deal</button>
              </form>
            </div>
          </article>
        <?php else: ?>
          <div class="cart-item bg-white rounded-2xl shadow-sm p-4 flex gap-4" data-key="<?= esc($item['key']) ?>" data-unit="<?= esc((string) $item['unit']) ?>">
            <div class="w-20 h-20 bg-amber-50 rounded-xl overflow-hidden flex-shrink-0"><img src="<?= esc($imageUrl($item)) ?>" alt="<?= esc($item['pizza']['name']) ?>" class="w-full h-full object-cover"></div>
            <div class="flex-1 min-w-0">
              <div class="flex justify-between gap-3">
                <div>
                  <h3 class="font-bold text-[#171717]"><?= esc($item['pizza']['name']) ?></h3>
                  <p class="text-xs text-gray-400 mt-1"><?= esc($item['size']) ?><?= ! empty($item['crust']) ? ' · ' . esc($item['crust']) : '' ?></p>
                  <?php if (! empty($item['toppings'])): ?><p class="text-xs text-gray-400 mt-1">+ <?= esc(implode(', ', $item['toppings'])) ?></p><?php endif; ?>
                </div>
                <button type="button" class="cart-remove text-gray-300 hover:text-red-500"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
              </div>
              <div class="flex items-center justify-between mt-4">
                <div class="flex items-center gap-3"><button type="button" class="cart-qty-minus w-8 h-8 rounded-full border flex items-center justify-center hover:border-[#E6392F]"><i data-lucide="minus" class="w-3.5 h-3.5"></i></button><span class="cart-qty font-bold w-5 text-center"><?= (int)$item['qty'] ?></span><button type="button" class="cart-qty-plus w-8 h-8 rounded-full bg-[#E6392F] text-white flex items-center justify-center"><i data-lucide="plus" class="w-3.5 h-3.5"></i></button></div>
                <span class="cart-line-total font-black text-[#171717]">₹<?= number_format((float)$item['unit']*(int)$item['qty'], 0) ?></span>
              </div>
            </div>
          </div>
        <?php endif; ?>
      <?php endforeach; ?>
    </div>

    <div>
      <div class="bg-white rounded-2xl shadow-sm p-6 sticky top-24">
        <h3 class="font-bold text-[#171717] text-lg mb-5">Order Summary</h3>
        <div class="space-y-2 mb-4 max-h-52 overflow-y-auto" id="cart-summary-lines">
          <?php foreach ($cart as $item): ?>
            <?php if (($item['source'] ?? '') === 'deal'): ?>
              <div class="flex justify-between text-sm gap-2 py-1">
                <span class="text-gray-500 truncate"><?= esc($item['deal']['title']) ?></span>
                <span class="font-medium text-[#171717]">₹<?= number_format((float)$item['unit'], 0) ?></span>
              </div>
            <?php else: ?>
              <div class="flex justify-between text-sm gap-2" data-summary-key="<?= esc($item['key']) ?>"><span class="text-gray-500 truncate"><?= esc($item['pizza']['name']) ?> × <span class="summary-qty"><?= (int)$item['qty'] ?></span></span><span class="summary-price font-medium text-[#171717]">₹<?= number_format((float)$item['unit']*(int)$item['qty'], 0) ?></span></div>
            <?php endif; ?>
          <?php endforeach; ?>
        </div>
        <div class="border-t border-dashed border-gray-100 pt-3 space-y-2 text-sm">
          <div class="flex justify-between text-gray-400"><span>Subtotal</span><span id="cart-subtotal">₹<?= number_format($totals['subtotal'], 0) ?></span></div>
          <div class="flex justify-between text-gray-400"><span>Delivery</span><span id="cart-delivery">₹<?= number_format($totals['delivery'], 0) ?></span></div>
          <div class="flex justify-between text-gray-400"><span>Tax (5%)</span><span id="cart-tax">₹<?= number_format($totals['tax'], 0) ?></span></div>
          <div id="cart-discount-row" class="<?= $totals['discount'] > 0 ? '' : 'hidden' ?> flex justify-between text-green-600"><span>Discount</span><span id="cart-discount">-₹<?= number_format($totals['discount'], 0) ?></span></div>
        </div>
        <div class="border-t mt-4 pt-4 flex justify-between font-black text-[#171717] text-2xl mb-5 display-font"><span>Total</span><span id="cart-total">₹<?= number_format($totals['total'], 0) ?></span></div>
        <div class="flex gap-2 mb-2"><input id="promo-code" value="<?= esc($promoCode) ?>" placeholder="Promo code" class="flex-1 border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-[#E6392F]"><button id="promo-apply" type="button" class="bg-[#171717] text-white px-4 py-2 rounded-xl text-sm font-semibold">Apply</button></div>
        <p id="promo-message" class="text-xs mb-4 text-gray-500"></p>

        <?php if (! empty($hasIncompleteDeals)): ?>
          <button type="button" disabled class="w-full bg-gray-200 text-gray-500 font-black rounded-full py-4 cursor-not-allowed display-font">Complete Deal First</button>
          <p class="text-xs text-center text-[#E6392F] mt-3 font-semibold">Choose the remaining deal items before checkout.</p>
        <?php else: ?>
          <a href="<?= base_url('checkout') ?>" class="block text-center w-full bg-[#E6392F] text-white font-black rounded-full py-4 hover:bg-[#cc2f27] display-font">Proceed to Checkout →</a>
          <p class="text-xs text-center text-gray-400 mt-3 flex items-center justify-center gap-1"><i data-lucide="shield" class="w-3 h-3"></i>Secure payment guaranteed</p>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>
<?= $this->endSection() ?>
