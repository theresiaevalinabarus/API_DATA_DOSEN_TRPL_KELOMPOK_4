
<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// =====================================
// LOGIN DAN LOGOUT WEB
// =====================================

$routes->get('login', 'Auth::index');
$routes->post('login', 'Auth::login');
$routes->get('logout', 'Auth::logout');

// =====================================
// LUPA PASSWORD ADMIN
// =====================================

$routes->get('forgot-password', 'Auth::forgotPassword');
$routes->post('forgot-password', 'Auth::sendResetLink');

$routes->get('reset-password/(:segment)', 'Auth::resetPassword/$1');
$routes->post('reset-password/(:segment)', 'Auth::updatePassword/$1');

// =====================================
// HALAMAN UTAMA
// =====================================

$routes->get('/', 'Home::index');

$routes->get('dashboard', 'Dashboard::index', [
    'filter' => 'auth'
]);

// =====================================
// API EXPLORER
// =====================================

$routes->get('api-explorer', 'Api\ApiExplorer::index', [
    'filter' => 'auth'
]);

$routes->post('api-explorer/send', 'Api\ApiExplorer::send', [
    'filter' => 'auth'
]);

// =====================================
// HALAMAN WEB DATA DOSEN
// =====================================

$routes->get('dosen', 'DosenWeb::index', [
    'filter' => 'auth'
]);

$routes->get('dosen/create', 'DosenWeb::create', [
    'filter' => 'auth'
]);

$routes->get('dosen/tambah', 'DosenWeb::create', [
    'filter' => 'auth'
]);

$routes->post('dosen/store', 'DosenWeb::store', [
    'filter' => 'auth'
]);

$routes->post('dosen/simpan', 'DosenWeb::store', [
    'filter' => 'auth'
]);

$routes->get('dosen/edit/(:num)', 'DosenWeb::edit/$1', [
    'filter' => 'auth'
]);

$routes->post('dosen/update/(:num)', 'DosenWeb::update/$1', [
    'filter' => 'auth'
]);

$routes->post('dosen/delete/(:num)', 'DosenWeb::delete/$1', [
    'filter' => 'auth'
]);

$routes->post('dosen/hapus/(:num)', 'DosenWeb::delete/$1', [
    'filter' => 'auth'
]);

$routes->get('dosen/(:num)', 'DosenWeb::detail/$1', [
    'filter' => 'auth'
]);

// =====================================
// INTEGRASI WEB
// =====================================

$routes->get('integrasi', 'Integrasi::index', [
    'filter' => 'auth'
]);

$routes->get('integrasi/refresh', 'Integrasi::refresh', [
    'filter' => 'auth'
]);

// =====================================
// DIREKTORI DOSEN PUBLIK
// =====================================

$routes->get('direktori-dosen', 'DosenWeb::publik');

// =====================================
// API UTAMA
// =====================================

$routes->group('api', [
    'namespace' => 'App\Controllers\Api'
], static function ($routes) {

    // ---------------------------------
    // AUTHENTICATION
    // ---------------------------------

    // Login tidak membutuhkan Bearer Token.
    $routes->post('auth/login', 'AuthApi::login', [
        'filter' => 'rateLimit:5,60'
    ]);

    // Verifikasi membutuhkan Bearer Token.
    $routes->get('auth/verify', 'AuthApi::verify', [
        'filter' => 'apiToken'
    ]);

    // ---------------------------------
    // CORS PREFLIGHT
    // ---------------------------------

    $routes->options('dosen', static function () {
        return service('response')->setStatusCode(204);
    });

    $routes->options('dosen/(:any)', static function () {
        return service('response')->setStatusCode(204);
    });

    $routes->options('auth/(:any)', static function () {
        return service('response')->setStatusCode(204);
    });

    // ---------------------------------
    // CEK KONEKSI
    // ---------------------------------

    $routes->get('cek-koneksi', 'Dosen::cekKoneksi', [
        'filter' => 'apiToken'
    ]);

    // ---------------------------------
    // DATA DOSEN
    // ---------------------------------

    $routes->get('dosen/search', 'Dosen::search', [
        'filter' => 'apiToken'
    ]);

    $routes->get('dosen/filter', 'Dosen::filter', [
        'filter' => 'apiToken'
    ]);

    $routes->get('dosen', 'Dosen::index', [
        'filter' => 'apiToken'
    ]);

    $routes->get('dosen/(:num)', 'Dosen::show/$1', [
        'filter' => 'apiToken'
    ]);

    $routes->post('dosen', 'Dosen::store', [
        'filter' => 'apiToken'
    ]);

    $routes->put('dosen/(:num)', 'Dosen::update/$1', [
        'filter' => 'apiToken'
    ]);

    $routes->patch('dosen/(:num)', 'Dosen::update/$1', [
        'filter' => 'apiToken'
    ]);

    $routes->delete('dosen/(:num)', 'Dosen::delete/$1', [
        'filter' => 'apiToken'
    ]);

    // ---------------------------------
    // API INTEGRASI KELOMPOK 4
    // ---------------------------------

    $routes->get('integrasi', 'IntegrasiApi::index', [
        'filter' => 'apiToken'
    ]);

    $routes->get('integrasi/dosen/(:num)', 'IntegrasiApi::show/$1', [
        'filter' => 'apiToken'
    ]);

    $routes->get('integrasi/cek-jadwal', 'IntegrasiApi::cekJadwal', [
        'filter' => 'apiToken'
    ]);
});

// =====================================
// API VERSION 1
// =====================================

$routes->group('api/v1', [
    'namespace' => 'App\Controllers\Api'
], static function ($routes) {

    // ---------------------------------
    // AUTHENTICATION
    // ---------------------------------

    $routes->post('auth/login', 'AuthApi::login', [
        'filter' => 'rateLimit:5,60'
    ]);

    $routes->get('auth/verify', 'AuthApi::verify', [
        'filter' => 'apiToken'
    ]);

    // ---------------------------------
    // CORS PREFLIGHT
    // ---------------------------------

    $routes->options('dosen', static function () {
        return service('response')->setStatusCode(204);
    });

    $routes->options('dosen/(:any)', static function () {
        return service('response')->setStatusCode(204);
    });

    // ---------------------------------
    // CEK KONEKSI
    // ---------------------------------

    $routes->get('cek-koneksi', 'Dosen::cekKoneksi', [
        'filter' => 'apiToken'
    ]);

    // ---------------------------------
    // DATA DOSEN
    // ---------------------------------

    $routes->get('dosen/search', 'Dosen::search', [
        'filter' => 'apiToken'
    ]);

    $routes->get('dosen/filter', 'Dosen::filter', [
        'filter' => 'apiToken'
    ]);

    $routes->get('dosen', 'Dosen::index', [
        'filter' => 'apiToken'
    ]);

    $routes->get('dosen/(:num)', 'Dosen::show/$1', [
        'filter' => 'apiToken'
    ]);

    $routes->post('dosen', 'Dosen::store', [
        'filter' => 'apiToken'
    ]);

    $routes->put('dosen/(:num)', 'Dosen::update/$1', [
        'filter' => 'apiToken'
    ]);

    $routes->patch('dosen/(:num)', 'Dosen::update/$1', [
        'filter' => 'apiToken'
    ]);

    $routes->delete('dosen/(:num)', 'Dosen::delete/$1', [
        'filter' => 'apiToken'
    ]);

    // ---------------------------------
    // INTEGRASI
    // ---------------------------------

    $routes->get('integrasi', 'IntegrasiApi::index', [
        'filter' => 'apiToken'
    ]);

    $routes->get('integrasi/dosen/(:num)', 'IntegrasiApi::show/$1', [
        'filter' => 'apiToken'
    ]);

    $routes->get('integrasi/cek-jadwal', 'IntegrasiApi::cekJadwal', [
        'filter' => 'apiToken'
    ]);
});