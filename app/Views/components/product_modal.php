<div id="product-modal" class="hidden fixed inset-0 z-50 items-end md:items-center justify-center">
  <button type="button" id="product-modal-backdrop" class="absolute inset-0 bg-black/65 backdrop-blur-sm" aria-label="Close product modal"></button>
  <div class="relative bg-white w-full md:max-w-2xl md:rounded-3xl rounded-t-3xl max-h-[92vh] overflow-y-auto shadow-2xl">
    <div class="relative h-56 md:h-64 overflow-hidden rounded-t-3xl bg-[#f4eadc]">
      <img id="modal-image" src="" alt="" class="w-full h-full object-cover">
      <button type="button" id="product-modal-close" class="absolute top-4 right-4 bg-white/95 rounded-full p-2 shadow" aria-label="Close"><i data-lucide="x" class="w-5 h-5"></i></button>
      <div id="modal-veg-badge" class="absolute top-4 left-4"></div>
    </div>
    <div class="p-6">
      <div id="modal-category" class="text-[#E88B25] text-[10px] uppercase tracking-[0.16em] font-black mb-1"></div>
      <h2 id="modal-name" class="text-3xl md:text-4xl font-black text-[#171717] display-font uppercase leading-none"></h2>
      <div id="modal-rating-wrap" class="hidden items-center gap-2 mt-2 mb-3"><div id="modal-stars" class="flex items-center gap-0.5"></div><span id="modal-rating-text" class="text-sm text-gray-400"></span></div>
      <p id="modal-desc" class="text-gray-500 text-sm mt-3 mb-4 leading-relaxed"></p>
      <div id="modal-tags" class="flex flex-wrap gap-2 mb-5"></div>

      <div class="mb-5">
        <div class="flex items-center justify-between gap-4 mb-2">
          <p class="font-bold text-sm">Choose Size & Crust</p>
          <span class="text-[11px] text-gray-400">Prices come from Admin</span>
        </div>
        <div id="modal-variants" class="grid grid-cols-1 sm:grid-cols-2 gap-2"></div>
        <div id="modal-variant-empty" class="hidden mt-2 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
          No active size/price is configured for this product. Add at least one active variant from Admin → Products → Edit Product.
        </div>
      </div>

      <div id="modal-toppings-wrap" class="mb-6">
        <div class="flex items-center justify-between gap-4 mb-2">
          <p class="font-bold text-sm">Extra Toppings</p>
          <span class="text-[11px] text-gray-400">Optional</span>
        </div>
        <div id="modal-toppings" class="flex flex-wrap gap-2"></div>
      </div>

      <div class="flex items-center justify-between border-t pt-4 gap-4">
        <div class="flex items-center gap-3">
          <button type="button" id="modal-qty-minus" class="w-9 h-9 rounded-full border-2 flex items-center justify-center"><i data-lucide="minus" class="w-4 h-4"></i></button>
          <span id="modal-qty" class="font-black text-lg w-6 text-center">1</span>
          <button type="button" id="modal-qty-plus" class="w-9 h-9 rounded-full bg-[#E6392F] text-white flex items-center justify-center"><i data-lucide="plus" class="w-4 h-4"></i></button>
        </div>
        <button type="button" id="modal-add-cart" class="bg-[#E6392F] text-white font-black rounded-full px-6 md:px-7 py-3 text-sm disabled:opacity-50 disabled:cursor-not-allowed">Add to Cart — ₹0</button>
      </div>
      <p id="modal-message" class="text-xs mt-3"></p>
    </div>
  </div>
</div>
