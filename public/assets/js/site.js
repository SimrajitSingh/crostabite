(() => {
  const cfg = window.CROSTABITE || {};
  const base = (cfg.baseUrl || '/').replace(/\/?$/, '/');
  const money = n => '₹' + Number(n || 0).toLocaleString('en-IN');
  const post = async (path, data) => {
    const body = new URLSearchParams();
    const csrfName = document.querySelector('meta[name="csrf-name"]')?.content;
    const csrfHash = document.querySelector('meta[name="csrf-hash"]')?.content;
    if (csrfName && csrfHash) body.append(csrfName, csrfHash);
    Object.entries(data || {}).forEach(([key, value]) => {
      if (Array.isArray(value)) value.forEach(v => body.append(key + '[]', v));
      else body.append(key, value);
    });
    const res = await fetch(base + path, { method: 'POST', headers: {'Content-Type':'application/x-www-form-urlencoded; charset=UTF-8','X-Requested-With':'XMLHttpRequest'}, body: body.toString() });
    const json = await res.json().catch(() => ({ok:false, message:'Unexpected server response.'}));
    if (!res.ok && json.ok !== false) json.ok = false;
    if (json.csrfHash) { const meta = document.querySelector('meta[name="csrf-hash"]'); if (meta) meta.content = json.csrfHash; }
    return json;
  };

  document.getElementById('mobile-menu-toggle')?.addEventListener('click', () => document.getElementById('mobile-menu')?.classList.toggle('hidden'));

  const badge = document.getElementById('cart-count-badge');
  const updateBadge = count => {
    if (!badge) return;
    count = Number(count || 0);
    badge.textContent = count > 9 ? '9+' : String(count);
    badge.classList.toggle('hidden', count <= 0);
  };

  const modal = document.getElementById('product-modal');
  let state = null;
  const pizzaById = id => (cfg.pizzas || []).find(p => Number(p.id) === Number(id));
  const imageUrl = (id,w=800,h=400) => `https://images.unsplash.com/${id}?w=${w}&h=${h}&fit=crop&auto=format`;
  const unitPrice = () => state ? Number(state.pizza.basePrice) + Number(cfg.sizeAdd?.[state.size] || 0) + Number(cfg.crustAdd?.[state.crust] || 0) + state.toppings.length * Number(cfg.toppingPrice || 40) : 0;

  function starHtml(rating) {
    const rounded = Math.round(Number(rating));
    return [1,2,3,4,5].map(i => `<svg viewBox="0 0 24 24" class="w-3.5 h-3.5 ${i<=rounded?'fill-yellow-400 text-yellow-400':'fill-gray-200 text-gray-200'}" fill="currentColor" stroke="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01z"></path></svg>`).join('');
  }
  function vegBadge(veg) { return `<div class="w-5 h-5 border-2 rounded-sm flex items-center justify-center flex-shrink-0 ${veg?'border-green-600':'border-red-600'}"><div class="w-2.5 h-2.5 rounded-full ${veg?'bg-green-600':'bg-red-600'}"></div></div>`; }

  function renderModal() {
    if (!state) return;
    const p = state.pizza;
    document.getElementById('modal-image').src = imageUrl(p.img);
    document.getElementById('modal-image').alt = p.name;
    document.getElementById('modal-name').textContent = p.name;
    document.getElementById('modal-stars').innerHTML = starHtml(p.rating);
    document.getElementById('modal-rating-text').textContent = `${p.rating} · ${Number(p.reviews).toLocaleString('en-IN')} reviews`;
    document.getElementById('modal-desc').textContent = p.desc;
    document.getElementById('modal-veg-badge').innerHTML = vegBadge(Boolean(p.veg));
    document.getElementById('modal-ingredients').innerHTML = (p.ingredients || []).map(x => `<span class="text-xs bg-[#FFF8F0] border border-amber-100 text-gray-500 px-2.5 py-1 rounded-full">${escapeHtml(x)}</span>`).join('');
    document.getElementById('modal-sizes').innerHTML = (cfg.sizes || []).map(s => `<button type="button" data-size="${escapeHtml(s)}" class="modal-size border-2 rounded-xl py-2.5 text-sm ${state.size===s?'border-[#E6392F] bg-[#FFF0EE] text-[#E6392F]':'border-gray-200 text-gray-600'}">${escapeHtml(s)}<br><span class="text-xs text-gray-400">${escapeHtml(cfg.sizeInches?.[s] || '')}</span>${Number(cfg.sizeAdd?.[s]||0)>0?`<span class="text-xs text-[#E6392F]"> +₹${cfg.sizeAdd[s]}</span>`:''}</button>`).join('');
    document.getElementById('modal-crusts').innerHTML = (cfg.crusts || []).map(c => `<button type="button" data-crust="${escapeHtml(c)}" class="modal-crust border-2 rounded-xl py-2.5 text-xs ${state.crust===c?'border-[#E6392F] bg-[#FFF0EE] text-[#E6392F]':'border-gray-200 text-gray-600'}">${escapeHtml(c)}${Number(cfg.crustAdd?.[c]||0)>0?`<br><span class="text-[#E6392F]">+₹${cfg.crustAdd[c]}</span>`:''}</button>`).join('');
    document.getElementById('modal-toppings').innerHTML = (cfg.toppings || []).map(t => { const selected=state.toppings.includes(t); return `<button type="button" data-topping="${escapeHtml(t)}" class="modal-topping border-2 rounded-full px-3 py-1 text-xs flex items-center gap-1 ${selected?'border-[#E6392F] bg-[#E6392F] text-white':'border-gray-200 text-gray-600'}">${selected?'✓ ':''}${escapeHtml(t)}</button>`; }).join('');
    document.getElementById('modal-qty').textContent = state.qty;
    document.getElementById('modal-add-cart').textContent = `Add to Cart — ${money(unitPrice()*state.qty)}`;
    modal?.querySelectorAll('.modal-size').forEach(b=>b.addEventListener('click',()=>{state.size=b.dataset.size;renderModal();}));
    modal?.querySelectorAll('.modal-crust').forEach(b=>b.addEventListener('click',()=>{state.crust=b.dataset.crust;renderModal();}));
    modal?.querySelectorAll('.modal-topping').forEach(b=>b.addEventListener('click',()=>{const t=b.dataset.topping; state.toppings=state.toppings.includes(t)?state.toppings.filter(x=>x!==t):[...state.toppings,t];renderModal();}));
  }

  function openModal(id) {
    const pizza = pizzaById(id); if (!pizza || !modal) return;
    state = {pizza, size:'Medium', crust:'Classic', toppings:[], qty:1};
    renderModal(); modal.classList.remove('hidden'); modal.classList.add('flex'); document.body.style.overflow='hidden';
  }
  function closeModal() { modal?.classList.add('hidden'); modal?.classList.remove('flex'); document.body.style.overflow=''; state=null; }
  document.querySelectorAll('.pizza-card').forEach(card => card.addEventListener('click', e => { if (e.target.closest('.open-product-modal')) return; openModal(card.dataset.pizzaId); }));
  document.querySelectorAll('.open-product-modal').forEach(btn => btn.addEventListener('click', e => {e.stopPropagation(); openModal(btn.dataset.pizzaId);}));
  document.getElementById('product-modal-close')?.addEventListener('click', closeModal);
  document.getElementById('product-modal-backdrop')?.addEventListener('click', closeModal);
  document.getElementById('modal-qty-minus')?.addEventListener('click',()=>{if(state){state.qty=Math.max(1,state.qty-1);renderModal();}});
  document.getElementById('modal-qty-plus')?.addEventListener('click',()=>{if(state){state.qty+=1;renderModal();}});
  document.getElementById('modal-add-cart')?.addEventListener('click', async () => {
    if (!state) return; const btn=document.getElementById('modal-add-cart'); btn.disabled=true;
    const r=await post('cart/add',{pizza_id:state.pizza.id,size:state.size,crust:state.crust,toppings:state.toppings,qty:state.qty});
    btn.disabled=false; const msg=document.getElementById('modal-message');
    if (r.ok) { updateBadge(r.totals?.count); msg.textContent='Added to cart.'; msg.className='text-xs mt-3 text-green-600'; setTimeout(closeModal,450); }
    else { msg.textContent=r.message||'Could not add item.'; msg.className='text-xs mt-3 text-red-600'; }
  });

  function updateCartTotals(t) {
    if (!t) return; updateBadge(t.count);
    const map={ 'cart-subtotal':t.subtotal,'cart-delivery':t.delivery,'cart-tax':t.tax,'cart-total':t.total };
    Object.entries(map).forEach(([id,v])=>{const el=document.getElementById(id); if(el)el.textContent=money(v);});
    const dr=document.getElementById('cart-discount-row'), de=document.getElementById('cart-discount');
    if(dr){dr.classList.toggle('hidden', Number(t.discount||0)<=0); if(de)de.textContent='-'+money(t.discount);}
  }
  document.querySelectorAll('.cart-item').forEach(item => {
    const key=item.dataset.key, unit=Number(item.dataset.unit||0), qtyEl=item.querySelector('.cart-qty'), line=item.querySelector('.cart-line-total');
    const applyQty=async qty=>{qty=Math.max(1,qty); const r=await post('cart/update',{key,qty}); if(r.ok){qtyEl.textContent=qty; line.textContent=money(unit*qty); const s=document.querySelector(`[data-summary-key="${cssEscape(key)}"]`); if(s){s.querySelector('.summary-qty').textContent=qty; s.querySelector('.summary-price').textContent=money(unit*qty);} updateCartTotals(r.totals);}};
    item.querySelector('.cart-qty-minus')?.addEventListener('click',()=>applyQty(Number(qtyEl.textContent)-1));
    item.querySelector('.cart-qty-plus')?.addEventListener('click',()=>applyQty(Number(qtyEl.textContent)+1));
    item.querySelector('.cart-remove')?.addEventListener('click',async()=>{const r=await post('cart/remove',{key}); if(r.ok){item.remove(); document.querySelector(`[data-summary-key="${cssEscape(key)}"]`)?.remove(); updateCartTotals(r.totals); if(r.empty) location.reload();}});
  });
  document.getElementById('promo-apply')?.addEventListener('click', async ()=>{const code=document.getElementById('promo-code')?.value||''; const r=await post('cart/promo',{code}); const msg=document.getElementById('promo-message'); if(msg){msg.textContent=(r.ok?'✅ ':'❌ ')+(r.message||''); msg.className=`text-xs mb-4 ${r.ok?'text-green-600':'text-red-600'}`;} updateCartTotals(r.totals);});
  document.getElementById('promo-code')?.addEventListener('keydown',e=>{if(e.key==='Enter'){e.preventDefault();document.getElementById('promo-apply')?.click();}});

  document.querySelectorAll('.payment-option input').forEach(r=>r.addEventListener('change',()=>document.querySelectorAll('.payment-option').forEach(l=>{const checked=l.querySelector('input')?.checked;l.classList.toggle('border-[#E6392F]',checked);l.classList.toggle('bg-[#FFF0EE]',checked);l.classList.toggle('border-gray-200',!checked);})));  
  document.querySelectorAll('.faq-toggle').forEach(btn=>btn.addEventListener('click',()=>{const item=btn.closest('.faq-item'); const ans=item.querySelector('.faq-answer'); const icon=item.querySelector('.faq-icon'); const open=!ans.classList.contains('hidden'); document.querySelectorAll('.faq-answer').forEach(x=>x.classList.add('hidden')); document.querySelectorAll('.faq-icon').forEach(x=>x.classList.remove('rotate-180')); if(!open){ans.classList.remove('hidden');icon.classList.add('rotate-180');}}));
  document.querySelectorAll('.copy-offer-code').forEach(btn=>btn.addEventListener('click',async()=>{try{await navigator.clipboard.writeText(btn.dataset.code||''); const old=btn.innerHTML; btn.textContent='✓'; setTimeout(()=>{btn.innerHTML=old; if(window.lucide) lucide.createIcons();},900);}catch(e){}}));

  function escapeHtml(v){return String(v??'').replace(/[&<>'"]/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;',"'":'&#39;','"':'&quot;'}[c]));}
  function cssEscape(v){return window.CSS&&CSS.escape?CSS.escape(v):String(v).replace(/(["\\])/g,'\\$1');}
  if (window.lucide) lucide.createIcons();
})();
