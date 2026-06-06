<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Order::landing');
$routes->post('order/set-tipe', 'Order::setTipe');
$routes->get('menu', 'Order::menu');
$routes->post('cart/add', 'Order::addToCart');
$routes->get('menu/detail/(:num)', 'Order::detail/$1');
$routes->get('cart', 'Order::cart');
$routes->post('cart/update', 'Order::updateCart');
$routes->post('cart/remove', 'Order::removeCart');
$routes->post('cart/catatan/save', 'Order::saveCatatan');
$routes->get('payment', 'Order::payment/0');
$routes->get('payment/(:num)', 'Order::payment/$1');
$routes->post('payment/submit', 'Order::submitPayment');
$routes->get('payment/qris/(:num)', 'Order::qris/$1');
$routes->post('payment/simulate-pay', 'Order::simulatePay');
$routes->get('order/summary/(:num)', 'Order::summary/$1');
$routes->get('profile', 'Order::profile');
$routes->get('profile/edit', 'Order::editProfile');
$routes->post('profile/edit/save', 'Order::saveProfile');
$routes->get('profile/history', 'Order::history');
$routes->post('profile/language/set', 'Order::setLanguage');
$routes->post('profile/logout', 'Order::logout');
