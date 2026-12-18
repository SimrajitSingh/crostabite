<?php $imgUrl = $catalog->imageUrl($pizza['img']); ?>
<div class="pizza-card bg-white rounded-2xl shadow-sm hover:shadow-lg transition-all duration-300 overflow-hidden group cursor-pointer" data-pizza-id="<?= (int) $pizza['id'] ?>">
  <div class="relative overflow-hidden bg-amber-50 h-52">
    <img src="<?= esc($imgUrl) ?>" alt="<?= esc($pizza['name']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" loading="lazy">
    <div class="absolute top-3 left-3"><?= view('components/veg_badge', ['veg' => $pizza['veg']]) ?></div>
    <?php if ($pizza['category'] === 'Premium Pizzas'): ?>
      <div class="absolute top-3 right-3 bg-[#F7C948] text-[#171717] text-[10px] font-black px-2 py-0.5 rounded-full">PREMIUM</div>
    <?php endif; ?>
  </div>
  <div class="p-4">
    <div class="flex items-center gap-2 mb-1">
      <?= view('components/stars', ['rating' => $pizza['rating']]) ?>
      <span class="text-xs text-gray-400">(<?= number_format($pizza['reviews']) ?>)</span>
    </div>
    <h3 class="font-bold text-[#171717] text-lg"><?= esc($pizza['name']) ?></h3>
    <p class="text-gray-400 text-sm mt-1 line-clamp-2"><?= esc($pizza['desc']) ?></p>
    <div class="flex items-center justify-between mt-4">
      <div><span class="text-[10px] text-gray-400 uppercase">Starts at</span><div class="text-[#E6392F] font-black text-xl">₹<?= number_format($pizza['basePrice']) ?></div></div>
      <button type="button" class="open-product-modal bg-[#E6392F] text-white rounded-full px-5 py-2 text-sm font-semibold" data-pizza-id="<?= (int) $pizza['id'] ?>">+ Add</button>
    </div>
  </div>
</div>
