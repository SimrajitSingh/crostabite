<?= $this->extend('admin/layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-actions">
    <div>
        <h2>Deals & Offers</h2>
        <p>Manage online deals, pickup specials and multi-item pizza combos.</p>
    </div>
    <div class="page-action-buttons">
        <a class="btn" href="<?= base_url('admin/deal-sections') ?>">Manage Sections</a>
        <a class="btn primary" href="<?= base_url('admin/deals/create') ?>">+ Add Deal</a>
    </div>
</div>

<div class="panel">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Deal</th>
                    <th>Section</th>
                    <th>Price</th>
                    <th>Items</th>
                    <th>Availability</th>
                    <th>Status</th>
                    <th class="actions">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($deals === []): ?>
                <tr><td colspan="7" class="empty">No deals yet. Create your first deal.</td></tr>
            <?php endif; ?>

            <?php foreach ($deals as $d): ?>
                <tr>
                    <td>
                        <div class="deal-table-cell">
                            <span class="deal-color-swatch" style="background:<?= esc($d['card_background_color'] ?? '#111111') ?>"></span>
                            <div>
                                <strong><?= esc($d['title']) ?></strong>
                                <small class="table-sub"><?= esc($d['badge_text'] ?: $d['slug']) ?></small>
                            </div>
                        </div>
                    </td>
                    <td><?= esc($d['section_name'] ?: 'Unassigned') ?></td>
                    <td>
                        <?php if ($d['fixed_price'] !== null): ?>
                            <strong><?= esc($d['currency_symbol'] ?? '₹') ?><?= number_format((float) $d['fixed_price'], 2) ?></strong>
                        <?php elseif ($d['discount_value'] !== null): ?>
                            <?= number_format((float) $d['discount_value'], 2) ?>
                        <?php else: ?>—<?php endif; ?>
                    </td>
                    <td><?= (int) ($d['item_count'] ?? 0) ?> line(s)</td>
                    <td>
                        <?= esc(ucwords(str_replace('_', ' ', $d['fulfillment_type'] ?? 'inherit'))) ?>
                        <small class="table-sub"><?= $d['start_at'] ? esc(date('d M Y', strtotime($d['start_at']))) : 'Any date' ?></small>
                    </td>
                    <td>
                        <span class="status <?= $d['is_active'] ? 'on' : 'off' ?>"><?= $d['is_active'] ? 'Active' : 'Off' ?></span>
                        <?php if (! empty($d['show_on_website'])): ?><span class="status site-on">Website</span><?php endif; ?>
                    </td>
                    <td class="actions">
                        <a href="<?= base_url('admin/deals/edit/' . $d['id']) ?>">Edit</a>
                        <form method="post" action="<?= base_url('admin/deals/delete/' . $d['id']) ?>" data-confirm="Delete this deal?">
                            <?= csrf_field() ?>
                            <button class="link danger" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
