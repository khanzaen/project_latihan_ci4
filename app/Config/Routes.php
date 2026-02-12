<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// 1. Route /berita ke controller
$routes->get('berita', 'BeritaController::index');

// 2. Route /berita/details/ ke controller
$routes->get('berita/details/(:any)', 'BeritaController::details/$1');

// 3. Route /home ke controller
$routes->get('home', 'Home::index');
// 4. Route untuk user form
$routes->get('user-form', 'UserController::form');
$routes->post('user-store', 'UserController::store');

// 5. Route untuk mahasiswa
$routes->get('mahasiswa', 'MahasiswaController::index');

// 6. Routes untuk categories
$routes->get('categories', 'CategoryController::index');
$routes->get('categories/create', 'CategoryController::create');
$routes->post('categories', 'CategoryController::store');

// 7. Routes untuk articles
$routes->get('articles/create', 'ArticleController::create');
$routes->post('articles/store', 'ArticleController::store');

