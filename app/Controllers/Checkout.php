<?php

namespace App\Controllers;

use App\Libraries\DealCart;
use App\Libraries\PizzaCatalog;

class Checkout extends BaseController
{
    private PizzaCatalog $catalog;
    private DealCart $dealCart;

    public function __construct()
    {
        helper(['url', 'form']);
        $this->catalog = new PizzaCatalog();
        $this->dealCart = new DealCart();
    }

    public function index()
    {
        $cart = $this->dealCart->decorateCart(session()->get('cart') ?? []);
        if ($this->dealCart->hasIncompleteDeals($cart)) {
            return redirect()->to(base_url('cart'))->with('cart_error', 'Complete all deal selections before checkout.');
        }

        $totals = $this->totals($cart);

        return view('pages/checkout', [
            'page' => 'checkout',
            'title' => 'Checkout | Crostabite',
            'pizzas' => $this->catalog->all(),
            'catalog' => $this->catalog,
            'cart' => $cart,
            'cartCount' => $totals['count'],
            'totals' => $totals,
        ]);
    }

    public function placeOrder()
    {
        $cart = $this->dealCart->decorateCart(session()->get('cart') ?? []);
        if (! $cart) {
            return redirect()->to(base_url('menu'));
        }

        if ($this->dealCart->hasIncompleteDeals($cart)) {
            return redirect()->to(base_url('cart'))->with('cart_error', 'Complete all deal selections before placing your order.');
        }

        $required = ['first_name', 'last_name', 'email', 'mobile', 'house', 'area', 'city', 'pincode', 'payment'];
        foreach ($required as $field) {
            if (trim((string) $this->request->getPost($field)) === '') {
                session()->setFlashdata('checkout_error', 'Please complete all required checkout fields.');
                return redirect()->back()->withInput();
            }
        }

        $totals = $this->totals($cart);
        $order = [
            'orderNum' => 'CB' . random_int(100000, 999999),
            'cart' => $cart,
            'totals' => $totals,
            'customer' => [
                'first_name' => trim((string) $this->request->getPost('first_name')),
                'last_name' => trim((string) $this->request->getPost('last_name')),
                'email' => trim((string) $this->request->getPost('email')),
                'mobile' => trim((string) $this->request->getPost('mobile')),
                'house' => trim((string) $this->request->getPost('house')),
                'area' => trim((string) $this->request->getPost('area')),
                'city' => trim((string) $this->request->getPost('city')),
                'pincode' => trim((string) $this->request->getPost('pincode')),
                'instructions' => trim((string) $this->request->getPost('instructions')),
            ],
            'payment' => (string) $this->request->getPost('payment'),
            'createdAt' => date('Y-m-d H:i:s'),
        ];

        session()->set('last_order', $order);
        session()->remove('cart');
        session()->remove('promo_code');
        session()->remove('active_deal_key');
        return redirect()->to(base_url('confirmation'));
    }

    public function confirmation()
    {
        $order = session()->get('last_order');
        if (! $order) {
            return redirect()->to(base_url('menu'));
        }

        return view('pages/confirmation', [
            'page' => 'confirmation',
            'title' => 'Order Confirmed | Crostabite',
            'pizzas' => $this->catalog->all(),
            'catalog' => $this->catalog,
            'cartCount' => 0,
            'order' => $order,
        ]);
    }

    private function totals(array $cart): array
    {
        $subtotal = array_sum(array_map(static fn ($item) => ((float) ($item['unit'] ?? 0)) * ((int) ($item['qty'] ?? 0)), $cart));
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
