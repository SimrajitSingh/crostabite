<?php
$productId = (int) ($product['id'] ?? 0);
$variants = is_array($product['variants'] ?? null) ? $product['variants'] : [];
$toppings = is_array($product['toppings'] ?? null) ? $product['toppings'] : [];
$isDealEligible = ! empty($dealRequirement) && ! empty($activeDeal);

if ($isDealEligible) {
    $allowedIds = array_map('intval', $dealRequirement['matching_variant_ids'] ?? []);
    if ($allowedIds) {
        $variants = array_values(array_filter($variants, static fn ($variant) => in_array((int) $variant['id'], $allowedIds, true)));
    }
}

$defaultVariantId = null;
foreach ($variants as $variant) {
    if (! empty($variant['isDefault'])) {
        $defaultVariantId = (int) $variant['id'];
        break;
    }
}
if ($defaultVariantId === null && isset($variants[0]['id'])) {
    $defaultVariantId = (int) $variants[0]['id'];
}
?>
<dialog id="product-dialog-<?= $productId ?>" class="crostabite-product-dialog" onclick="if(event.target===this){this.close();document.body.style.overflow='';}">
  <div class="crostabite-dialog-card">
    <button type="button" class="crostabite-dialog-close" onclick="this.closest('dialog').close();document.body.style.overflow='';" aria-label="Close">×</button>

    <div class="crostabite-dialog-image-wrap">
      <img src="<?= esc($product['imageUrl'] ?? '') ?>" alt="<?= esc($product['name'] ?? '') ?>">
    </div>

    <div class="crostabite-dialog-content">
      <div class="crostabite-dialog-category"><?= esc($product['category'] ?? '') ?></div>
      <h2><?= esc($product['name'] ?? '') ?></h2>
      <p class="crostabite-dialog-desc"><?= esc($product['fullDescription'] ?? ($product['description'] ?? '')) ?></p>

      <?php if ($isDealEligible): ?>
        <div class="dialog-deal-notice">
          <span>ACTIVE DEAL</span>
          <div>
            <strong><?= esc($activeDeal['deal']['title']) ?></strong>
            <p>
              This selection counts toward your deal.
              You currently need <b><?= (int) ($dealRequirement['remaining'] ?? 1) ?> more <?= esc($dealRequirement['label'] ?? 'item') ?></b>.
              <?php if (! empty($dealRequirement['size_label'])): ?>Only <?= esc($dealRequirement['size_label']) ?> variants are shown below.<?php endif; ?>
            </p>
          </div>
        </div>
      <?php endif; ?>

      <?php if (! $variants): ?>
        <div class="crostabite-warning">
          <?= $isDealEligible
              ? 'This product does not currently have an active variant that matches your deal requirement.'
              : 'No active size/price is configured for this product. Add at least one active variant from Admin → Products → Edit Product.' ?>
        </div>
      <?php else: ?>
        <form method="post" action="<?= base_url('cart/add') ?>" class="crostabite-cart-form">
          <?= csrf_field() ?>
          <input type="hidden" name="product_id" value="<?= $productId ?>">
          <?php if ($isDealEligible): ?>
            <input type="hidden" name="deal_key" value="<?= esc($activeDeal['key']) ?>">
          <?php endif; ?>

          <div class="crostabite-option-block">
            <div class="crostabite-option-title"><?= $isDealEligible ? 'Choose Deal Size & Crust' : 'Choose Size & Crust' ?></div>
            <div class="crostabite-variant-grid">
              <?php foreach ($variants as $variant): ?>
                <?php
                $variantId = (int) $variant['id'];
                $labelParts = array_values(array_filter([
                    trim((string) ($variant['size'] ?? '')),
                    trim((string) ($variant['crust'] ?? '')),
                ]));
                $label = $labelParts ? implode(' · ', $labelParts) : ($variant['name'] ?? 'Standard');
                ?>
                <label class="crostabite-choice">
                  <input type="radio" name="variant_id" value="<?= $variantId ?>" <?= $variantId === $defaultVariantId ? 'checked' : '' ?> required>
                  <span>
                    <strong><?= esc($label) ?></strong>
                    <?php if ($isDealEligible): ?>
                      <small>Included in deal</small>
                    <?php else: ?>
                      <small>₹<?= number_format((float) ($variant['price'] ?? 0), 0) ?></small>
                    <?php endif; ?>
                  </span>
                </label>
              <?php endforeach; ?>
            </div>
          </div>

          <?php if ($toppings && ! empty($product['isCustomizable'])): ?>
            <div class="crostabite-option-block">
              <div class="crostabite-option-title">Extra Toppings <small class="deal-extra-label">charged separately</small></div>
              <div class="crostabite-topping-grid">
                <?php foreach ($toppings as $topping): ?>
                  <label class="crostabite-topping-choice">
                    <input type="checkbox" name="topping_ids[]" value="<?= (int) $topping['id'] ?>" <?= ! empty($topping['isDefault']) ? 'checked' : '' ?>>
                    <span><?= esc($topping['name'] ?? '') ?></span>
                    <small>+₹<?= number_format((float) ($topping['price'] ?? 0), 0) ?></small>
                  </label>
                <?php endforeach; ?>
              </div>
            </div>
          <?php endif; ?>

          <div class="crostabite-dialog-bottom">
            <label class="crostabite-qty">
              <span>Qty</span>
              <input type="number" name="qty" value="1" min="1" max="<?= $isDealEligible ? max(1, (int) ($dealRequirement['remaining'] ?? 1)) : 20 ?>">
            </label>
            <button type="submit" class="crostabite-submit-cart <?= $isDealEligible ? 'deal-submit' : '' ?>">
              <?= $isDealEligible ? 'Add to Deal' : 'Add to Cart' ?>
            </button>
          </div>
        </form>
      <?php endif; ?>
    </div>
  </div>
</dialog>
