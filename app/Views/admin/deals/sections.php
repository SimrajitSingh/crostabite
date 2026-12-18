<?= $this->extend('admin/layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-actions">
    <div>
        <h2>Deal Sections</h2>
        <p>Control groups such as Online Deals, Today's Special and Special Deals.</p>
    </div>
    <a class="btn" href="<?= base_url('admin/deals') ?>">Back to Deals</a>
</div>

<div class="dashboard-grid deal-section-layout">
    <section class="panel form-panel">
        <h3>Add Deal Section</h3>
        <form class="admin-form" method="post" action="<?= base_url('admin/deal-sections/save') ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="0">
            <div class="form-grid">
                <label>Name<input name="name" required placeholder="Online Deals"></label>
                <label>Slug<input name="slug" placeholder="auto-generated"></label>
                <label class="full-span">Subtitle<input name="subtitle" placeholder="Online Special Deals"></label>
                <label class="full-span">Description<textarea name="description" rows="3" placeholder="Order online, save and enjoy."></textarea></label>
                <label>Fulfillment<select name="fulfillment_type"><option value="any">Any</option><option value="online">Online</option><option value="pickup">Pickup</option><option value="delivery">Delivery</option></select></label>
                <label>Sort Order<input type="number" name="sort_order" value="0"></label>
            </div>
            <div class="check-grid"><label><input type="checkbox" name="is_active" value="1" checked> Active</label></div>
            <div class="form-actions"><button class="btn primary" type="submit">Add Section</button></div>
        </form>
    </section>

    <section class="panel">
        <div class="panel-head"><div><h3>Current Sections</h3><p>Edit inline and save each section.</p></div></div>
        <div class="deal-sections-list">
            <?php foreach ($sections as $section): ?>
                <form class="deal-section-editor" method="post" action="<?= base_url('admin/deal-sections/save') ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int) $section['id'] ?>">
                    <div class="deal-section-editor-head">
                        <strong><?= esc($section['name']) ?></strong>
                        <span class="status <?= $section['is_active'] ? 'on' : 'off' ?>"><?= $section['is_active'] ? 'Active' : 'Off' ?></span>
                    </div>
                    <div class="form-grid compact-form-grid">
                        <label>Name<input name="name" value="<?= esc($section['name']) ?>" required></label>
                        <label>Slug<input name="slug" value="<?= esc($section['slug']) ?>"></label>
                        <label class="full-span">Subtitle<input name="subtitle" value="<?= esc($section['subtitle'] ?? '') ?>"></label>
                        <label class="full-span">Description<textarea name="description" rows="2"><?= esc($section['description'] ?? '') ?></textarea></label>
                        <label>Fulfillment<select name="fulfillment_type"><?php foreach (['any','online','pickup','delivery'] as $mode): ?><option value="<?= $mode ?>" <?= $section['fulfillment_type'] === $mode ? 'selected' : '' ?>><?= esc(ucfirst($mode)) ?></option><?php endforeach; ?></select></label>
                        <label>Sort Order<input type="number" name="sort_order" value="<?= (int) $section['sort_order'] ?>"></label>
                    </div>
                    <div class="deal-section-actions">
                        <label><input type="checkbox" name="is_active" value="1" <?= $section['is_active'] ? 'checked' : '' ?>> Active</label>
                        <button class="btn small" type="submit">Save</button>
                    </div>
                </form>
                <form class="deal-section-delete" method="post" action="<?= base_url('admin/deal-sections/delete/' . $section['id']) ?>" data-confirm="Delete this deal section?">
                    <?= csrf_field() ?>
                    <button class="link danger" type="submit">Delete section</button>
                </form>
            <?php endforeach; ?>
        </div>
    </section>
</div>

<?= $this->endSection() ?>
