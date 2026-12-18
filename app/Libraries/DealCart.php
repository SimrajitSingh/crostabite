<?php

namespace App\Libraries;

class DealCart
{
    public function start(int $dealId): ?array
    {
        $db = db_connect();
        $now = date('Y-m-d H:i:s');

        $deal = $db->table('deals d')
            ->select('d.*, ds.name AS section_name, ds.slug AS section_slug, ds.fulfillment_type AS section_fulfillment')
            ->join('deal_sections ds', 'ds.id = d.deal_section_id', 'left')
            ->where('d.id', $dealId)
            ->where('d.is_active', 1)
            ->where('d.show_on_website', 1)
            ->groupStart()
                ->where('d.start_at IS NULL', null, false)
                ->orWhere('d.start_at <=', $now)
            ->groupEnd()
            ->groupStart()
                ->where('d.end_at IS NULL', null, false)
                ->orWhere('d.end_at >=', $now)
            ->groupEnd()
            ->get()
            ->getRowArray();

        if (! $deal) {
            return null;
        }

        $items = $db->table('deal_items di')
            ->select('di.*, c.name AS category_name, c.slug AS category_slug, p.name AS product_name, pv.variant_name, pv.size_name AS variant_size_name, pv.crust_name AS variant_crust_name')
            ->join('categories c', 'c.id = di.category_id', 'left')
            ->join('products p', 'p.id = di.product_id', 'left')
            ->join('product_variants pv', 'pv.id = di.variant_id', 'left')
            ->where('di.deal_id', $dealId)
            ->orderBy('di.sort_order', 'ASC')
            ->orderBy('di.id', 'ASC')
            ->get()
            ->getResultArray();

        if (! $items) {
            return null;
        }

        $requirements = [];
        foreach ($items as $item) {
            $required = max(1, (int) ($item['quantity'] ?? 1));
            $requirements[] = [
                'deal_item_id' => (int) $item['id'],
                'category_id' => $item['category_id'] !== null ? (int) $item['category_id'] : null,
                'category_name' => (string) ($item['category_name'] ?? ''),
                'category_slug' => (string) ($item['category_slug'] ?? ''),
                'product_id' => $item['product_id'] !== null ? (int) $item['product_id'] : null,
                'product_name' => (string) ($item['product_name'] ?? ''),
                'variant_id' => $item['variant_id'] !== null ? (int) $item['variant_id'] : null,
                'variant_name' => (string) ($item['variant_name'] ?? ''),
                'variant_size_name' => (string) ($item['variant_size_name'] ?? ''),
                'variant_crust_name' => (string) ($item['variant_crust_name'] ?? ''),
                'item_label' => trim((string) ($item['item_label'] ?? '')),
                'size_label' => trim((string) ($item['size_label'] ?? '')),
                'selection_mode' => (string) ($item['selection_mode'] ?? 'fixed'),
                'is_free' => ! empty($item['is_free']) || (($item['item_role'] ?? '') === 'free'),
                'required_qty' => $required,
                'selected_count' => 0,
                'selections' => [],
            ];
        }

        $key = 'deal-' . $dealId . '-' . bin2hex(random_bytes(5));
        $fulfillment = ($deal['fulfillment_type'] ?? 'inherit') === 'inherit'
            ? ($deal['section_fulfillment'] ?? 'any')
            : ($deal['fulfillment_type'] ?? 'any');

        $cartItem = [
            'source' => 'deal',
            'key' => $key,
            'deal_id' => (int) $deal['id'],
            'deal' => [
                'id' => (int) $deal['id'],
                'title' => (string) $deal['title'],
                'badge_text' => (string) ($deal['badge_text'] ?? ''),
                'description' => (string) ($deal['description'] ?? ''),
                'terms_text' => (string) ($deal['terms_text'] ?? ''),
                'currency_symbol' => (string) ($deal['currency_symbol'] ?: '₹'),
                'fulfillment' => (string) $fulfillment,
                'section_name' => (string) ($deal['section_name'] ?? ''),
            ],
            'requirements' => $requirements,
            'base_price' => (float) ($deal['fixed_price'] ?? 0),
            'extras_total' => 0.0,
            'unit' => (float) ($deal['fixed_price'] ?? 0),
            'qty' => 1,
        ];

        $cart = session()->get('cart') ?? [];
        $cart[] = $cartItem;
        session()->set('cart', $cart);
        session()->set('active_deal_key', $key);

        return $this->decorate($cartItem);
    }

    public function active(): ?array
    {
        $key = (string) (session()->get('active_deal_key') ?? '');
        if ($key === '') {
            return null;
        }

        $cart = session()->get('cart') ?? [];
        foreach ($cart as $item) {
            if (($item['source'] ?? '') === 'deal' && ($item['key'] ?? '') === $key) {
                $decorated = $this->decorate($item);
                if (! empty($decorated['progress']['complete'])) {
                    session()->remove('active_deal_key');
                    return null;
                }
                return $decorated;
            }
        }

        session()->remove('active_deal_key');
        return null;
    }

    public function decorate(array $dealItem): array
    {
        $progress = $this->progress($dealItem);
        $dealItem['progress'] = $progress;
        return $dealItem;
    }

    public function decorateCart(array $cart): array
    {
        foreach ($cart as &$item) {
            if (($item['source'] ?? '') === 'deal') {
                $item = $this->decorate($item);
            }
        }
        unset($item);
        return $cart;
    }

    public function progress(array $dealItem): array
    {
        $total = 0;
        $selected = 0;
        $requirements = [];
        $next = null;

        foreach (($dealItem['requirements'] ?? []) as $requirement) {
            $required = max(1, (int) ($requirement['required_qty'] ?? 1));
            $done = min($required, (int) ($requirement['selected_count'] ?? 0));
            $remaining = max(0, $required - $done);
            $total += $required;
            $selected += $done;

            $requirement['remaining'] = $remaining;
            $requirement['complete'] = $remaining === 0;
            $requirement['label'] = $this->requirementLabel($requirement);
            $requirements[] = $requirement;

            if ($next === null && $remaining > 0) {
                $next = $requirement;
            }
        }

        $remaining = max(0, $total - $selected);
        $percent = $total > 0 ? (int) round(($selected / $total) * 100) : 100;

        return [
            'total' => $total,
            'selected' => $selected,
            'remaining' => $remaining,
            'percent' => min(100, max(0, $percent)),
            'complete' => $remaining === 0,
            'requirements' => $requirements,
            'next' => $next,
            'message' => $this->progressMessage($remaining, $next),
        ];
    }

    public function requirementForProduct(array $dealItem, array $product): ?array
    {
        foreach (($this->decorate($dealItem)['progress']['requirements'] ?? []) as $requirement) {
            if (($requirement['remaining'] ?? 0) <= 0) {
                continue;
            }

            if ($this->matchesProduct($requirement, $product)) {
                return $requirement;
            }
        }

        return null;
    }

    public function matchingVariants(array $requirement, array $variants): array
    {
        return array_values(array_filter($variants, function (array $variant) use ($requirement): bool {
            if (! empty($requirement['variant_id']) && (int) $variant['id'] !== (int) $requirement['variant_id']) {
                return false;
            }

            $sizeLabel = $this->normalize((string) ($requirement['size_label'] ?? ''));
            if ($sizeLabel !== '') {
                $variantSize = $this->normalize((string) ($variant['size'] ?? ''));
                $variantName = $this->normalize((string) ($variant['name'] ?? ''));
                if ($variantSize !== $sizeLabel && ! str_contains($variantName, $sizeLabel)) {
                    return false;
                }
            }

            return true;
        }));
    }

    public function attachSelection(string $dealKey, array $selection, int $qty): array
    {
        $qty = max(1, $qty);
        $cart = session()->get('cart') ?? [];
        $dealIndex = null;

        foreach ($cart as $index => $item) {
            if (($item['source'] ?? '') === 'deal' && ($item['key'] ?? '') === $dealKey) {
                $dealIndex = $index;
                break;
            }
        }

        if ($dealIndex === null) {
            return ['ok' => false, 'message' => 'That deal is no longer active.'];
        }

        $dealItem = $cart[$dealIndex];
        $requirementIndex = null;

        foreach (($dealItem['requirements'] ?? []) as $index => $requirement) {
            $remaining = max(0, (int) ($requirement['required_qty'] ?? 1) - (int) ($requirement['selected_count'] ?? 0));
            if ($remaining <= 0) {
                continue;
            }

            if ($this->matchesSelection($requirement, $selection)) {
                $requirementIndex = $index;
                break;
            }
        }

        if ($requirementIndex === null) {
            return [
                'ok' => false,
                'message' => 'This product or size does not match the next item required for your deal.',
            ];
        }

        $requirement = $dealItem['requirements'][$requirementIndex];
        $remaining = max(0, (int) $requirement['required_qty'] - (int) $requirement['selected_count']);
        $allocated = min($qty, $remaining);

        $toppingIds = array_map(static fn ($t) => (int) $t['id'], $selection['toppings'] ?? []);
        sort($toppingIds);
        $selectionKey = 'deal-selection-' . (int) $selection['product']['id'] . '-' . (int) $selection['variant']['id'] . '-' . implode(',', $toppingIds);

        $extraUnit = 0.0;
        foreach (($selection['toppings'] ?? []) as $topping) {
            $extraUnit += (float) ($topping['price'] ?? 0);
        }

        $existingIndex = null;
        foreach (($dealItem['requirements'][$requirementIndex]['selections'] ?? []) as $index => $existing) {
            if (($existing['key'] ?? '') === $selectionKey) {
                $existingIndex = $index;
                break;
            }
        }

        $selectionRow = [
            'key' => $selectionKey,
            'product_id' => (int) $selection['product']['id'],
            'variant_id' => (int) $selection['variant']['id'],
            'name' => (string) $selection['product']['name'],
            'image' => (string) ($selection['product']['imageUrl'] ?? ''),
            'category_id' => (int) ($selection['product']['categoryId'] ?? 0),
            'category' => (string) ($selection['product']['category'] ?? ''),
            'size' => (string) ($selection['variant']['size'] ?? ''),
            'crust' => (string) ($selection['variant']['crust'] ?? ''),
            'variant_name' => (string) ($selection['variant']['name'] ?? ''),
            'toppings' => array_column($selection['toppings'] ?? [], 'name'),
            'topping_ids' => $toppingIds,
            'qty' => $allocated,
            'extra_unit' => $extraUnit,
        ];

        if ($existingIndex === null) {
            $dealItem['requirements'][$requirementIndex]['selections'][] = $selectionRow;
        } else {
            $dealItem['requirements'][$requirementIndex]['selections'][$existingIndex]['qty'] += $allocated;
        }

        $dealItem['requirements'][$requirementIndex]['selected_count'] += $allocated;
        $dealItem = $this->recalculatePrice($dealItem);
        $cart[$dealIndex] = $dealItem;
        session()->set('cart', $cart);

        $decorated = $this->decorate($dealItem);
        if (! empty($decorated['progress']['complete'])) {
            session()->remove('active_deal_key');
        } else {
            session()->set('active_deal_key', $dealKey);
        }

        return [
            'ok' => true,
            'allocated' => $allocated,
            'requested' => $qty,
            'deal' => $decorated,
            'message' => ! empty($decorated['progress']['complete'])
                ? 'Deal complete. All required items have been selected.'
                : $decorated['progress']['message'],
        ];
    }

    public function cancel(string $dealKey): void
    {
        $cart = array_values(array_filter(
            session()->get('cart') ?? [],
            static fn (array $item): bool => ($item['key'] ?? '') !== $dealKey
        ));
        session()->set('cart', $cart);

        if ((string) (session()->get('active_deal_key') ?? '') === $dealKey) {
            session()->remove('active_deal_key');
        }
    }

    public function hasIncompleteDeals(array $cart): bool
    {
        foreach ($cart as $item) {
            if (($item['source'] ?? '') === 'deal' && ! $this->progress($item)['complete']) {
                return true;
            }
        }
        return false;
    }

    private function recalculatePrice(array $dealItem): array
    {
        $extras = 0.0;
        foreach (($dealItem['requirements'] ?? []) as $requirement) {
            foreach (($requirement['selections'] ?? []) as $selection) {
                $extras += (float) ($selection['extra_unit'] ?? 0) * (int) ($selection['qty'] ?? 0);
            }
        }

        $dealItem['extras_total'] = $extras;
        $dealItem['unit'] = (float) ($dealItem['base_price'] ?? 0) + $extras;
        return $dealItem;
    }

    private function matchesProduct(array $requirement, array $product): bool
    {
        if (! empty($requirement['product_id']) && (int) $requirement['product_id'] !== (int) ($product['id'] ?? 0)) {
            return false;
        }

        if (! empty($requirement['category_id']) && (int) $requirement['category_id'] !== (int) ($product['categoryId'] ?? 0)) {
            return false;
        }

        return true;
    }

    private function matchesSelection(array $requirement, array $selection): bool
    {
        if (! $this->matchesProduct($requirement, $selection['product'] ?? [])) {
            return false;
        }

        if (! empty($requirement['variant_id']) && (int) $requirement['variant_id'] !== (int) ($selection['variant']['id'] ?? 0)) {
            return false;
        }

        $sizeLabel = $this->normalize((string) ($requirement['size_label'] ?? ''));
        if ($sizeLabel !== '') {
            $variantSize = $this->normalize((string) ($selection['variant']['size'] ?? ''));
            $variantName = $this->normalize((string) ($selection['variant']['name'] ?? ''));
            if ($variantSize !== $sizeLabel && ! str_contains($variantName, $sizeLabel)) {
                return false;
            }
        }

        return true;
    }

    private function requirementLabel(array $requirement): string
    {
        $label = trim((string) ($requirement['item_label'] ?? ''));
        if ($label !== '') {
            return $label;
        }

        $label = trim((string) ($requirement['variant_name'] ?? ''));
        if ($label !== '') {
            return $label;
        }

        $label = trim((string) ($requirement['product_name'] ?? ''));
        if ($label !== '') {
            return $label;
        }

        $label = trim((string) ($requirement['category_name'] ?? ''));
        return $label !== '' ? $label : 'Deal item';
    }

    private function progressMessage(int $remaining, ?array $next): string
    {
        if ($remaining <= 0) {
            return 'Your deal is complete.';
        }

        if (! $next) {
            return $remaining . ' more item' . ($remaining === 1 ? '' : 's') . ' needed to complete this deal.';
        }

        $nextRemaining = max(1, (int) ($next['required_qty'] ?? 1) - (int) ($next['selected_count'] ?? 0));
        $label = $this->requirementLabel($next);

        return $nextRemaining . ' more ' . $label . ' ' . ($nextRemaining === 1 ? 'is' : 'are') . ' needed to complete this deal.';
    }

    private function normalize(string $value): string
    {
        return strtolower(trim(preg_replace('/\s+/', ' ', $value)));
    }
}
