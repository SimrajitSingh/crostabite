<?php
$image = $product['imageUrl'] ?? '';
$foodType = $product['foodType'] ?? 'veg';
$isVeg = in_array($foodType, ['veg', 'vegan'], true);
$price = $product['minPrice'] ?? null;
$productId = (int) ($product['id'] ?? 0);
$isDealEligible = ! empty($dealRequirement) && ! empty($activeDeal);
?>
<article class="menu-product-card bg-white rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden group border <?= $isDealEligible ? 'deal-eligible-card' : 'border-black/5' ?>">
  <div class="relative overflow-hidden bg-[#f4eadc] h-56">
    <img src="<?= esc($image) ?>" alt="<?= esc($product['name'] ?? '') ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" loading="lazy">

    <div class="absolute top-3 left-3 bg-white/95 rounded-lg px-2 py-1 shadow-sm flex items-center gap-1.5">
      <span class="w-4 h-4 border-2 rounded-sm flex items-center justify-center <?= $isVeg ? 'border-green-600' : 'border-red-600' ?>">
        <span class="w-2 h-2 rounded-full <?= $isVeg ? 'bg-green-600' : 'bg-red-600' ?>"></span>
      </span>
      <span class="text-[10px] font-black uppercase tracking-wide <?= $isVeg ? 'text-green-700' : 'text-red-700' ?>">
        <?= esc(str_replace('_', ' ', $foodType)) ?>
      </span>
    </div>

    <?php if ($isDealEligible): ?>
      <div class="deal-card-match">Counts toward your deal</div>
    <?php endif; ?>
  </div>

  <div class="p-5">
    <div class="text-[10px] uppercase tracking-[0.16em] font-bold text-[#E88B25] mb-1.5"><?= esc($product['category'] ?? '') ?></div>
    <h3 class="font-black text-[#171717] text-xl display-font uppercase leading-none"><?= esc($product['name'] ?? '') ?></h3>
    <p class="text-gray-500 text-sm mt-2 line-clamp-2 min-h-[40px]"><?= esc($product['description'] ?? '') ?></p>

    <?php if ($isDealEligible): ?>
      <div class="deal-match-note">
        <strong><?= (int) ($dealRequirement['remaining'] ?? 1) ?> more <?= esc($dealRequirement['label'] ?? 'item') ?></strong>
        <?php if (! empty($dealRequirement['size_label'])): ?>
          <span>Choose <?= esc($dealRequirement['size_label']) ?> size</span>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <div class="flex items-end justify-between mt-5 gap-3">
      <div>
        <?php if ($price !== null): ?>
          <span class="text-[10px] text-gray-400 uppercase tracking-wide">Starts at</span>
          <div class="text-[#E6392F] font-black text-2xl">₹<?= number_format((float) $price, 0) ?></div>
        <?php else: ?>
          <div class="text-sm font-semibold text-gray-400">Price unavailable</div>
        <?php endif; ?>
      </div>

      <button
        type="button"
        class="<?= $isDealEligible ? 'deal-add-button' : 'bg-[#E6392F] hover:bg-[#c92e27] text-white rounded-full px-5 py-2.5 text-sm font-bold transition-colors' ?>"
        onclick="document.getElementById('product-dialog-<?= $productId ?>').showModal(); document.body.style.overflow='hidden';"
      >
        <?= $isDealEligible ? '+ Add to Deal' : '+ Add' ?>
      </button>
    </div>
  </div>
</article>
