<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('about', 'Home::about');
$routes->get('services', 'Home::services');
$routes->get('portfolio', 'Home::portfolio');
$routes->get('contact', 'Home::contact');

// Auth routes
$routes->get('login', 'Auth::index');
$routes->post('auth/login', 'Auth::login');
$routes->get('logout', 'Auth::logout');
$routes->get('admin/logout', 'Auth::logout');

// Admin routes group - EXACT ROUTES FOR NO 404s
$routes->group('admin', ['namespace' => 'App\Controllers\Admin'], function ($routes) {
    $routes->get('/', 'Dashboard::index');

    // Services
    $routes->get('services', 'Services::index');
    $routes->get('services/create', 'Services::create');
    $routes->post('services/store', 'Services::store');
    $routes->get('services/(:num)/edit', 'Services::edit/$1');
    $routes->post('services/update/(:num)', 'Services::update/$1');
    $routes->get('services/delete/(:num)', 'Services::delete/$1');

    // Gallery
    $routes->get('gallery', 'Gallery::index');
    $routes->get('gallery/create', 'Gallery::create');
    $routes->post('gallery/store', 'Gallery::store');
    $routes->get('gallery/(:num)/edit', 'Gallery::edit/$1');
    $routes->post('gallery/update/(:num)', 'Gallery::update/$1');
    $routes->get('gallery/delete/(:num)', 'Gallery::delete/$1');

    // Users
    $routes->get('users', 'Users::index');
    $routes->get('users/create', 'Users::create');
    $routes->post('users/store', 'Users::store');
    $routes->get('users/(:num)/edit', 'Users::edit/$1');
    $routes->post('users/update/(:num)', 'Users::update/$1');
    $routes->get('users/delete/(:num)', 'Users::delete/$1');

    // Profile
    $routes->get('profile', 'Profile::index');
    $routes->post('profile/update', 'Profile::update');
});
