<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $stages=['Order Confirmed','Preparing','Out for Delivery','Delivered']; $currentStage=1; ?>
<div class="max-w-2xl mx-auto px-4 py-16 text-center">
  <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6 shadow-lg"><i data-lucide="check" class="w-12 h-12 text-green-600"></i></div>
  <h1 class="text-4xl md:text-5xl font-black text-[#171717] mb-2 display-font">ORDER CONFIRMED!</h1><p class="text-gray-400 mb-1 text-sm">Order #<?= esc($order['orderNum']) ?></p><p class="text-gray-600 mb-8 leading-relaxed">Our pizzaiolos are already at work. Estimated delivery: <strong class="text-[#E6392F]">30–40 minutes</strong></p>
  <div class="bg-white rounded-2xl shadow-sm p-6 mb-6 text-left"><h3 class="font-bold text-[#171717] mb-8 text-center">Live Order Tracking</h3><div class="relative"><div class="absolute top-4 left-0 right-0 h-0.5 bg-gray-100"><div class="h-full bg-[#E6392F]" style="width:33.333%"></div></div><div class="relative flex justify-between"><?php foreach ($stages as $index=>$stage): ?><div class="flex flex-col items-center gap-3"><div class="w-8 h-8 rounded-full border-2 flex items-center justify-center z-10 <?= $index <= $currentStage ? 'bg-[#E6392F] border-[#E6392F]' : 'bg-white border-gray-200' ?>"><?php if($index <= $currentStage): ?><i data-lucide="check" class="w-4 h-4 text-white"></i><?php else: ?><div class="w-2 h-2 rounded-full bg-gray-200"></div><?php endif; ?></div><span class="text-xs font-medium text-center max-w-[64px] leading-tight <?= $index <= $currentStage ? 'text-[#E6392F]' : 'text-gray-300' ?>"><?= esc($stage) ?></span></div><?php endforeach; ?></div></div></div>
  <div class="bg-white rounded-2xl shadow-sm p-6 mb-6 text-left"><h3 class="font-bold text-[#171717] mb-4">Your Order</h3><?php foreach ($order['cart'] as $item): ?>
      <?php if (($item['source'] ?? '') === 'deal'): ?>
        <div class="py-3 border-b border-gray-50 last:border-0 text-sm">
          <div class="flex justify-between gap-3"><span class="font-bold text-[#171717]"><?= esc($item['deal']['title']) ?></span><span class="font-medium text-[#171717]">₹<?= number_format((float)$item['unit'], 0) ?></span></div>
          <?php foreach (($item['requirements'] ?? []) as $requirement): ?>
            <?php foreach (($requirement['selections'] ?? []) as $selection): ?>
              <div class="text-xs text-gray-400 mt-1">↳ <?= (int)$selection['qty'] ?> × <?= esc($selection['name']) ?><?= ! empty($selection['size']) ? ' · ' . esc($selection['size']) : '' ?></div>
            <?php endforeach; ?>
          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <div class="flex justify-between py-2 border-b border-gray-50 last:border-0 text-sm"><span class="text-gray-500"><?= esc($item['pizza']['name']) ?> × <?= (int)$item['qty'] ?> (<?= esc($item['size']) ?>)</span><span class="font-medium text-[#171717]">₹<?= number_format($item['unit']*$item['qty']) ?></span></div>
      <?php endif; ?>
    <?php endforeach; ?><div class="flex justify-between font-black text-[#171717] mt-4 text-xl display-font"><span>Total Paid</span><span>₹<?= number_format($order['totals']['total']) ?></span></div></div>
  <div class="flex flex-col sm:flex-row gap-3"><button type="button" class="flex-1 bg-[#E6392F] text-white font-bold rounded-full py-4 hover:bg-[#cc2f27]">Track My Order</button><a href="<?= base_url('/') ?>" class="flex-1 border-2 border-gray-200 text-gray-600 font-semibold rounded-full py-4 hover:border-[#171717]">Back to Home</a></div>
</div>
<?= $this->endSection() ?>
