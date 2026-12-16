<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index', ['filter' => 'session']);

// Master Data (Admin & Estimator)
$routes->group('master', ['namespace' => 'App\Controllers\Master', 'filter' => ['session', 'role:admin,estimator']], static function ($routes) {
    $routes->get('units', 'UnitController::index');
    $routes->post('units', 'UnitController::store');
    $routes->post('units/(:num)/update', 'UnitController::update/$1');
    $routes->post('units/(:num)/delete', 'UnitController::delete/$1');

    $routes->get('categories', 'CategoryController::index');
    $routes->post('categories', 'CategoryController::store');
    $routes->post('categories/(:num)/update', 'CategoryController::update/$1');
    $routes->post('categories/(:num)/delete', 'CategoryController::delete/$1');

    $routes->get('vendors', 'VendorController::index');
    $routes->post('vendors', 'VendorController::store');
    $routes->post('vendors/(:num)/update', 'VendorController::update/$1');
    $routes->post('vendors/(:num)/delete', 'VendorController::delete/$1');

    $routes->get('price-items', 'PriceItemController::index');
    $routes->post('price-items', 'PriceItemController::store');
    $routes->post('price-items/import', 'PriceItemController::import');
    $routes->get('price-items/(:num)/histories', 'PriceItemController::histories/$1');
    $routes->post('price-items/(:num)/update', 'PriceItemController::update/$1');
    $routes->post('price-items/(:num)/delete', 'PriceItemController::delete/$1');

    $routes->get('ahsp', 'AhspController::index');
    $routes->post('ahsp', 'AhspController::store');
    $routes->get('ahsp/(:num)', 'AhspController::show/$1');
    $routes->post('ahsp/(:num)/components', 'AhspController::addComponent/$1');
    $routes->post('ahsp/components/(:num)/delete', 'AhspController::deleteComponent/$1');
    $routes->post('ahsp/(:num)/delete', 'AhspController::delete/$1');
});

// Proyek & RAB (Admin & Estimator)
$routes->group('projects', ['filter' => ['session', 'role:admin,estimator']], static function ($routes) {
    $routes->get('/', 'ProjectController::index');
    $routes->post('/', 'ProjectController::store');
    $routes->get('(:num)', 'ProjectController::show/$1');
    $routes->post('(:num)/rab', 'ProjectController::createRab/$1');
    $routes->get('(:num)/realizations', 'RealizationController::index/$1');
    $routes->post('(:num)/realizations', 'RealizationController::store/$1');
});

$routes->post('realizations/(:num)/change-orders', 'RealizationController::storeChangeOrder/$1', ['filter' => ['session', 'role:admin,estimator']]);
$routes->post('change-orders/(:num)/status', 'RealizationController::updateChangeOrderStatus/$1', ['filter' => ['session', 'role:admin,manajer,keuangan,direktur']]);

$routes->group('attachments', ['filter' => 'session'], static function ($routes) {
    $routes->post('upload', 'AttachmentController::upload');
    $routes->get('(:num)/download', 'AttachmentController::download/$1');
    $routes->post('(:num)/delete', 'AttachmentController::delete/$1');
});

$routes->group('rab', ['filter' => ['session', 'role:admin,estimator']], static function ($routes) {
    $routes->get('(:num)', 'RabController::show/$1');
    $routes->post('(:num)/settings', 'RabController::updateSettings/$1');
    $routes->post('(:num)/items', 'RabController::addItem/$1');
    $routes->post('items/(:num)/delete', 'RabController::deleteItem/$1');
    $routes->post('(:num)/submit', 'RabController::submit/$1');
    $routes->post('(:num)/revise', 'RabController::revise/$1');
});

// Export (semua role)
$routes->get('rab/(:num)/export/(:segment)', 'RabController::export/$1/$2', ['filter' => 'session']);

// Approval (Manajer, Keuangan, Direktur, Admin)
$routes->group('approvals', ['filter' => ['session', 'role:manajer,keuangan,direktur,admin']], static function ($routes) {
    $routes->get('/', 'ApprovalController::inbox');
    $routes->get('(:num)', 'ApprovalController::show/$1');
    $routes->post('(:num)/approve', 'ApprovalController::approve/$1');
    $routes->post('(:num)/reject', 'ApprovalController::reject/$1');
});

// Laporan (semua role)
$routes->group('reports', ['filter' => 'session'], static function ($routes) {
    $routes->get('/', 'ReportController::index');
    $routes->get('rab/(:num)', 'ReportController::rab/$1');
});

// Admin (User & Audit Log)
$routes->group('admin', ['filter' => ['session', 'role:admin']], static function ($routes) {
    $routes->get('users', 'AdminController::users');
    $routes->post('users', 'AdminController::storeUser');
    $routes->post('users/(:num)/role', 'AdminController::updateRole/$1');
    $routes->get('audit', 'AdminController::audit');
});

$routes->post('login', '\App\Controllers\Auth\LoginController::loginAction');
service('auth')->routes($routes, ['except' => ['register']]);
