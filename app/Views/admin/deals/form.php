<?= $this->extend('admin/layouts/main') ?>
<?= $this->section('content') ?>

<?php
$d = $deal ?? [];
$dtlocal = static fn($v) => $v ? date('Y-m-d\TH:i', strtotime($v)) : '';
$rows = old('items');
if (! is_array($rows) || $rows === []) {
    $rows = $dealItems ?? [];
}
if ($rows === []) {
    $rows = [[
        'quantity' => 1,
        'item_label' => '',
        'category_id' => null,
        'product_id' => null,
        'variant_id' => null,
        'size_label' => '',
        'selection_mode' => 'choose_any',
        'is_free' => 0,
    ]];
}

$renderCategoryOptions = static function ($selected) use ($categories): string {
    $html = '<option value="">Any / none</option>';
    foreach ($categories as $c) {
        $sel = (int) $selected === (int) $c['id'] ? ' selected' : '';
        $html .= '<option value="' . (int) $c['id'] . '"' . $sel . '>' . esc($c['name']) . '</option>';
    }
    return $html;
};

$renderProductOptions = static function ($selected) use ($products): string {
    $html = '<option value="">Any / none</option>';
    foreach ($products as $p) {
        $sel = (int) $selected === (int) $p['id'] ? ' selected' : '';
        $html .= '<option value="' . (int) $p['id'] . '"' . $sel . '>' . esc($p['name']) . '</option>';
    }
    return $html;
};

$renderVariantOptions = static function ($selected) use ($variants): string {
    $html = '<option value="">Any / none</option>';
    foreach ($variants as $v) {
        $sel = (int) $selected === (int) $v['id'] ? ' selected' : '';
        $label = ($v['product_name'] ?? '') . ' — ' . ($v['variant_name'] ?? '');
        $html .= '<option value="' . (int) $v['id'] . '"' . $sel . '>' . esc($label) . '</option>';
    }
    return $html;
};
?>

<div class="page-actions">
    <div>
        <h2><?= $deal ? 'Edit' : 'Add' ?> Deal</h2>
        <p>Create deals like 6 large pizzas, pizza + drink combos, pickup specials and online-only offers.</p>
    </div>
    <div class="page-action-buttons">
        <a class="btn" href="<?= base_url('admin/deal-sections') ?>">Deal Sections</a>
        <a class="btn" href="<?= base_url('admin/deals') ?>">Back</a>
    </div>
</div>

<form class="admin-form" method="post" action="<?= base_url('admin/deals/save') ?>" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= (int) ($d['id'] ?? 0) ?>">

    <section class="panel form-panel">
        <div class="panel-title-row">
            <div>
                <h3>Deal Details</h3>
                <p class="muted">Basic name, section, price and availability.</p>
            </div>
        </div>

        <div class="form-grid">
            <label>
                Deal Section
                <select name="deal_section_id" required>
                    <option value="">Select section</option>
                    <?php foreach ($sections as $section): ?>
                        <option value="<?= (int) $section['id'] ?>" <?= (int) old('deal_section_id', $d['deal_section_id'] ?? 0) === (int) $section['id'] ? 'selected' : '' ?>>
                            <?= esc($section['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label>
                Deal Title
                <input name="title" required value="<?= esc(old('title', $d['title'] ?? '')) ?>" placeholder="e.g. Family Feast">
            </label>

            <label>
                Slug
                <input name="slug" value="<?= esc(old('slug', $d['slug'] ?? '')) ?>" placeholder="auto-generated">
            </label>

            <label>
                Badge / Corner Label
                <input name="badge_text" value="<?= esc(old('badge_text', $d['badge_text'] ?? '')) ?>" placeholder="e.g. Online Deal 1">
            </label>

            <label>
                Deal Type
                <select name="deal_type">
                    <?php foreach (['combo', 'fixed_price', 'percentage', 'flat_discount', 'buy_x_get_y'] as $type): ?>
                        <option value="<?= $type ?>" <?= old('deal_type', $d['deal_type'] ?? 'combo') === $type ? 'selected' : '' ?>>
                            <?= esc(ucwords(str_replace('_', ' ', $type))) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label>
                Deal Price
                <input type="number" min="0" step="0.01" name="fixed_price" value="<?= esc(old('fixed_price', $d['fixed_price'] ?? '')) ?>" placeholder="699.00">
            </label>

            <label>
                Discount Value
                <input type="number" min="0" step="0.01" name="discount_value" value="<?= esc(old('discount_value', $d['discount_value'] ?? '')) ?>" placeholder="Used for percentage / flat discounts">
            </label>

            <label>
                Currency Symbol
                <input name="currency_symbol" maxlength="10" value="<?= esc(old('currency_symbol', $d['currency_symbol'] ?? '₹')) ?>" placeholder="₹">
            </label>

            <label>
                Fulfillment
                <select name="fulfillment_type">
                    <?php foreach (['inherit' => 'Use section setting', 'any' => 'Any', 'online' => 'Online only', 'pickup' => 'Pickup only', 'delivery' => 'Delivery only'] as $value => $label): ?>
                        <option value="<?= $value ?>" <?= old('fulfillment_type', $d['fulfillment_type'] ?? 'inherit') === $value ? 'selected' : '' ?>><?= esc($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label>
                Coupon Code
                <input name="coupon_code" value="<?= esc(old('coupon_code', $d['coupon_code'] ?? '')) ?>" placeholder="Optional">
            </label>

            <label>
                Minimum Order
                <input type="number" min="0" step="0.01" name="min_order_amount" value="<?= esc(old('min_order_amount', $d['min_order_amount'] ?? '')) ?>">
            </label>

            <label>
                Start Date
                <input type="datetime-local" name="start_at" value="<?= esc($dtlocal(old('start_at', $d['start_at'] ?? null))) ?>">
            </label>

            <label>
                End Date
                <input type="datetime-local" name="end_at" value="<?= esc($dtlocal(old('end_at', $d['end_at'] ?? null))) ?>">
            </label>

            <label>
                Sort Order
                <input type="number" name="sort_order" value="<?= esc(old('sort_order', $d['sort_order'] ?? 0)) ?>">
            </label>

            <label>
                Usage Limit
                <input type="number" min="1" name="usage_limit" value="<?= esc(old('usage_limit', $d['usage_limit'] ?? '')) ?>">
            </label>

            <label>
                Per Customer
                <input type="number" min="1" name="usage_per_customer" value="<?= esc(old('usage_per_customer', $d['usage_per_customer'] ?? 1)) ?>">
            </label>

            <label class="full-span">
                Description
                <textarea name="description" rows="3" placeholder="Short description shown near the deal."><?= esc(old('description', $d['description'] ?? '')) ?></textarea>
            </label>

            <label class="full-span">
                Terms / Note
                <input name="terms_text" value="<?= esc(old('terms_text', $d['terms_text'] ?? '')) ?>" placeholder="e.g. *excludes premium pizzas">
            </label>
        </div>

        <div class="check-grid">
            <label><input type="checkbox" name="is_active" value="1" <?= old('is_active', $d['is_active'] ?? 1) ? 'checked' : '' ?>> Active</label>
            <label><input type="checkbox" name="show_on_website" value="1" <?= old('show_on_website', $d['show_on_website'] ?? 1) ? 'checked' : '' ?>> Show on website</label>
            <label><input type="checkbox" name="is_featured" value="1" <?= old('is_featured', $d['is_featured'] ?? 0) ? 'checked' : '' ?>> Featured</label>
            <label><input type="checkbox" name="auto_apply" value="1" <?= old('auto_apply', $d['auto_apply'] ?? 0) ? 'checked' : '' ?>> Auto apply</label>
        </div>
    </section>

    <section class="panel form-panel">
        <div class="panel-title-row">
            <div>
                <h3>Deal Items</h3>
                <p class="muted">Build lines such as “3 × Large Pizzas”, “2 × Garlic Breads” and “1 × 1.25L Drink”.</p>
            </div>
            <button class="btn small" id="add-deal-item" type="button">+ Add Item</button>
        </div>

        <div id="deal-items" class="deal-item-builder">
            <?php foreach ($rows as $index => $item): ?>
                <div class="deal-item-row" data-deal-item-row>
                    <div class="deal-item-number"><?= (int) $index + 1 ?></div>

                    <label>
                        Qty
                        <input type="number" min="1" name="items[<?= $index ?>][quantity]" value="<?= esc($item['quantity'] ?? 1) ?>">
                    </label>

                    <label class="deal-item-label-field">
                        Display Text
                        <input name="items[<?= $index ?>][item_label]" value="<?= esc($item['item_label'] ?? '') ?>" placeholder="Large Pizzas / Garlic Breads / 1.25L Drink">
                    </label>

                    <label>
                        Category
                        <select name="items[<?= $index ?>][category_id]">
                            <?= $renderCategoryOptions($item['category_id'] ?? null) ?>
                        </select>
                    </label>

                    <label>
                        Product
                        <select name="items[<?= $index ?>][product_id]">
                            <?= $renderProductOptions($item['product_id'] ?? null) ?>
                        </select>
                    </label>

                    <label>
                        Exact Variant
                        <select name="items[<?= $index ?>][variant_id]">
                            <?= $renderVariantOptions($item['variant_id'] ?? null) ?>
                        </select>
                    </label>

                    <label>
                        Size / Option
                        <input name="items[<?= $index ?>][size_label]" value="<?= esc($item['size_label'] ?? '') ?>" placeholder="Large / Small / 1.25L">
                    </label>

                    <label>
                        Selection Rule
                        <select name="items[<?= $index ?>][selection_mode]">
                            <?php foreach (['choose_any' => 'Customer chooses', 'fixed' => 'Fixed item', 'free' => 'Free item'] as $mode => $modeLabel): ?>
                                <option value="<?= $mode ?>" <?= ($item['selection_mode'] ?? 'choose_any') === $mode ? 'selected' : '' ?>><?= esc($modeLabel) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>

                    <label class="deal-free-check">
                        <input type="checkbox" name="items[<?= $index ?>][is_free]" value="1" <?= ! empty($item['is_free']) ? 'checked' : '' ?>> Free
                    </label>

                    <button class="icon-btn deal-item-remove" type="button" title="Remove item">×</button>
                </div>
            <?php endforeach; ?>
        </div>

        <template id="deal-item-template">
            <div class="deal-item-row" data-deal-item-row>
                <div class="deal-item-number">__NUMBER__</div>
                <label>Qty<input type="number" min="1" name="items[__INDEX__][quantity]" value="1"></label>
                <label class="deal-item-label-field">Display Text<input name="items[__INDEX__][item_label]" placeholder="Large Pizzas / Garlic Breads / 1.25L Drink"></label>
                <label>Category<select name="items[__INDEX__][category_id]"><?= $renderCategoryOptions(null) ?></select></label>
                <label>Product<select name="items[__INDEX__][product_id]"><?= $renderProductOptions(null) ?></select></label>
                <label>Exact Variant<select name="items[__INDEX__][variant_id]"><?= $renderVariantOptions(null) ?></select></label>
                <label>Size / Option<input name="items[__INDEX__][size_label]" placeholder="Large / Small / 1.25L"></label>
                <label>Selection Rule<select name="items[__INDEX__][selection_mode]"><option value="choose_any">Customer chooses</option><option value="fixed">Fixed item</option><option value="free">Free item</option></select></label>
                <label class="deal-free-check"><input type="checkbox" name="items[__INDEX__][is_free]" value="1"> Free</label>
                <button class="icon-btn deal-item-remove" type="button" title="Remove item">×</button>
            </div>
        </template>
    </section>

    <section class="panel form-panel">
        <h3>Deal Card Design</h3>
        <p class="muted">Use a generated card like your references, or upload a finished promotional image.</p>

        <div class="form-grid">
            <label>
                Display Style
                <select name="display_style">
                    <option value="generated" <?= old('display_style', $d['display_style'] ?? 'generated') === 'generated' ? 'selected' : '' ?>>Generated HTML card</option>
                    <option value="image" <?= old('display_style', $d['display_style'] ?? 'generated') === 'image' ? 'selected' : '' ?>>Uploaded deal image</option>
                </select>
            </label>

            <label>
                Image URL
                <input name="image_url" value="<?= esc($d['image'] ?? '') ?>" placeholder="Optional">
            </label>

            <label>
                Upload Deal Image
                <input type="file" name="image_file" accept="image/*">
            </label>

            <label class="color-field">Card Background <input type="color" name="card_background_color" value="<?= esc(old('card_background_color', $d['card_background_color'] ?? '#111111')) ?>"></label>
            <label class="color-field">Text <input type="color" name="card_text_color" value="<?= esc(old('card_text_color', $d['card_text_color'] ?? '#FFFFFF')) ?>"></label>
            <label class="color-field">Border <input type="color" name="card_border_color" value="<?= esc(old('card_border_color', $d['card_border_color'] ?? '#FFFFFF')) ?>"></label>
            <label class="color-field">Badge Background <input type="color" name="badge_background_color" value="<?= esc(old('badge_background_color', $d['badge_background_color'] ?? '#D7FF00')) ?>"></label>
            <label class="color-field">Badge Text <input type="color" name="badge_text_color" value="<?= esc(old('badge_text_color', $d['badge_text_color'] ?? '#111111')) ?>"></label>
        </div>

        <div class="deal-preview" id="deal-preview"
             style="--deal-bg:<?= esc(old('card_background_color', $d['card_background_color'] ?? '#111111')) ?>;--deal-text:<?= esc(old('card_text_color', $d['card_text_color'] ?? '#FFFFFF')) ?>;--deal-border:<?= esc(old('card_border_color', $d['card_border_color'] ?? '#FFFFFF')) ?>;">
            <div class="deal-preview-price"><?= esc(old('currency_symbol', $d['currency_symbol'] ?? '₹')) ?><strong><?= esc(old('fixed_price', $d['fixed_price'] ?? '699')) ?></strong></div>
            <div>
                <h4><?= esc(old('title', $d['title'] ?? 'Your Deal')) ?></h4>
                <p>Deal item lines will appear here.</p>
                <small><?= esc(old('terms_text', $d['terms_text'] ?? '*terms apply')) ?></small>
            </div>
        </div>
    </section>


    <div class="sticky-save">
        <button class="btn primary" type="submit">Save Deal</button>
    </div>
</form>

<?= $this->endSection() ?>
