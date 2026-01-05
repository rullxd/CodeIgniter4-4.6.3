<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/user', 'UserController::user');
$routes->post('/simpan-user', 'UserController::simpan_user');
$routes->get('/user/edit/(:any)', 'UserController::edit/$1');
$routes->post('/user/update', 'UserController::update');
$routes->get('/user/delete/(:any)', 'UserController::delete/$1');
