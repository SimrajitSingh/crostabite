<?php

namespace App\Libraries;

class MenuCatalog
{
    public function getMenu(string $categorySlug = ''): array
    {
        $db = db_connect();

        $categories = $db->table('categories')
            ->where('is_active', 1)
            ->orderBy('sort_order', 'ASC')
            ->orderBy('name', 'ASC')
            ->get()
            ->getResultArray();

        $builder = $db->table('products p')
            ->select('p.*, c.name AS category_name, c.slug AS category_slug')
            ->join('categories c', 'c.id = p.category_id', 'inner')
            ->where('p.is_active', 1)
            ->where('c.is_active', 1);

        if ($categorySlug !== '' && $categorySlug !== 'all') {
            $builder->where('c.slug', $categorySlug);
        }

        $rows = $builder
            ->orderBy('c.sort_order', 'ASC')
            ->orderBy('p.sort_order', 'ASC')
            ->orderBy('p.name', 'ASC')
            ->get()
            ->getResultArray();

        if (! $rows) {
            return [
                'categories' => $categories,
                'products' => [],
            ];
        }

        $productIds = array_map('intval', array_column($rows, 'id'));

        $variants = $db->table('product_variants')
            ->whereIn('product_id', $productIds)
            ->where('is_active', 1)
            ->orderBy('sort_order', 'ASC')
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        $variantMap = [];
        foreach ($variants as $variant) {
            $variantMap[(int) $variant['product_id']][] = [
                'id' => (int) $variant['id'],
                'name' => $variant['variant_name'],
                'size' => $variant['size_name'] ?: '',
                'crust' => $variant['crust_name'] ?: '',
                'sku' => $variant['sku'] ?: '',
                'price' => (float) $variant['price'],
                'comparePrice' => $variant['compare_price'] !== null ? (float) $variant['compare_price'] : null,
                'isDefault' => (bool) $variant['is_default'],
            ];
        }

        $toppingRows = $db->table('product_toppings pt')
            ->select('pt.product_id, pt.is_default, pt.is_removable, t.id, t.name, t.type, t.price, t.image')
            ->join('toppings t', 't.id = pt.topping_id', 'inner')
            ->whereIn('pt.product_id', $productIds)
            ->where('t.is_active', 1)
            ->orderBy('t.sort_order', 'ASC')
            ->orderBy('t.name', 'ASC')
            ->get()
            ->getResultArray();

        $toppingMap = [];
        foreach ($toppingRows as $topping) {
            $toppingMap[(int) $topping['product_id']][] = [
                'id' => (int) $topping['id'],
                'name' => $topping['name'],
                'type' => $topping['type'],
                'price' => (float) $topping['price'],
                'image' => $this->imageUrl($topping['image'] ?? null),
                'isDefault' => (bool) $topping['is_default'],
                'isRemovable' => (bool) $topping['is_removable'],
            ];
        }

        $products = [];
        foreach ($rows as $row) {
            $id = (int) $row['id'];
            $productVariants = $variantMap[$id] ?? [];
            $prices = array_column($productVariants, 'price');

            $products[] = [
                'id' => $id,
                'name' => $row['name'],
                'slug' => $row['slug'],
                'description' => $row['short_description'] ?: ($row['description'] ?: ''),
                'fullDescription' => $row['description'] ?: ($row['short_description'] ?: ''),
                'image' => $row['image'] ?: '',
                'imageUrl' => $this->imageUrl($row['image'] ?? null),
                'foodType' => $row['food_type'],
                'spiceLevel' => $row['spice_level'],
                'categoryId' => (int) $row['category_id'],
                'category' => $row['category_name'],
                'categorySlug' => $row['category_slug'],
                'isFeatured' => (bool) $row['is_featured'],
                'isBestseller' => (bool) $row['is_bestseller'],
                'isCustomizable' => (bool) $row['is_customizable'],
                'minPrice' => $prices ? min($prices) : null,
                'variants' => $productVariants,
                'toppings' => $toppingMap[$id] ?? [],
            ];
        }

        return [
            'categories' => $categories,
            'products' => $products,
        ];
    }

    public function getCartSelection(int $productId, int $variantId, array $toppingIds = []): ?array
    {
        $db = db_connect();

        $product = $db->table('products p')
            ->select('p.*, c.name AS category_name, c.slug AS category_slug')
            ->join('categories c', 'c.id = p.category_id', 'inner')
            ->where('p.id', $productId)
            ->where('p.is_active', 1)
            ->where('c.is_active', 1)
            ->get()
            ->getRowArray();

        if (! $product) {
            return null;
        }

        $variant = $db->table('product_variants')
            ->where('id', $variantId)
            ->where('product_id', $productId)
            ->where('is_active', 1)
            ->get()
            ->getRowArray();

        if (! $variant) {
            return null;
        }

        $toppingIds = array_values(array_unique(array_filter(array_map('intval', $toppingIds))));
        $selectedToppings = [];

        if ($toppingIds) {
            $selectedToppings = $db->table('product_toppings pt')
                ->select('t.id, t.name, t.price, t.type')
                ->join('toppings t', 't.id = pt.topping_id', 'inner')
                ->where('pt.product_id', $productId)
                ->where('t.is_active', 1)
                ->whereIn('t.id', $toppingIds)
                ->orderBy('t.name', 'ASC')
                ->get()
                ->getResultArray();
        }

        $unit = (float) $variant['price'];
        foreach ($selectedToppings as &$topping) {
            $topping['id'] = (int) $topping['id'];
            $topping['price'] = (float) $topping['price'];
            $unit += $topping['price'];
        }
        unset($topping);

        return [
            'product' => [
                'id' => (int) $product['id'],
                'name' => $product['name'],
                'image' => $product['image'] ?: '',
                'imageUrl' => $this->imageUrl($product['image'] ?? null),
                'foodType' => $product['food_type'],
                'category' => $product['category_name'],
                'categoryId' => (int) $product['category_id'],
                'categorySlug' => $product['category_slug'],
            ],
            'variant' => [
                'id' => (int) $variant['id'],
                'name' => $variant['variant_name'],
                'size' => $variant['size_name'] ?: '',
                'crust' => $variant['crust_name'] ?: '',
                'price' => (float) $variant['price'],
            ],
            'toppings' => $selectedToppings,
            'unit' => $unit,
        ];
    }

    public function imageUrl(?string $image): string
    {
        $image = trim((string) $image);
        if ($image === '') {
            return 'https://images.unsplash.com/photo-1579751626657-72bc17010498?w=900&h=600&fit=crop&auto=format';
        }

        if (preg_match('#^https?://#i', $image)) {
            return $image;
        }

        return base_url(ltrim($image, '/'));
    }
}
