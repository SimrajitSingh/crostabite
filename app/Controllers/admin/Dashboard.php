<?php

namespace App\Controllers\Admin;

use App\Models\BannerModel;
use App\Models\CategoryModel;
use App\Models\DealModel;
use App\Models\ProductModel;
use App\Models\ToppingModel;

class Dashboard extends BaseAdminController
{
    public function index()
    {
        if ($redirect = $this->guard()) return $redirect;

        $products = new ProductModel();
        $deals = new DealModel();

        return $this->adminView('admin/dashboard', [
            'title' => 'Dashboard',
            'stats' => [
                'products' => $products->countAllResults(),
                'categories' => (new CategoryModel())->countAllResults(),
                'toppings' => (new ToppingModel())->countAllResults(),
                'deals' => $deals->countAllResults(),
                'banners' => (new BannerModel())->countAllResults(),
                'activeProducts' => (new ProductModel())->where('is_active', 1)->countAllResults(),
                'activeDeals' => (new DealModel())->where('is_active', 1)->countAllResults(),
            ],
            'recentProducts' => (new ProductModel())->orderBy('id', 'DESC')->findAll(6),
            'recentDeals' => (new DealModel())->orderBy('id', 'DESC')->findAll(5),
        ]);
    }
}
