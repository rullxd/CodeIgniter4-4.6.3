<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Dashboard::index');

// ===== Dashboard =====
$routes->get('/dashboard', 'Dashboard::index');

// ===== Manajemen Staf Gudang =====
$routes->get('/staff', 'StaffGudangController::index');
$routes->post('/staff/simpan', 'StaffGudangController::simpan');
$routes->get('/staff/edit/(:num)', 'StaffGudangController::edit/$1');
$routes->post('/staff/update', 'StaffGudangController::update');
$routes->post('/staff/delete/(:num)', 'StaffGudangController::delete/$1');

// ===== Manajemen Mesin Percetakan =====
$routes->get('/mesin', 'MesinPercetakan::index');
$routes->post('/mesin/simpan', 'MesinPercetakan::simpan');
$routes->get('/mesin/edit/(:num)', 'MesinPercetakan::edit/$1');
$routes->post('/mesin/update', 'MesinPercetakan::update');
$routes->post('/mesin/delete/(:num)', 'MesinPercetakan::delete/$1');

// ===== Manajemen Inventori (Bahan Baku) =====
$routes->get('/inventori', 'Inventori::index');
$routes->post('/inventori/simpan', 'Inventori::simpan');
$routes->get('/inventori/edit/(:num)', 'Inventori::edit/$1');
$routes->post('/inventori/update', 'Inventori::update');
$routes->post('/inventori/delete/(:num)', 'Inventori::delete/$1');

// ===== Manajemen Job Order (Produksi) =====
$routes->get('/job-order', 'JobOrder::index');
$routes->post('/job-order/simpan', 'JobOrder::simpan');
$routes->get('/job-order/edit/(:num)', 'JobOrder::edit/$1');
$routes->post('/job-order/update', 'JobOrder::update');
$routes->post('/job-order/delete/(:num)', 'JobOrder::delete/$1');

// ===== Manajemen Pengiriman =====
$routes->get('/pengiriman', 'Pengiriman::index');
$routes->post('/pengiriman/simpan', 'Pengiriman::simpan');
$routes->get('/pengiriman/edit/(:num)', 'Pengiriman::edit/$1');
$routes->post('/pengiriman/update', 'Pengiriman::update');
$routes->post('/pengiriman/delete/(:num)', 'Pengiriman::delete/$1');

// ===== Manajemen User =====
$routes->get('/user', 'UserController::user');
$routes->post('/simpan-user', 'UserController::simpan_user');
$routes->get('/user/edit/(:any)', 'UserController::edit/$1');
$routes->post('/user/update', 'UserController::update');
$routes->post('/user/delete/(:any)', 'UserController::delete/$1');
