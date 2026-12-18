<?php

namespace App\Controllers\Admin;

use App\Models\CategoryModel;
use App\Models\DealItemModel;
use App\Models\DealModel;
use App\Models\DealSectionModel;
use App\Models\ProductModel;
use App\Models\ProductVariantModel;

class Deals extends BaseAdminController
{
    public function index()
    {
        if ($redirect = $this->guard()) return $redirect;

        $deals = (new DealModel())
            ->select('deals.*, deal_sections.name AS section_name')
            ->join('deal_sections', 'deal_sections.id = deals.deal_section_id', 'left')
            ->orderBy('deal_sections.sort_order', 'ASC')
            ->orderBy('deals.sort_order', 'ASC')
            ->orderBy('deals.id', 'DESC')
            ->findAll();

        $itemModel = new DealItemModel();
        foreach ($deals as &$deal) {
            $deal['item_count'] = $itemModel->where('deal_id', $deal['id'])->countAllResults();
        }
        unset($deal);

        return $this->adminView('admin/deals/index', [
            'title' => 'Deals & Offers',
            'deals' => $deals,
        ]);
    }

    public function create()
    {
        if ($redirect = $this->guard()) return $redirect;
        return $this->dealFormData(null);
    }

    public function edit(int $id)
    {
        if ($redirect = $this->guard()) return $redirect;

        $deal = (new DealModel())->find($id);
        if (! $deal) {
            return redirect()->to(base_url('admin/deals'))->with('error', 'Deal not found.');
        }

        return $this->dealFormData($deal);
    }

    private function dealFormData(?array $deal)
    {
        $products = (new ProductModel())
            ->where('is_active', 1)
            ->orderBy('name', 'ASC')
            ->findAll();

        $variants = (new ProductVariantModel())
            ->select('product_variants.*, products.name AS product_name')
            ->join('products', 'products.id = product_variants.product_id', 'left')
            ->where('product_variants.is_active', 1)
            ->orderBy('products.name', 'ASC')
            ->orderBy('product_variants.sort_order', 'ASC')
            ->findAll();

        $items = [];
        if ($deal) {
            $items = (new DealItemModel())
                ->where('deal_id', $deal['id'])
                ->orderBy('sort_order', 'ASC')
                ->orderBy('id', 'ASC')
                ->findAll();
        }

        return $this->adminView('admin/deals/form', [
            'title' => $deal ? 'Edit Deal' : 'Add Deal',
            'deal' => $deal,
            'dealItems' => $items,
            'sections' => (new DealSectionModel())->where('is_active', 1)->orderBy('sort_order', 'ASC')->findAll(),
            'categories' => (new CategoryModel())->where('is_active', 1)->orderBy('sort_order', 'ASC')->orderBy('name', 'ASC')->findAll(),
            'products' => $products,
            'variants' => $variants,
        ]);
    }

    public function save()
    {
        if ($redirect = $this->guard()) return $redirect;

        $id = (int) $this->request->getPost('id');
        $title = trim((string) $this->request->getPost('title'));
        $sectionId = (int) $this->request->getPost('deal_section_id');

        if ($title === '') {
            return redirect()->back()->withInput()->with('error', 'Deal title is required.');
        }
        if ($sectionId <= 0) {
            return redirect()->back()->withInput()->with('error', 'Please choose a deal section.');
        }

        $model = new DealModel();
        $existing = $id ? $model->find($id) : null;
        $imageUrl = trim((string) $this->request->getPost('image_url'));
        $image = $imageUrl !== '' ? $imageUrl : ($existing['image'] ?? null);
        $image = $this->storeUpload('image_file', 'deals', $image);

        $data = [
            'deal_section_id' => $sectionId,
            'title' => $title,
            'slug' => trim((string) $this->request->getPost('slug')) ?: $this->slugify($title),
            'description' => trim((string) $this->request->getPost('description')),
            'image' => $image,
            'badge_text' => $this->nullableString('badge_text'),
            'terms_text' => $this->nullableString('terms_text'),
            'currency_symbol' => trim((string) $this->request->getPost('currency_symbol')) ?: '₹',
            'fulfillment_type' => (string) ($this->request->getPost('fulfillment_type') ?: 'inherit'),
            'card_background_color' => $this->safeColor('card_background_color', '#111111'),
            'card_text_color' => $this->safeColor('card_text_color', '#FFFFFF'),
            'card_border_color' => $this->safeColor('card_border_color', '#FFFFFF'),
            'badge_background_color' => $this->safeColor('badge_background_color', '#D7FF00'),
            'badge_text_color' => $this->safeColor('badge_text_color', '#111111'),
            'display_style' => in_array($this->request->getPost('display_style'), ['generated', 'image'], true)
                ? (string) $this->request->getPost('display_style') : 'generated',
            'show_on_website' => $this->request->getPost('show_on_website') ? 1 : 0,
            'deal_type' => (string) ($this->request->getPost('deal_type') ?: 'combo'),
            'discount_value' => $this->nullableNumber('discount_value'),
            'fixed_price' => $this->nullableNumber('fixed_price'),
            'min_order_amount' => $this->nullableNumber('min_order_amount'),
            'coupon_code' => strtoupper(trim((string) $this->request->getPost('coupon_code'))) ?: null,
            'auto_apply' => $this->request->getPost('auto_apply') ? 1 : 0,
            'start_at' => $this->nullableDate('start_at'),
            'end_at' => $this->nullableDate('end_at'),
            'usage_limit' => $this->nullableInt('usage_limit'),
            'usage_per_customer' => $this->nullableInt('usage_per_customer') ?? 1,
            'is_featured' => $this->request->getPost('is_featured') ? 1 : 0,
            'is_active' => $this->request->getPost('is_active') ? 1 : 0,
            'sort_order' => (int) $this->request->getPost('sort_order'),
        ];

        $db = db_connect();
        $db->transBegin();

        try {
            if ($id > 0) {
                if (! $model->update($id, $data)) {
                    throw new \RuntimeException('Deal could not be updated.');
                }
                $dealId = $id;
            } else {
                $dealId = (int) $model->insert($data, true);
                if ($dealId <= 0) {
                    throw new \RuntimeException('Deal could not be inserted.');
                }
            }

            $itemModel = new DealItemModel();
            $itemModel->where('deal_id', $dealId)->delete();

            $postedItems = $this->request->getPost('items');
            if (is_array($postedItems)) {
                $sort = 0;
                foreach ($postedItems as $row) {
                    if (! is_array($row)) continue;

                    $quantity = max(1, (int) ($row['quantity'] ?? 1));
                    $label = trim((string) ($row['item_label'] ?? ''));
                    $categoryId = (int) ($row['category_id'] ?? 0);
                    $productId = (int) ($row['product_id'] ?? 0);
                    $variantId = (int) ($row['variant_id'] ?? 0);
                    $sizeLabel = trim((string) ($row['size_label'] ?? ''));

                    // Ignore completely blank rows.
                    if ($label === '' && $categoryId <= 0 && $productId <= 0 && $variantId <= 0) {
                        continue;
                    }

                    $selectionMode = (string) ($row['selection_mode'] ?? 'fixed');
                    if (! in_array($selectionMode, ['fixed', 'choose_any', 'free'], true)) {
                        $selectionMode = 'fixed';
                    }

                    $itemModel->insert([
                        'deal_id' => $dealId,
                        'category_id' => $categoryId > 0 ? $categoryId : null,
                        'product_id' => $productId > 0 ? $productId : null,
                        'variant_id' => $variantId > 0 ? $variantId : null,
                        'item_label' => $label !== '' ? $label : null,
                        'size_label' => $sizeLabel !== '' ? $sizeLabel : null,
                        'selection_mode' => $selectionMode,
                        'is_free' => ! empty($row['is_free']) ? 1 : 0,
                        'quantity' => $quantity,
                        'item_role' => ! empty($row['is_free']) ? 'free' : 'included',
                        'max_quantity' => null,
                        'sort_order' => $sort++,
                    ]);
                }
            }

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Database transaction failed.');
            }

            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Deal save failed: {message}', ['message' => $e->getMessage()]);

            return redirect()->back()->withInput()->with(
                'error',
                'Could not save the deal. Check that the slug/coupon is unique and that the deal database upgrade has been imported.'
            );
        }

        return redirect()->to(base_url('admin/deals'))->with('success', 'Deal saved successfully.');
    }

    public function delete(int $id)
    {
        if ($redirect = $this->guard()) return $redirect;
        (new DealModel())->delete($id);
        return redirect()->to(base_url('admin/deals'))->with('success', 'Deal deleted.');
    }

    public function sections()
    {
        if ($redirect = $this->guard()) return $redirect;

        return $this->adminView('admin/deals/sections', [
            'title' => 'Deal Sections',
            'sections' => (new DealSectionModel())->orderBy('sort_order', 'ASC')->orderBy('id', 'ASC')->findAll(),
        ]);
    }

    public function saveSection()
    {
        if ($redirect = $this->guard()) return $redirect;

        $id = (int) $this->request->getPost('id');
        $name = trim((string) $this->request->getPost('name'));
        if ($name === '') {
            return redirect()->back()->withInput()->with('error', 'Section name is required.');
        }

        $model = new DealSectionModel();
        $data = [
            'name' => $name,
            'slug' => trim((string) $this->request->getPost('slug')) ?: $this->slugify($name),
            'subtitle' => $this->nullableString('subtitle'),
            'description' => $this->nullableString('description'),
            'fulfillment_type' => in_array($this->request->getPost('fulfillment_type'), ['any', 'online', 'pickup', 'delivery'], true)
                ? (string) $this->request->getPost('fulfillment_type') : 'any',
            'sort_order' => (int) $this->request->getPost('sort_order'),
            'is_active' => $this->request->getPost('is_active') ? 1 : 0,
        ];

        try {
            $id > 0 ? $model->update($id, $data) : $model->insert($data);
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', 'Could not save section. The slug may already exist.');
        }

        return redirect()->to(base_url('admin/deal-sections'))->with('success', 'Deal section saved.');
    }

    public function deleteSection(int $id)
    {
        if ($redirect = $this->guard()) return $redirect;

        $used = (new DealModel())->where('deal_section_id', $id)->countAllResults();
        if ($used > 0) {
            return redirect()->to(base_url('admin/deal-sections'))->with('error', 'This section is used by deals. Move those deals first.');
        }

        (new DealSectionModel())->delete($id);
        return redirect()->to(base_url('admin/deal-sections'))->with('success', 'Deal section deleted.');
    }

    private function nullableString(string $field): ?string
    {
        $value = trim((string) $this->request->getPost($field));
        return $value === '' ? null : $value;
    }

    private function nullableNumber(string $field): ?float
    {
        $value = trim((string) $this->request->getPost($field));
        return $value === '' ? null : (float) $value;
    }

    private function nullableInt(string $field): ?int
    {
        $value = trim((string) $this->request->getPost($field));
        return $value === '' ? null : (int) $value;
    }

    private function nullableDate(string $field): ?string
    {
        $value = trim((string) $this->request->getPost($field));
        if ($value === '') return null;
        return str_replace('T', ' ', $value) . (strlen($value) === 16 ? ':00' : '');
    }

    private function safeColor(string $field, string $default): string
    {
        $value = strtoupper(trim((string) $this->request->getPost($field)));
        return preg_match('/^#[0-9A-F]{6}$/', $value) ? $value : $default;
    }
}
