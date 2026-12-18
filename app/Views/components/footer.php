<footer class="crostabite-footer">
  <div class="max-w-7xl mx-auto px-4 py-14 grid grid-cols-1 md:grid-cols-4 gap-10">
    <div>
      <a href="<?= base_url('/') ?>" class="crostabite-brand crostabite-footer-brand">
        <img  class="h-20" src="<?= base_url('/assets/images/logo.png') ?>">
      </a>
      <p class="text-gray-400 text-sm leading-relaxed mt-4">Handcrafted pizzas made fresh in our kitchen, delivered hot to your door.</p>
      <div class="flex gap-3 mt-5">
        <?php foreach (['FB', 'IG', 'TW'] as $item): ?><div class="w-9 h-9 rounded-full bg-white/10 flex items-center justify-center text-xs font-bold hover:bg-[#ff9d38] hover:text-[#111] transition-colors"><?= $item ?></div><?php endforeach; ?>
      </div>
    </div>

    <div>
      <h4 class="font-bold mb-4 text-xs uppercase tracking-widest text-gray-400">Quick Links</h4>
      <ul class="space-y-2">
        <?php foreach (['home' => '', 'menu' => 'menu', 'offers' => 'offers', 'about' => 'about', 'contact' => 'contact'] as $label => $path): ?>
          <li><a class="text-gray-400 hover:text-[#ff9d38] text-sm capitalize" href="<?= $path === '' ? base_url('/') : base_url($path) ?>"><?= $label ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>

    <div>
      <h4 class="font-bold mb-4 text-xs uppercase tracking-widest text-gray-400">Contact</h4>
      <ul class="space-y-3 text-gray-400 text-sm">
        <li class="flex items-center gap-2"><i data-lucide="phone" class="w-4 h-4"></i> +91 98765 43210</li>
        <li class="flex items-center gap-2"><i data-lucide="mail" class="w-4 h-4"></i> hello@crostabite.in</li>
        <li class="flex items-center gap-2"><i data-lucide="map-pin" class="w-4 h-4"></i> Delivers across Mumbai</li>
      </ul>
    </div>

    <div>
      <h4 class="font-bold mb-4 text-xs uppercase tracking-widest text-gray-400">Hours</h4>
      <div class="flex items-center gap-2 text-gray-400 text-sm"><i data-lucide="clock" class="w-4 h-4"></i> Mon – Sun</div>
      <p class="text-gray-400 text-sm ml-6">11:00 AM – 11:30 PM</p>
      <div class="mt-5 crostabite-footer-offer">
        <p class="text-sm font-semibold">Free delivery above ₹499</p>
        <p class="text-xs opacity-75">Use code: <span class="font-black">CROSTALOVE</span></p>
      </div>
    </div>
  </div>
  <div class="border-t border-white/10 py-4 text-center text-gray-500 text-xs">© <?= date('Y') ?> Crostabite. Made fresh for pizza lovers.</div>
</footer>
