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

// API Routes (no language prefix needed)
$routes->group('api', static function ($routes) {
    $routes->get('languages', 'Api\Languages::index');
});

// 404 Override
$routes->set404Override(static function () {
    $locale = service('request')->getLocale();
    return view('errors/404', ['locale' => $locale]);
});
