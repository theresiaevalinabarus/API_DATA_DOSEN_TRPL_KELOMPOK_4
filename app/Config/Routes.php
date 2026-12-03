<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// =====================================
// LOGIN DAN LOGOUT
// =====================================

$routes->get('login', 'Auth::index');
$routes->post('login', 'Auth::login');
$routes->get('logout', 'Auth::logout');

// =====================================
// LUPA PASSWORD ADMIN
// =====================================

$routes->get('forgot-password', 'Auth::forgotPassword');
$routes->post('forgot-password', 'Auth::sendResetLink');

// RESET PASSWORD ADMIN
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
// Controller: app/Controllers/Api/ApiExplorer.php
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

// Menampilkan daftar dosen
$routes->get('dosen', 'DosenWeb::index', [
    'filter' => 'auth'
]);

// Menampilkan detail dosen
$routes->get('dosen/(:num)', 'DosenWeb::detail/$1', [
    'filter' => 'auth'
]);

// Form tambah dosen
$routes->get('dosen/create', 'DosenWeb::create', [
    'filter' => 'auth'
]);

// Menyimpan dosen baru
$routes->post('dosen/store', 'DosenWeb::store', [
    'filter' => 'auth'
]);

// Form edit dosen
$routes->get('dosen/edit/(:num)', 'DosenWeb::edit/$1', [
    'filter' => 'auth'
]);

// Memperbarui dosen
$routes->post('dosen/update/(:num)', 'DosenWeb::update/$1', [
    'filter' => 'auth'
]);

// Menghapus dosen
$routes->post('dosen/delete/(:num)', 'DosenWeb::delete/$1', [
    'filter' => 'auth'
]);

// Form tambah dosen (alamat lama yang masih digunakan tombol)
$routes->get('dosen/tambah', 'DosenWeb::create', [
    'filter' => 'auth'
]);

// Menyimpan dosen (alamat lama dari form)
$routes->post('dosen/simpan', 'DosenWeb::store', [
    'filter' => 'auth'
]);

// =====================================
// HALAMAN WEB INTEGRASI
// =====================================
$routes->get(
    'integrasi/refresh',
    'Integrasi::refresh',
    ['filter' => 'auth']
);
$routes->get('integrasi', 'Integrasi::index', [
    'filter' => 'auth'
]);

// Menghapus dosen (alamat lama dari tombol hapus)
$routes->post('dosen/hapus/(:num)', 'DosenWeb::delete/$1', [
    'filter' => 'auth'
]);

// Direktori Dosen (akses publik tanpa login)
$routes->get('direktori-dosen', 'DosenWeb::publik');

// =====================================
// API DATA DOSEN DAN INTEGRASI
// =====================================

$routes->group('api', [
    'namespace' => 'App\Controllers\Api'
], function ($routes) {

    // =================================
    // API AUTHENTICATION
    // =================================

    // Login untuk mendapatkan Bearer Token
    $routes->post('auth/login', 'AuthApi::login', [
        'filter' => 'rateLimit:5,60'
    ]);

    // Verifikasi Bearer Token
    $routes->get('auth/verify', 'AuthApi::verify', [
        'filter' => 'apiToken'
    ]);

    // =================================
    // CORS PREFLIGHT
    // =================================

    // OPTIONS tidak membutuhkan token
    $routes->options('dosen', static function () {
        return service('response')->setStatusCode(204);
    });

    $routes->options('dosen/(:any)', static function () {
        return service('response')->setStatusCode(204);
    });

    // =================================
    // API DATA DOSEN
    // SEMUA WAJIB BEARER TOKEN
    // =================================

    // GET
    $routes->get('cek-koneksi', 'Dosen::cekKoneksi', [
        'filter' => 'apiToken'
    ]);

    $routes->get('dosen/search', 'Dosen::search', [
        'filter' => 'apiToken'
    ]);

    $routes->get('dosen/filter', 'Dosen::filter', [
        'filter' => 'apiToken'
    ]);

    $routes->get('dosen', 'Dosen::index', [
        'filter' => 'apiToken'
    ]);

    $routes->get('dosen/(:segment)', 'Dosen::show/$1', [
        'filter' => 'apiToken'
    ]);

    // POST
    $routes->post('dosen', 'Dosen::store', [
        'filter' => 'apiToken'
    ]);

    // PUT
    $routes->put('dosen/(:num)', 'Dosen::update/$1', [
        'filter' => 'apiToken'
    ]);

    // PATCH
    $routes->patch('dosen/(:num)', 'Dosen::update/$1', [
        'filter' => 'apiToken'
    ]);

    // DELETE
    $routes->delete('dosen/(:num)', 'Dosen::delete/$1', [
        'filter' => 'apiToken'
    ]);

    // =================================
    // API INTEGRASI KELOMPOK 4
    // SEMUA WAJIB BEARER TOKEN
    // =================================

    // GET semua data dosen dan mata kuliah
    $routes->get('integrasi', 'IntegrasiApi::index', [
        'filter' => 'apiToken'
    ]);

    // GET detail integrasi berdasarkan ID dosen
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
], function ($routes) {

    // =================================
    // AUTHENTICATION
    // =================================

    // Login untuk mendapatkan Bearer Token
    $routes->post('auth/login', 'AuthApi::login', [
        'filter' => 'rateLimit:5,60'
    ]);

    // Verifikasi Bearer Token
    $routes->get('auth/verify', 'AuthApi::verify', [
        'filter' => 'apiToken'
    ]);

    // =================================
    // GET DOSEN
    // SEMUA WAJIB BEARER TOKEN
    // =================================

    $routes->get('cek-koneksi', 'Dosen::cekKoneksi', [
        'filter' => 'apiToken'
    ]);

    $routes->get('dosen/search', 'Dosen::search', [
        'filter' => 'apiToken'
    ]);

    $routes->get('dosen/filter', 'Dosen::filter', [
        'filter' => 'apiToken'
    ]);

    $routes->get('dosen', 'Dosen::index', [
        'filter' => 'apiToken'
    ]);

    $routes->get('dosen/(:segment)', 'Dosen::show/$1', [
        'filter' => 'apiToken'
    ]);

    // =================================
    // POST DOSEN
    // =================================

    $routes->post('dosen', 'Dosen::store', [
        'filter' => 'apiToken'
    ]);

    // =================================
    // PUT DOSEN
    // =================================

    $routes->put('dosen/(:num)', 'Dosen::update/$1', [
        'filter' => 'apiToken'
    ]);

    // =================================
    // PATCH DOSEN
    // =================================

    $routes->patch('dosen/(:num)', 'Dosen::update/$1', [
        'filter' => 'apiToken'
    ]);

    // =================================
    // DELETE DOSEN
    // =================================

    $routes->delete('dosen/(:num)', 'Dosen::delete/$1', [
        'filter' => 'apiToken'
    ]);

    // =================================
    // INTEGRASI
    // SEMUA WAJIB BEARER TOKEN
    // =================================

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
