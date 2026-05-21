<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ===== AUTH ROUTES (tidak butuh login) =====
$routes->get('/login',        'Auth::login');
$routes->post('/login',       'Auth::doLogin');
$routes->get('/logout',       'Auth::logout');

// ===== SSO ROUTES (tidak butuh login) =====
$routes->get('/auth/sso',      'SSOController::redirectToSSO');
$routes->get('/auth/sso/callback', 'SSOController::redirectToSSO');
$routes->get('/auth/sso/logout',    'SSOController::logout');

// ===== KALENDER ROUTES (butuh login - via Filters.php) =====
$routes->get('/',                          'Kalender::index');
$routes->get('/kalender',                  'Kalender::index');
$routes->get('/kalender/events',           'Kalender::getEvents');
$routes->get('/kalender/check',            'Kalender::checkAvailability');
$routes->post('/kalender/store',           'Kalender::store');
$routes->delete('/kalender/delete/(:num)', 'Kalender::delete/$1');
$routes->get('/kalender/statistik',        'Kalender::getStatistik');

// ===== DAFTAR ROUTES (butuh login) =====
$routes->get('/daftar/rapat',      'Kalender::daftarRapat');
$routes->get('/daftar/perjalanan', 'Kalender::daftarPerjalanan');
$routes->get('/ketersediaan',      'Kalender::ketersediaan');

// ===== ZOOM REQUEST ROUTES (butuh login) =====
$routes->get('/zoom-requests',              'ZoomRequest::listAll');
$routes->get('/zoom-requests/create',       'ZoomRequest::index');
$routes->post('/zoom-requests',             'ZoomRequest::submit');
$routes->get('/zoom-requests/(:num)',       'ZoomRequest::detailPublic/$1');
$routes->get('/zoom-requests/(:num)/edit',  'ZoomRequest::edit/$1');
$routes->post('/zoom-requests/(:num)',      'ZoomRequest::update/$1');

// ===== USER MANAGEMENT ROUTES (admin only) =====
$routes->get('/user-management',              'UserManagement::index');
$routes->get('/user-management/create',      'UserManagement::create');
$routes->post('/user-management',            'UserManagement::store');
$routes->get('/user-management/edit/(:num)', 'UserManagement::edit/$1');
$routes->post('/user-management/update/(:num)', 'UserManagement::update/$1');
$routes->get('/user-management/delete/(:num)', 'UserManagement::delete/$1');
