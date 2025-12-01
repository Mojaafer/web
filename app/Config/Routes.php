<?php

namespace Config;

use CodeIgniter\Router\RouteCollection;

/**
 * Routes Configuration
 *
 * @var RouteCollection $routes
 */

// Default redirect to English
$routes->get('/', 'Home::redirect');

// Language-prefixed routes
$routes->group('{locale}', ['filter' => 'language'], static function ($routes) {
    // Home
    $routes->get('/', 'Home::index');

    // Static Pages
    $routes->get('about', 'Pages::about');
    $routes->get('services', 'Pages::services');

    // Contact
    $routes->get('contact', 'Contact::index');
    $routes->post('contact/submit', 'Contact::submit');

    // Dynamic Pages (catch-all for custom pages)
    $routes->get('page/(:segment)', 'Pages::show/$1');
});

// ============================================
// Admin Routes
// ============================================

// Admin Auth (no filter needed)
$routes->get('admin/login', 'Admin\Auth::login');
$routes->post('admin/login', 'Admin\Auth::attemptLogin');
$routes->get('admin/logout', 'Admin\Auth::logout');

// Admin Protected Routes
$routes->group('admin', ['filter' => 'adminAuth'], static function ($routes) {
    // Dashboard
    $routes->get('/', 'Admin\Dashboard::index');
    $routes->get('dashboard', 'Admin\Dashboard::index');

    // Pages Management
    $routes->get('pages', 'Admin\Pages::index');
    $routes->get('pages/create', 'Admin\Pages::create');
    $routes->post('pages/store', 'Admin\Pages::store');
    $routes->get('pages/edit/(:num)', 'Admin\Pages::edit/$1');
    $routes->post('pages/update/(:num)', 'Admin\Pages::update/$1');
    $routes->post('pages/delete/(:num)', 'Admin\Pages::delete/$1');

    // Settings Management
    $routes->get('settings', 'Admin\Settings::index');
    $routes->post('settings/update', 'Admin\Settings::update');

    // Contact Messages
    $routes->get('contacts', 'Admin\Contacts::index');
    $routes->get('contacts/view/(:num)', 'Admin\Contacts::view/$1');
    $routes->post('contacts/delete/(:num)', 'Admin\Contacts::delete/$1');
    $routes->post('contacts/mark-read/(:num)', 'Admin\Contacts::markRead/$1');

    // Media Manager
    $routes->get('media', 'Admin\Media::index');
    $routes->post('media/upload', 'Admin\Media::upload');
    $routes->post('media/delete/(:num)', 'Admin\Media::delete/$1');
    $routes->get('media/browse', 'Admin\Media::browse');

    // Users Management
    $routes->get('users', 'Admin\Users::index');
    $routes->get('users/create', 'Admin\Users::create');
    $routes->post('users/store', 'Admin\Users::store');
    $routes->get('users/edit/(:num)', 'Admin\Users::edit/$1');
    $routes->post('users/update/(:num)', 'Admin\Users::update/$1');
    $routes->post('users/delete/(:num)', 'Admin\Users::delete/$1');

    // Profile
    $routes->get('profile', 'Admin\Profile::index');
    $routes->post('profile/update', 'Admin\Profile::update');
    $routes->post('profile/password', 'Admin\Profile::changePassword');
});

// API Routes (no language prefix needed)
$routes->group('api', static function ($routes) {
    $routes->get('languages', 'Api\Languages::index');
});

// 404 Override
$routes->set404Override(static function () {
    $locale = service('request')->getLocale();
    return view('errors/404', ['locale' => $locale]);
});
