<?php

namespace App\Controllers\Admin;

use App\Models\CategoryModel;
use App\Models\ProductModel;
use App\Models\ProductVariantModel;
use App\Models\ToppingModel;

class Products extends BaseAdminController
{
    public function index()
    {
        if ($redirect = $this->guard()) return $redirect;

        $db = db_connect();
        $builder = $db->table('products p')
            ->select('p.*, c.name AS category_name')
            ->join('categories c', 'c.id = p.category_id', 'left');

        $q = trim((string) $this->request->getGet('q'));
        $category = (int) $this->request->getGet('category_id');
        if ($q !== '') $builder->groupStart()->like('p.name', $q)->orLike('p.slug', $q)->groupEnd();
        if ($category > 0) $builder->where('p.category_id', $category);

        return $this->adminView('admin/products/index', [
            'title' => 'Products',
            'products' => $builder->orderBy('p.sort_order', 'ASC')->orderBy('p.id', 'DESC')->get()->getResultArray(),
            'categories' => (new CategoryModel())->where('is_active', 1)->orderBy('sort_order', 'ASC')->findAll(),
            'q' => $q,
            'selectedCategory' => $category,
        ]);
    }

    public function create()
    {
        if ($redirect = $this->guard()) return $redirect;
        return $this->adminView('admin/products/form', [
            'title' => 'Add Product',
            'product' => null,
            'variants' => [],
            'categories' => (new CategoryModel())->orderBy('sort_order', 'ASC')->findAll(),
            'toppings' => (new ToppingModel())->where('is_active', 1)->orderBy('sort_order', 'ASC')->findAll(),
            'selectedToppings' => [],
        ]);
    }

    public function edit(int $id)
    {
        if ($redirect = $this->guard()) return $redirect;
        $product = (new ProductModel())->find($id);
        if (! $product) return redirect()->to(base_url('admin/products'))->with('error', 'Product not found.');

        return $this->adminView('admin/products/form', [
            'title' => 'Edit Product',
            'product' => $product,
            'variants' => (new ProductVariantModel())->where('product_id', $id)->orderBy('sort_order', 'ASC')->findAll(),
            'categories' => (new CategoryModel())->orderBy('sort_order', 'ASC')->findAll(),
            'toppings' => (new ToppingModel())->where('is_active', 1)->orderBy('sort_order', 'ASC')->findAll(),
            'selectedToppings' => array_map('intval', array_column(db_connect()->table('product_toppings')->select('topping_id')->where('product_id', $id)->get()->getResultArray(), 'topping_id')),
        ]);
    }

    public function save()
    {
        if ($redirect = $this->guard()) return $redirect;

        $id = (int) $this->request->getPost('id');
        $name = trim((string) $this->request->getPost('name'));
        $categoryId = (int) $this->request->getPost('category_id');
        if ($name === '' || $categoryId < 1) {
            return redirect()->back()->withInput()->with('error', 'Product name and category are required.');
        }

        $productModel = new ProductModel();
        $existing = $id ? $productModel->find($id) : null;
        $imageUrl = trim((string) $this->request->getPost('image_url'));
        $image = $imageUrl !== '' ? $imageUrl : ($existing['image'] ?? null);
        $image = $this->storeUpload('image_file', 'products', $image);

        $data = [
            'category_id' => $categoryId,
            'name' => $name,
            'slug' => trim((string) $this->request->getPost('slug')) ?: $this->slugify($name),
            'short_description' => trim((string) $this->request->getPost('short_description')),
            'description' => trim((string) $this->request->getPost('description')),
            'image' => $image,
            'food_type' => (string) ($this->request->getPost('food_type') ?: 'veg'),
            'spice_level' => (string) ($this->request->getPost('spice_level') ?: 'none'),
            'is_featured' => $this->request->getPost('is_featured') ? 1 : 0,
            'is_bestseller' => $this->request->getPost('is_bestseller') ? 1 : 0,
            'is_customizable' => $this->request->getPost('is_customizable') ? 1 : 0,
            'is_active' => $this->request->getPost('is_active') ? 1 : 0,
            'sort_order' => (int) $this->request->getPost('sort_order'),
        ];

        $db = db_connect();
        $db->transStart();
        try {
            if ($id) {
                $productModel->update($id, $data);
                $productId = $id;
            } else {
                $productId = (int) $productModel->insert($data, true);
            }

            $this->saveVariants($productId);
            $this->saveToppings($productId);
            $db->transComplete();
        } catch (\Throwable $e) {
            $db->transRollback();
            return redirect()->back()->withInput()->with('error', 'Could not save product. Check duplicate slug/SKU values.');
        }

        if (! $db->transStatus()) return redirect()->back()->withInput()->with('error', 'Could not save product.');
        return redirect()->to(base_url('admin/products'))->with('success', 'Product saved.');
    }

    private function saveVariants(int $productId): void
    {
        $ids = $this->request->getPost('variant_id');
        $names = $this->request->getPost('variant_name');
        $sizes = $this->request->getPost('size_name');
        $crusts = $this->request->getPost('crust_name');
        $skus = $this->request->getPost('sku');
        $prices = $this->request->getPost('price');
        $compare = $this->request->getPost('compare_price');
        $active = $this->request->getPost('variant_active');
        $defaultIndex = (int) ($this->request->getPost('default_variant') ?? 0);

        if (! is_array($names)) $names = [];
        $model = new ProductVariantModel();
        $kept = [];
        $rowCount = count($names);

        for ($i = 0; $i < $rowCount; $i++) {
            $name = trim((string) ($names[$i] ?? ''));
            $price = (float) ($prices[$i] ?? 0);
            if ($name === '' || $price < 0) continue;

            $variantId = (int) ($ids[$i] ?? 0);
            $row = [
                'product_id' => $productId,
                'variant_name' => $name,
                'size_name' => trim((string) ($sizes[$i] ?? '')) ?: null,
                'crust_name' => trim((string) ($crusts[$i] ?? '')) ?: null,
                'sku' => trim((string) ($skus[$i] ?? '')) ?: null,
                'price' => $price,
                'compare_price' => (($compare[$i] ?? '') !== '') ? (float) $compare[$i] : null,
                'is_default' => $i === $defaultIndex ? 1 : 0,
                'is_active' => isset($active[$i]) ? 1 : 0,
                'sort_order' => $i,
            ];

            $existingVariant = $variantId > 0 ? $model->find($variantId) : null;
            if ($existingVariant && (int) $existingVariant['product_id'] === $productId) {
                $model->update($variantId, $row);
                $kept[] = $variantId;
            } else {
                $kept[] = (int) $model->insert($row, true);
            }
        }

        $existing = $model->where('product_id', $productId)->findAll();
        foreach ($existing as $variant) {
            if (! in_array((int) $variant['id'], $kept, true)) $model->delete($variant['id']);
        }
    }

    private function saveToppings(int $productId): void
    {
        $builder = db_connect()->table('product_toppings');
        $builder->where('product_id', $productId)->delete();
        $ids = $this->request->getPost('topping_ids');
        if (! is_array($ids)) return;
        foreach (array_unique(array_map('intval', $ids)) as $toppingId) {
            if ($toppingId > 0) {
                $builder->insert([
                    'product_id' => $productId,
                    'topping_id' => $toppingId,
                    'is_default' => 0,
                    'is_removable' => 1,
                ]);
            }
        }
    }

    public function delete(int $id)
    {
        if ($redirect = $this->guard()) return $redirect;
        (new ProductModel())->delete($id);
        return redirect()->to(base_url('admin/products'))->with('success', 'Product deleted.');
    }
}
