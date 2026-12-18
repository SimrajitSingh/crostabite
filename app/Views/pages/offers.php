<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<link rel="stylesheet" href="<?= base_url('assets/css/offers.css?v=2') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/deal-flow.css?v=1') ?>">

<?php
$imageUrl = static function (?string $image): ?string {
    if (! $image) {
        return null;
    }

    if (preg_match('~^(?:https?:)?//|^data:~i', $image)) {
        return $image;
    }

    return base_url(ltrim($image, '/'));
};

$itemLabel = static function (array $item): string {
    $label = trim((string) ($item['item_label'] ?? ''));
    if ($label !== '') {
        return $label;
    }

    $label = trim((string) ($item['variant_name'] ?? ''));
    if ($label !== '') {
        return $label;
    }

    $label = trim((string) ($item['product_name'] ?? ''));
    if ($label !== '') {
        return $label;
    }

    return trim((string) ($item['category_name'] ?? 'Deal Item'));
};

$fulfillmentLabel = static function (string $type): string {
    return match ($type) {
        'online' => 'Online only',
        'pickup' => 'Pickup only',
        'delivery' => 'Delivery only',
        default => 'Available now',
    };
};
?>

<section class="offers-hero">
    <div class="offers-container">
        <p class="offers-eyebrow">Crostabite Specials</p>
        <h1>Deals made for <span>pizza people.</span></h1>
        <p>Pick your deal, choose your pizzas and enjoy more for less.</p>
    </div>
</section>

<div class="offers-page">
    <div class="offers-container">
        <?php if (session()->getFlashdata('cart_error')): ?>
            <div class="deal-flash error"><?= esc(session()->getFlashdata('cart_error')) ?></div>
        <?php endif; ?>

        <?php if (! empty($activeDeal)): ?>
            <div class="offers-active-deal">
                <div>
                    <span>DEAL IN PROGRESS</span>
                    <strong><?= esc($activeDeal['deal']['title']) ?></strong>
                    <p><?= esc($activeDeal['progress']['message']) ?></p>
                </div>
                <a href="<?= base_url('menu') ?>">Continue Selecting</a>
            </div>
        <?php endif; ?>
        <?php if (empty($offerSections)): ?>
            <div class="offers-empty">
                <h2>No deals available right now.</h2>
                <p>Please check again soon, new Crostabite offers are added regularly.</p>
                <a href="<?= base_url('menu') ?>">View Menu</a>
            </div>
        <?php endif; ?>

        <?php foreach (($offerSections ?? []) as $section): ?>
            <section class="deal-section" id="<?= esc($section['slug']) ?>">
                <header class="deal-section-head">
                    <div>
                        <span><?= esc($fulfillmentLabel($section['fulfillment_type'] ?? 'any')) ?></span>
                        <h2><?= esc($section['name']) ?></h2>
                        <?php if (! empty($section['subtitle'])): ?>
                            <strong><?= esc($section['subtitle']) ?></strong>
                        <?php endif; ?>
                        <?php if (! empty($section['description'])): ?>
                            <p><?= esc($section['description']) ?></p>
                        <?php endif; ?>
                    </div>
                </header>

                <div class="deal-grid">
                    <?php foreach ($section['deals'] as $deal): ?>
                        <?php
                            $dealImage = $imageUrl($deal['image'] ?? null);
                            $isArtwork = ($deal['display_style'] ?? 'generated') === 'image' && $dealImage;
                            $price = $deal['fixed_price'] ?? null;
                            $currency = $deal['currency_symbol'] ?: '₹';
                            $bg = $deal['card_background_color'] ?: '#111111';
                            $text = $deal['card_text_color'] ?: '#FFFFFF';
                            $border = $deal['card_border_color'] ?: '#FFFFFF';
                            $badgeBg = $deal['badge_background_color'] ?: '#D7FF00';
                            $badgeText = $deal['badge_text_color'] ?: '#111111';
                        ?>

                        <?php if ($isArtwork): ?>
                            <article class="deal-card deal-card-artwork">
                                <img src="<?= esc($dealImage) ?>" alt="<?= esc($deal['title']) ?>">
                                <div class="deal-artwork-actions">
                                    <div>
                                        <strong><?= esc($deal['title']) ?></strong>
                                        <small><?= esc($fulfillmentLabel($deal['effective_fulfillment'] ?? 'any')) ?></small>
                                    </div>
                                    <form method="post" action="<?= base_url('cart/deal/start') ?>" class="deal-start-form">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="deal_id" value="<?= (int) $deal['id'] ?>">
                                        <button type="submit">Choose Deal</button>
                                    </form>
                                </div>
                            </article>
                        <?php else: ?>
                            <article class="deal-card deal-card-generated"
                                style="--deal-bg:<?= esc($bg) ?>;--deal-text:<?= esc($text) ?>;--deal-border:<?= esc($border) ?>;--badge-bg:<?= esc($badgeBg) ?>;--badge-text:<?= esc($badgeText) ?>;">

                                <div class="deal-card-border">
                                    <div class="deal-card-copy">
                                        <?php if (! empty($deal['badge_text'])): ?>
                                            <span class="deal-badge"><?= esc($deal['badge_text']) ?></span>
                                        <?php endif; ?>

                                        <?php if ($price !== null && $price !== ''): ?>
                                            <div class="deal-price">
                                                <span><?= esc($currency) ?></span><?= number_format((float) $price, 0) ?>
                                            </div>
                                        <?php endif; ?>

                                        <h3><?= esc($deal['title']) ?></h3>

                                        <?php if (! empty($deal['items'])): ?>
                                            <ul class="deal-items">
                                                <?php foreach ($deal['items'] as $item): ?>
                                                    <li class="<?= ! empty($item['is_free']) ? 'free' : '' ?>">
                                                        <?php if (! empty($item['is_free'])): ?>
                                                            <b>FREE</b>
                                                        <?php endif; ?>
                                                        <strong><?= (int) ($item['quantity'] ?? 1) ?> ×</strong>
                                                        <?= esc($itemLabel($item)) ?>
                                                        <?php if (! empty($item['size_label']) && stripos($itemLabel($item), (string) $item['size_label']) === false): ?>
                                                            <small><?= esc($item['size_label']) ?></small>
                                                        <?php endif; ?>
                                                    </li>
                                                <?php endforeach; ?>
                                            </ul>
                                        <?php elseif (! empty($deal['description'])): ?>
                                            <p class="deal-description"><?= esc($deal['description']) ?></p>
                                        <?php endif; ?>

                                        <?php if (! empty($deal['terms_text'])): ?>
                                            <small class="deal-terms"><?= esc($deal['terms_text']) ?></small>
                                        <?php endif; ?>
                                    </div>

                                    <div class="deal-card-visual">
                                        <?php if ($dealImage): ?>
                                            <img src="<?= esc($dealImage) ?>" alt="<?= esc($deal['title']) ?>">
                                        <?php else: ?>
                                            <div class="deal-pizza-placeholder" aria-hidden="true">🍕</div>
                                        <?php endif; ?>

                                        <span class="deal-fulfillment"><?= esc($fulfillmentLabel($deal['effective_fulfillment'] ?? 'any')) ?></span>
                                    </div>
                                </div>

                                <div class="deal-card-bottom">
                                    <?php if (! empty($deal['coupon_code'])): ?>
                                        <span class="deal-code">Code: <strong><?= esc($deal['coupon_code']) ?></strong></span>
                                    <?php else: ?>
                                        <span class="deal-code">Crostabite Deal</span>
                                    <?php endif; ?>
                                    <form method="post" action="<?= base_url('cart/deal/start') ?>" class="deal-start-form">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="deal_id" value="<?= (int) $deal['id'] ?>">
                                        <button type="submit">Choose Deal →</button>
                                    </form>
                                </div>
                            </article>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endforeach; ?>
    </div>
</div>

<?= $this->endSection() ?>
