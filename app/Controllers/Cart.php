<?php

namespace App\Controllers;

use App\Libraries\DealCart;
use App\Libraries\MenuCatalog;
use App\Libraries\PizzaCatalog;
use CodeIgniter\HTTP\ResponseInterface;

class Cart extends BaseController
{
    private PizzaCatalog $catalog;
    private MenuCatalog $menuCatalog;
    private DealCart $dealCart;

    public function __construct()
    {
        helper(['url', 'form']);
        $this->catalog = new PizzaCatalog();
        $this->menuCatalog = new MenuCatalog();
        $this->dealCart = new DealCart();
    }

    public function index()
    {
        $cart = $this->dealCart->decorateCart(session()->get('cart') ?? []);
        $totals = $this->totals($cart);

        return view('pages/cart', [
            'page' => 'cart',
            'title' => 'Cart | Crostabite',
            'pizzas' => $this->catalog->all(),
            'catalog' => $this->catalog,
            'cart' => $cart,
            'cartCount' => $totals['count'],
            'totals' => $totals,
            'promoCode' => session()->get('promo_code') ?? '',
            'hasIncompleteDeals' => $this->dealCart->hasIncompleteDeals($cart),
        ]);
    }

    public function startDeal(): ResponseInterface
    {
        $dealId = (int) $this->request->getPost('deal_id');
        $deal = $dealId > 0 ? $this->dealCart->start($dealId) : null;

        if (! $deal) {
            return redirect()->to(base_url('offers'))->with('cart_error', 'This deal is unavailable or has no selectable items.');
        }

        $next = $deal['progress']['next'] ?? null;
        $category = trim((string) ($next['category_slug'] ?? ''));
        $url = base_url('menu') . ($category !== '' ? '?category=' . urlencode($category) : '');

        return redirect()->to($url)->with(
            'deal_success',
            'Deal added. ' . ($deal['progress']['message'] ?? 'Choose the required items to complete it.')
        );
    }

    public function cancelDeal(): ResponseInterface
    {
        $key = trim((string) $this->request->getPost('deal_key'));
        if ($key !== '') {
            $this->dealCart->cancel($key);
        }

        return redirect()->to(base_url('cart'))->with('cart_success', 'Deal removed from cart.');
    }

    public function add(): ResponseInterface
    {
        $productId = (int) $this->request->getPost('product_id');
        $variantId = (int) $this->request->getPost('variant_id');

        if ($productId > 0 && $variantId > 0) {
            return $this->addDatabaseProduct($productId, $variantId);
        }

        return $this->addLegacyPizza();
    }

    private function addDatabaseProduct(int $productId, int $variantId): ResponseInterface
    {
        $qty = max(1, (int) $this->request->getPost('qty'));
        $toppingIds = $this->request->getPost('topping_ids');
        $toppingIds = is_array($toppingIds) ? $toppingIds : [];
        $dealKey = trim((string) $this->request->getPost('deal_key'));

        $selection = $this->menuCatalog->getCartSelection($productId, $variantId, $toppingIds);
        if (! $selection) {
            return $this->redirectOrJsonError('This menu option is no longer available.');
        }

        if ($dealKey !== '') {
            $result = $this->dealCart->attachSelection($dealKey, $selection, $qty);
            if (! $result['ok']) {
                return $this->redirectOrJsonError((string) $result['message']);
            }

            $complete = ! empty($result['deal']['progress']['complete']);
            $message = (string) $result['message'];

            if (! $this->request->isAJAX()) {
                if ($complete) {
                    return redirect()->to(base_url('cart'))->with('cart_success', $message);
                }

                $next = $result['deal']['progress']['next'] ?? null;
                $category = trim((string) ($next['category_slug'] ?? ''));
                $url = base_url('menu') . ($category !== '' ? '?category=' . urlencode($category) : '');
                return redirect()->to($url)->with('deal_success', $message);
            }

            $cart = session()->get('cart') ?? [];
            return $this->response->setJSON([
                'ok' => true,
                'deal' => true,
                'complete' => $complete,
                'message' => $message,
                'totals' => $this->totals($cart),
                'csrfHash' => csrf_hash(),
            ]);
        }

        $selectedIds = array_map(static fn ($t) => (int) $t['id'], $selection['toppings']);
        sort($selectedIds);
        $key = 'db-' . $productId . '-' . $variantId . '-' . implode(',', $selectedIds);

        $cart = session()->get('cart') ?? [];
        $found = false;
        foreach ($cart as &$item) {
            if (($item['key'] ?? '') === $key) {
                $item['qty'] += $qty;
                $found = true;
                break;
            }
        }
        unset($item);

        if (! $found) {
            $cart[] = [
                'source' => 'database',
                'key' => $key,
                'product_id' => $productId,
                'variant_id' => $variantId,
                'pizza_id' => $productId,
                'pizza' => [
                    'id' => $productId,
                    'name' => $selection['product']['name'],
                    'img' => $selection['product']['imageUrl'],
                    'food_type' => $selection['product']['foodType'],
                ],
                'size' => $selection['variant']['size'] ?: $selection['variant']['name'],
                'crust' => $selection['variant']['crust'],
                'variant_name' => $selection['variant']['name'],
                'toppings' => array_column($selection['toppings'], 'name'),
                'topping_ids' => $selectedIds,
                'qty' => $qty,
                'unit' => $selection['unit'],
            ];
        }

        session()->set('cart', $cart);

        if (! $this->request->isAJAX()) {
            return redirect()->back()->with('cart_success', 'Added to cart successfully.');
        }

        return $this->response->setJSON([
            'ok' => true,
            'message' => 'Added to cart.',
            'totals' => $this->totals($cart),
            'csrfHash' => csrf_hash(),
        ]);
    }

    private function addLegacyPizza(): ResponseInterface
    {
        $pizzaId = (int) $this->request->getPost('pizza_id');
        $size = (string) $this->request->getPost('size');
        $crust = (string) $this->request->getPost('crust');
        $qty = max(1, (int) $this->request->getPost('qty'));
        $toppings = $this->request->getPost('toppings');
        $toppings = is_array($toppings) ? $toppings : [];

        $pizza = $this->catalog->find($pizzaId);
        if (! $pizza || ! in_array($size, $this->catalog->sizes(), true) || ! in_array($crust, $this->catalog->crusts(), true)) {
            return $this->response->setStatusCode(422)->setJSON([
                'ok' => false,
                'message' => 'Invalid product configuration.',
                'csrfHash' => csrf_hash(),
            ]);
        }

        $toppings = array_values(array_intersect($toppings, $this->catalog->toppings()));
        sort($toppings);
        $key = $pizzaId . '-' . $size . '-' . $crust . '-' . implode(',', $toppings);
        $unit = $this->catalog->calculateUnit($pizza, $size, $crust, $toppings);

        $cart = session()->get('cart') ?? [];
        $found = false;
        foreach ($cart as &$item) {
            if (($item['key'] ?? '') === $key) {
                $item['qty'] += $qty;
                $found = true;
                break;
            }
        }
        unset($item);

        if (! $found) {
            $cart[] = [
                'source' => 'legacy',
                'key' => $key,
                'pizza_id' => $pizzaId,
                'pizza' => $pizza,
                'size' => $size,
                'crust' => $crust,
                'toppings' => $toppings,
                'qty' => $qty,
                'unit' => $unit,
            ];
        }

        session()->set('cart', $cart);
        return $this->response->setJSON([
            'ok' => true,
            'message' => 'Added to cart.',
            'totals' => $this->totals($cart),
            'csrfHash' => csrf_hash(),
        ]);
    }

    public function update(): ResponseInterface
    {
        $key = (string) $this->request->getPost('key');
        $qty = max(1, (int) $this->request->getPost('qty'));
        $cart = session()->get('cart') ?? [];

        foreach ($cart as &$item) {
            if (($item['key'] ?? '') === $key && ($item['source'] ?? '') !== 'deal') {
                $item['qty'] = $qty;
                break;
            }
        }
        unset($item);

        session()->set('cart', $cart);
        return $this->response->setJSON(['ok' => true, 'totals' => $this->totals($cart), 'csrfHash' => csrf_hash()]);
    }

    public function remove(): ResponseInterface
    {
        $key = (string) $this->request->getPost('key');
        $cart = session()->get('cart') ?? [];

        foreach ($cart as $item) {
            if (($item['key'] ?? '') === $key && ($item['source'] ?? '') === 'deal') {
                $this->dealCart->cancel($key);
                $cart = session()->get('cart') ?? [];
                return $this->response->setJSON(['ok' => true, 'totals' => $this->totals($cart), 'empty' => count($cart) === 0, 'csrfHash' => csrf_hash()]);
            }
        }

        $cart = array_values(array_filter($cart, static fn ($item) => ($item['key'] ?? '') !== $key));
        session()->set('cart', $cart);
        return $this->response->setJSON(['ok' => true, 'totals' => $this->totals($cart), 'empty' => count($cart) === 0, 'csrfHash' => csrf_hash()]);
    }

    public function promo(): ResponseInterface
    {
        $code = strtoupper(trim((string) $this->request->getPost('code')));
        $cart = session()->get('cart') ?? [];
        $subtotal = $this->subtotal($cart);
        $discount = $this->catalog->promoDiscount($code, $subtotal);

        if ($discount <= 0) {
            session()->remove('promo_code');
            return $this->response->setJSON([
                'ok' => false,
                'message' => 'Invalid promo code. Try FIRST20, B1G1 or CROSTALOVE.',
                'totals' => $this->totals($cart),
                'csrfHash' => csrf_hash(),
            ]);
        }

        session()->set('promo_code', $code);
        return $this->response->setJSON([
            'ok' => true,
            'message' => 'Code applied! You saved ₹' . number_format($discount, 0),
            'totals' => $this->totals($cart),
            'csrfHash' => csrf_hash(),
        ]);
    }

    private function redirectOrJsonError(string $message): ResponseInterface
    {
        if (! $this->request->isAJAX()) {
            return redirect()->back()->with('cart_error', $message);
        }

        return $this->response
            ->setStatusCode(422)
            ->setJSON([
                'ok' => false,
                'message' => $message,
                'csrfHash' => csrf_hash(),
            ]);
    }

    private function subtotal(array $cart): float
    {
        return array_sum(array_map(static fn ($item) => ((float) ($item['unit'] ?? 0)) * ((int) ($item['qty'] ?? 0)), $cart));
    }

    private function totals(array $cart): array
    {
        $subtotal = $this->subtotal($cart);
        $delivery = $subtotal > 0 ? PizzaCatalog::DELIVERY_FEE : 0;
        $tax = round($subtotal * PizzaCatalog::TAX_RATE, 2);
        $promo = (string) (session()->get('promo_code') ?? '');
        $discount = $promo !== '' ? $this->catalog->promoDiscount($promo, $subtotal) : 0;
        $count = array_sum(array_map(static fn ($item) => (int) ($item['qty'] ?? 0), $cart));

        return [
            'subtotal' => $subtotal,
            'delivery' => $delivery,
            'tax' => $tax,
            'discount' => $discount,
            'total' => max(0, $subtotal + $delivery + $tax - $discount),
            'count' => $count,
        ];
    }
}
