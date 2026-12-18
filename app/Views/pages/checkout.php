<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php if (!$cart): ?><div class="max-w-lg mx-auto px-4 py-24 text-center"><div class="text-7xl mb-5">🛒</div><h1 class="text-4xl font-black mb-3 display-font">YOUR CART IS EMPTY</h1><a href="<?= base_url('menu') ?>" class="inline-block bg-[#E6392F] text-white rounded-full px-8 py-3 font-bold">Browse Menu</a></div>
<?php else: ?>
<div class="max-w-7xl mx-auto px-4 py-10"><div class="mb-8"><p class="text-[#E6392F] font-semibold text-xs uppercase tracking-widest">Checkout</p><h1 class="text-4xl md:text-5xl font-black text-[#171717] display-font">COMPLETE YOUR ORDER</h1></div>
<?php if (session()->getFlashdata('checkout_error')): ?><div class="mb-5 bg-red-50 text-red-700 border border-red-200 rounded-xl px-4 py-3 text-sm"><?= esc(session()->getFlashdata('checkout_error')) ?></div><?php endif; ?>
<form method="post" action="<?= base_url('checkout/place-order') ?>" class="grid lg:grid-cols-3 gap-8">
  <?= csrf_field() ?>
  <div class="lg:col-span-2 space-y-6">
    <div class="bg-white rounded-2xl shadow-sm p-6"><h3 class="font-bold text-[#171717] text-lg mb-5">Customer Details</h3><div class="grid grid-cols-2 gap-4">
      <div><label class="form-label">First Name</label><input required name="first_name" value="<?= esc(old('first_name') ?? '') ?>" placeholder="Rahul" class="form-input"></div><div><label class="form-label">Last Name</label><input required name="last_name" value="<?= esc(old('last_name') ?? '') ?>" placeholder="Sharma" class="form-input"></div><div class="col-span-2"><label class="form-label">Email</label><input required name="email" value="<?= esc(old('email') ?? '') ?>" placeholder="rahul@example.com" type="email" class="form-input"></div><div class="col-span-2"><label class="form-label">Mobile Number</label><input required name="mobile" value="<?= esc(old('mobile') ?? '') ?>" placeholder="+91 98765 43210" type="tel" class="form-input"></div>
    </div></div>
    <div class="bg-white rounded-2xl shadow-sm p-6"><h3 class="font-bold text-[#171717] text-lg mb-5 flex items-center gap-2"><i data-lucide="map-pin" class="w-5 h-5 text-[#E6392F]"></i> Delivery Address</h3><div class="space-y-4"><div><label class="form-label">Flat / House Number</label><input required name="house" value="<?= esc(old('house') ?? '') ?>" placeholder="Flat 12B, Marina Tower" class="form-input"></div><div><label class="form-label">Street / Area</label><input required name="area" value="<?= esc(old('area') ?? '') ?>" placeholder="Linking Road, Bandra West" class="form-input"></div><div class="grid grid-cols-2 gap-4"><div><label class="form-label">City</label><input required name="city" value="<?= esc(old('city') ?? '') ?>" placeholder="Mumbai" class="form-input"></div><div><label class="form-label">PIN Code</label><input required name="pincode" value="<?= esc(old('pincode') ?? '') ?>" placeholder="400050" class="form-input"></div></div><div><label class="form-label">Delivery Instructions (optional)</label><input name="instructions" value="<?= esc(old('instructions') ?? '') ?>" placeholder="Leave at door, call on arrival..." class="form-input"></div></div></div>
    <div class="bg-white rounded-2xl shadow-sm p-6"><h3 class="font-bold text-[#171717] text-lg mb-5">Payment Method</h3><div class="space-y-3">
      <?php foreach ([['UPI','UPI','📲'],['Card','Credit / Debit Card','💳'],['COD','Cash on Delivery','💵'],['Wallet','Wallet','👛']] as [$id,$label,$icon]): ?><label class="payment-option flex items-center gap-3 border-2 rounded-xl p-4 cursor-pointer transition-all <?= (old('payment') ?: 'UPI') === $id ? 'border-[#E6392F] bg-[#FFF0EE]' : 'border-gray-200 hover:border-gray-300' ?>"><input type="radio" name="payment" value="<?= $id ?>" <?= (old('payment') ?: 'UPI') === $id ? 'checked' : '' ?> class="accent-[#E6392F]"><span class="text-xl"><?= $icon ?></span><span class="font-medium text-[#171717] text-sm"><?= $label ?></span></label><?php endforeach; ?>
    </div></div>
  </div>
  <div><div class="bg-white rounded-2xl shadow-sm p-6 sticky top-24"><h3 class="font-bold text-[#171717] text-lg mb-4">Order Summary</h3><div class="space-y-2 mb-4 max-h-48 overflow-y-auto"><?php foreach ($cart as $item): ?>
        <?php if (($item['source'] ?? '') === 'deal'): ?>
          <div class="py-2 border-b border-gray-50 last:border-0">
            <div class="flex justify-between text-sm gap-2">
              <span class="font-bold text-[#171717]"><?= esc($item['deal']['title']) ?></span>
              <span class="font-medium text-[#171717] flex-shrink-0">₹<?= number_format((float)$item['unit'], 0) ?></span>
            </div>
            <?php foreach (($item['requirements'] ?? []) as $requirement): ?>
              <?php foreach (($requirement['selections'] ?? []) as $selection): ?>
                <div class="text-xs text-gray-400 mt-1 pl-2">↳ <?= (int)$selection['qty'] ?> × <?= esc($selection['name']) ?><?= ! empty($selection['size']) ? ' · ' . esc($selection['size']) : '' ?></div>
              <?php endforeach; ?>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <div class="flex justify-between text-sm gap-2 py-1"><span class="text-gray-500 truncate"><?= esc($item['pizza']['name']) ?> × <?= (int)$item['qty'] ?> (<?= esc($item['size']) ?>)</span><span class="font-medium text-[#171717] flex-shrink-0">₹<?= number_format($item['unit']*$item['qty']) ?></span></div>
        <?php endif; ?>
      <?php endforeach; ?></div><div class="border-t border-dashed border-gray-100 pt-3 space-y-2 text-sm mb-4"><div class="flex justify-between text-gray-400"><span>Subtotal</span><span>₹<?= number_format($totals['subtotal']) ?></span></div><div class="flex justify-between text-gray-400"><span>Delivery</span><span>₹<?= number_format($totals['delivery']) ?></span></div><div class="flex justify-between text-gray-400"><span>Tax (5%)</span><span>₹<?= number_format($totals['tax']) ?></span></div><?php if ($totals['discount'] > 0): ?><div class="flex justify-between text-green-600"><span>Discount</span><span>-₹<?= number_format($totals['discount']) ?></span></div><?php endif; ?></div><div class="flex justify-between font-black text-[#171717] text-2xl mb-5 display-font"><span>Total</span><span>₹<?= number_format($totals['total']) ?></span></div><button type="submit" class="w-full bg-[#E6392F] text-white font-black rounded-full py-4 hover:bg-[#cc2f27] active:scale-95 transition-all display-font">Place Order 🔥</button></div></div>
</form></div>
<?php endif; ?>
<?= $this->endSection() ?>
