<div id="dynamic-menu-modal" class="fixed inset-0 items-end md:items-center justify-center" style="display:none; z-index:99999;" aria-hidden="true">
  <button type="button" id="dynamic-menu-backdrop" class="absolute inset-0 bg-black/70 backdrop-blur-sm" aria-label="Close product popup"></button>

  <div class="relative bg-white w-full md:max-w-2xl md:rounded-3xl rounded-t-3xl max-h-[92vh] overflow-y-auto shadow-2xl">
    <div class="relative h-56 md:h-64 overflow-hidden rounded-t-3xl bg-[#f4eadc]">
      <img id="dynamic-modal-image" src="" alt="" class="w-full h-full object-cover">
      <button type="button" id="dynamic-menu-close" class="absolute top-4 right-4 bg-white rounded-full w-10 h-10 shadow flex items-center justify-center text-xl font-bold" aria-label="Close">×</button>
      <div id="dynamic-modal-food-badge" class="absolute top-4 left-4"></div>
    </div>

    <div class="p-6">
      <div id="dynamic-modal-category" class="text-[#E88B25] text-[10px] uppercase tracking-[0.16em] font-black mb-1"></div>
      <h2 id="dynamic-modal-name" class="text-3xl md:text-4xl font-black text-[#171717] display-font uppercase leading-none"></h2>
      <p id="dynamic-modal-desc" class="text-gray-500 text-sm mt-3 mb-5 leading-relaxed"></p>

      <div class="mb-5">
        <div class="flex items-center justify-between gap-4 mb-2">
          <p class="font-bold text-sm">Choose Size & Crust</p>
          <span class="text-[11px] text-gray-400">Prices from Admin</span>
        </div>
        <div id="dynamic-modal-variants" class="grid grid-cols-1 sm:grid-cols-2 gap-2"></div>
        <div id="dynamic-modal-no-variants" class="hidden mt-2 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
          No active size/price is configured for this product. Add an active variant in Admin → Products → Edit.
        </div>
      </div>

      <div id="dynamic-modal-toppings-wrap" class="mb-6">
        <div class="flex items-center justify-between gap-4 mb-2">
          <p class="font-bold text-sm">Extra Toppings</p>
          <span class="text-[11px] text-gray-400">Optional</span>
        </div>
        <div id="dynamic-modal-toppings" class="flex flex-wrap gap-2"></div>
      </div>

      <div class="flex items-center justify-between border-t pt-4 gap-4">
        <div class="flex items-center gap-3">
          <button type="button" id="dynamic-qty-minus" class="w-9 h-9 rounded-full border-2 flex items-center justify-center font-bold">−</button>
          <span id="dynamic-qty" class="font-black text-lg w-6 text-center">1</span>
          <button type="button" id="dynamic-qty-plus" class="w-9 h-9 rounded-full bg-[#E6392F] text-white flex items-center justify-center font-bold">+</button>
        </div>

        <button type="button" id="dynamic-add-cart" class="bg-[#E6392F] text-white font-black rounded-full px-6 md:px-7 py-3 text-sm disabled:opacity-50 disabled:cursor-not-allowed">
          Add to Cart — ₹0
        </button>
      </div>

      <p id="dynamic-modal-message" class="text-xs mt-3"></p>
    </div>
  </div>
</div>
