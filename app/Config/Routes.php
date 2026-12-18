<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Site::index');
$routes->get('menu', 'Site::menu');
$routes->get('offers', 'Site::offers');
$routes->get('about', 'Site::about');
$routes->match(['get', 'post'], 'contact', 'Site::contact');
$routes->get('cart', 'Cart::index');
$routes->post('cart/add', 'Cart::add');
$routes->post('cart/deal/start', 'Cart::startDeal');
$routes->post('cart/deal/cancel', 'Cart::cancelDeal');
$routes->post('cart/update', 'Cart::update');
$routes->post('cart/remove', 'Cart::remove');
$routes->post('cart/promo', 'Cart::promo');
$routes->get('checkout', 'Checkout::index');
$routes->post('checkout/place-order', 'Checkout::placeOrder');
$routes->get('confirmation', 'Checkout::confirmation');

$routes->match(['get', 'post'], 'admin/login', 'Admin\\Auth::login');
$routes->match(['get', 'post'], 'admin/setup', 'Admin\\Auth::setup');
$routes->post('admin/logout', 'Admin\\Auth::logout');
$routes->get('admin', 'Admin\\Dashboard::index');

$routes->get('admin/categories', 'Admin\\Categories::index');
$routes->get('admin/categories/create', 'Admin\\Categories::create');
$routes->get('admin/categories/edit/(:num)', 'Admin\\Categories::edit/$1');
$routes->post('admin/categories/save', 'Admin\\Categories::save');
$routes->post('admin/categories/delete/(:num)', 'Admin\\Categories::delete/$1');

$routes->get('admin/products', 'Admin\\Products::index');
$routes->get('admin/products/create', 'Admin\\Products::create');
$routes->get('admin/products/edit/(:num)', 'Admin\\Products::edit/$1');
$routes->post('admin/products/save', 'Admin\\Products::save');
$routes->post('admin/products/delete/(:num)', 'Admin\\Products::delete/$1');

$routes->get('admin/toppings', 'Admin\\Toppings::index');
$routes->get('admin/toppings/create', 'Admin\\Toppings::create');
$routes->get('admin/toppings/edit/(:num)', 'Admin\\Toppings::edit/$1');
$routes->post('admin/toppings/save', 'Admin\\Toppings::save');
$routes->post('admin/toppings/delete/(:num)', 'Admin\\Toppings::delete/$1');

$routes->get('admin/deals', 'Admin\\Deals::index');
$routes->get('admin/deals/create', 'Admin\\Deals::create');
$routes->get('admin/deals/edit/(:num)', 'Admin\\Deals::edit/$1');
$routes->post('admin/deals/save', 'Admin\\Deals::save');
$routes->post('admin/deals/delete/(:num)', 'Admin\\Deals::delete/$1');

$routes->get('admin/banners', 'Admin\\Banners::index');
$routes->get('admin/banners/create', 'Admin\\Banners::create');
$routes->get('admin/banners/edit/(:num)', 'Admin\\Banners::edit/$1');
$routes->post('admin/banners/save', 'Admin\\Banners::save');
$routes->post('admin/banners/delete/(:num)', 'Admin\\Banners::delete/$1');

// Deal section management
$routes->get('admin/deal-sections', 'Admin\\Deals::sections');
$routes->post('admin/deal-sections/save', 'Admin\\Deals::saveSection');
$routes->post('admin/deal-sections/delete/(:num)', 'Admin\\Deals::deleteSection/$1');
