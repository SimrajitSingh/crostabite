<?php

namespace App\Controllers;

use App\Libraries\DealCart;
use App\Libraries\MenuCatalog;
use App\Libraries\PizzaCatalog;
use App\Models\DealItemModel;
use App\Models\DealModel;
use App\Models\DealSectionModel;

class Site extends BaseController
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

    private function shared(string $page, string $title, array $extra = []): array
    {
        return array_merge([
            'page' => $page,
            'title' => $title,
            'pizzas' => $this->catalog->all(),
            'catalog' => $this->catalog,
            'cartCount' => $this->cartCount(),
        ], $extra);
    }

    private function cartCount(): int
    {
        $cart = session()->get('cart') ?? [];
        return array_sum(array_map(static fn ($item) => (int) ($item['qty'] ?? 0), $cart));
    }

    public function index()
    {
        $bestSellers = array_values(array_filter(
            $this->catalog->all(),
            static fn ($pizza) => (int) $pizza['reviews'] > 1000
        ));
        $bestSellers = array_slice($bestSellers, 0, 4);

        return view('pages/home', $this->shared('home', 'Crostabite', [
            'bestSellers' => $bestSellers,
        ]));
    }

    public function menu()
    {
        $activeDeal = $this->dealCart->active();
        $selected = strtolower(trim((string) $this->request->getGet('category')));

        if ($selected === '' && $activeDeal) {
            $selected = strtolower(trim((string) ($activeDeal['progress']['next']['category_slug'] ?? '')));
        }

        $menu = $this->menuCatalog->getMenu($selected);
        $dealEligibility = [];

        if ($activeDeal) {
            foreach ($menu['products'] as $product) {
                $requirement = $this->dealCart->requirementForProduct($activeDeal, $product);
                if ($requirement) {
                    $matchingVariants = $this->dealCart->matchingVariants($requirement, $product['variants'] ?? []);
                    if ($matchingVariants) {
                        $requirement['matching_variant_ids'] = array_map(static fn ($variant) => (int) $variant['id'], $matchingVariants);
                        $dealEligibility[(int) $product['id']] = $requirement;
                    }
                }
            }
        }

        return view('pages/menu', $this->shared('menu', 'Menu | Crostabite', [
            'menuCategories' => $menu['categories'],
            'menuProducts' => $menu['products'],
            'clientProducts' => $menu['products'],
            'selectedCategorySlug' => $selected === '' ? 'all' : $selected,
            'activeDeal' => $activeDeal,
            'dealEligibility' => $dealEligibility,
        ]));
    }

    public function offers()
    {
        $now = date('Y-m-d H:i:s');
        $sections = (new DealSectionModel())
            ->where('is_active', 1)
            ->orderBy('sort_order', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();

        $dealModel = new DealModel();
        $itemModel = new DealItemModel();
        $offerSections = [];

        foreach ($sections as $section) {
            $deals = $dealModel
                ->where('deal_section_id', $section['id'])
                ->where('is_active', 1)
                ->where('show_on_website', 1)
                ->groupStart()
                    ->where('start_at IS NULL', null, false)
                    ->orWhere('start_at <=', $now)
                ->groupEnd()
                ->groupStart()
                    ->where('end_at IS NULL', null, false)
                    ->orWhere('end_at >=', $now)
                ->groupEnd()
                ->orderBy('sort_order', 'ASC')
                ->orderBy('id', 'ASC')
                ->findAll();

            foreach ($deals as &$deal) {
                $deal['items'] = $itemModel
                    ->select('deal_items.*, categories.name AS category_name, products.name AS product_name, product_variants.variant_name AS variant_name')
                    ->join('categories', 'categories.id = deal_items.category_id', 'left')
                    ->join('products', 'products.id = deal_items.product_id', 'left')
                    ->join('product_variants', 'product_variants.id = deal_items.variant_id', 'left')
                    ->where('deal_items.deal_id', $deal['id'])
                    ->orderBy('deal_items.sort_order', 'ASC')
                    ->orderBy('deal_items.id', 'ASC')
                    ->findAll();

                $deal['effective_fulfillment'] = ($deal['fulfillment_type'] ?? 'inherit') === 'inherit'
                    ? ($section['fulfillment_type'] ?? 'any')
                    : ($deal['fulfillment_type'] ?? 'any');
            }
            unset($deal);

            if ($deals) {
                $section['deals'] = $deals;
                $offerSections[] = $section;
            }
        }

        return view('pages/offers', $this->shared('offers', 'Offers | Crostabite', [
            'offerSections' => $offerSections,
            'activeDeal' => $this->dealCart->active(),
        ]));
    }

    public function about()
    {
        return view('pages/about', $this->shared('about', 'About | Crostabite'));
    }

    public function contact()
    {
        if ($this->request->is('post')) {
            session()->setFlashdata('contact_success', 'Thanks! Your message has been received.');
            return redirect()->to(base_url('contact'));
        }

        return view('pages/contact', $this->shared('contact', 'Contact | Crostabite'));
    }
}
