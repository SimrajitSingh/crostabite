(() => {
  const sidebar = document.getElementById('adminSidebar');
  document.querySelectorAll('[data-sidebar-toggle]').forEach(btn => btn.addEventListener('click', () => sidebar?.classList.toggle('open')));
  document.querySelectorAll('form[data-confirm]').forEach(form => form.addEventListener('submit', e => { if (!confirm(form.dataset.confirm || 'Are you sure?')) e.preventDefault(); }));
  const rows = document.querySelector('[data-variant-rows]');
  const add = document.querySelector('[data-add-variant]');
  const reindex = () => {
    if (!rows) return;
    [...rows.querySelectorAll('.variant-row')].forEach((row, i) => {
      const radio = row.querySelector('input[type="radio"][name="default_variant"]');
      if (radio) radio.value = i;
      const active = row.querySelector('input[type="checkbox"][name^="variant_active"]');
      if (active) active.name = `variant_active[${i}]`;
    });
  };
  const bindRemove = root => root.querySelectorAll('[data-remove-variant]').forEach(btn => {
    btn.onclick = () => {
      if (!rows || rows.querySelectorAll('.variant-row').length <= 1) return;
      btn.closest('.variant-row')?.remove();
      reindex();
    };
  });
  if (rows) bindRemove(rows);
  if (add && rows) add.addEventListener('click', () => {
    const index = rows.querySelectorAll('.variant-row').length;
    const div = document.createElement('div');
    div.className = 'variant-row';
    div.innerHTML = `<input type="hidden" name="variant_id[]" value="0"><label class="radio-only"><input type="radio" name="default_variant" value="${index}"></label><input name="variant_name[]" value="Medium - Classic" required><input name="size_name[]" value="Medium"><input name="crust_name[]" value="Classic"><input name="sku[]" value=""><input type="number" min="0" step="0.01" name="price[]" value="" required><input type="number" min="0" step="0.01" name="compare_price[]" value=""><label class="checkbox-only"><input type="checkbox" name="variant_active[${index}]" value="1" checked></label><button type="button" class="icon-btn danger" data-remove-variant>×</button>`;
    rows.appendChild(div);
    bindRemove(div);
    reindex();
  });
})();

// Deal item builder and live card preview
(() => {
  const container = document.getElementById('deal-items');
  const addButton = document.getElementById('add-deal-item');
  const template = document.getElementById('deal-item-template');

  const bindDealRemove = (root = document) => {
    root.querySelectorAll('.deal-item-remove').forEach(button => {
      if (button.dataset.bound === '1') return;
      button.dataset.bound = '1';
      button.addEventListener('click', () => {
        const rows = container?.querySelectorAll('[data-deal-item-row]') || [];
        if (rows.length <= 1) {
          const row = button.closest('[data-deal-item-row]');
          row?.querySelectorAll('input:not([type="checkbox"]), select').forEach(el => {
            if (el.tagName === 'SELECT') el.selectedIndex = 0;
            else if (el.name.includes('[quantity]')) el.value = '1';
            else el.value = '';
          });
          row?.querySelectorAll('input[type="checkbox"]').forEach(el => el.checked = false);
          return;
        }
        button.closest('[data-deal-item-row]')?.remove();
        renumberDealRows();
      });
    });
  };

  const renumberDealRows = () => {
    if (!container) return;
    [...container.querySelectorAll('[data-deal-item-row]')].forEach((row, index) => {
      const number = row.querySelector('.deal-item-number');
      if (number) number.textContent = String(index + 1);
      row.querySelectorAll('[name]').forEach(field => {
        field.name = field.name.replace(/items\[\d+\]/, `items[${index}]`);
      });
    });
  };

  if (container) bindDealRemove(container);

  if (container && addButton && template) {
    addButton.addEventListener('click', () => {
      const index = container.querySelectorAll('[data-deal-item-row]').length;
      const wrapper = document.createElement('div');
      wrapper.innerHTML = template.innerHTML
        .replaceAll('__INDEX__', String(index))
        .replaceAll('__NUMBER__', String(index + 1));
      const row = wrapper.firstElementChild;
      if (!row) return;
      container.appendChild(row);
      bindDealRemove(row);
      renumberDealRows();
    });
  }

  const preview = document.getElementById('deal-preview');
  if (!preview) return;

  const form = preview.closest('form');
  if (!form) return;

  const get = name => form.querySelector(`[name="${name}"]`);
  const refreshPreview = () => {
    const bg = get('card_background_color')?.value || '#111111';
    const text = get('card_text_color')?.value || '#FFFFFF';
    const border = get('card_border_color')?.value || '#FFFFFF';
    preview.style.setProperty('--deal-bg', bg);
    preview.style.setProperty('--deal-text', text);
    preview.style.setProperty('--deal-border', border);

    const currency = get('currency_symbol')?.value || '₹';
    const price = get('fixed_price')?.value || '0';
    const title = get('title')?.value || 'Your Deal';
    const terms = get('terms_text')?.value || '*terms apply';

    const priceBox = preview.querySelector('.deal-preview-price');
    if (priceBox) priceBox.innerHTML = `${escapeHtml(currency)}<strong>${escapeHtml(price)}</strong>`;
    const titleBox = preview.querySelector('h4');
    if (titleBox) titleBox.textContent = title;
    const small = preview.querySelector('small');
    if (small) small.textContent = terms;

    const itemLabels = [...form.querySelectorAll('[name$="[item_label]"]')]
      .map(el => el.value.trim())
      .filter(Boolean)
      .slice(0, 4);
    const p = preview.querySelector('p');
    if (p) p.textContent = itemLabels.length ? itemLabels.join(' • ') : 'Deal item lines will appear here.';
  };

  const escapeHtml = value => String(value)
    .replaceAll('&', '&amp;')
    .replaceAll('<', '&lt;')
    .replaceAll('>', '&gt;')
    .replaceAll('"', '&quot;')
    .replaceAll("'", '&#039;');

  form.addEventListener('input', refreshPreview);
  form.addEventListener('change', refreshPreview);
  refreshPreview();
})();
