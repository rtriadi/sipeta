<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// -------------------------------------------------------------------------
// Public Guest Transparency Portal & Embeddable Widget
// -------------------------------------------------------------------------
$routes->get('/', 'Home::index');
$routes->get('home', 'Home::index');
$routes->get('home/cariData', 'Home::cariData');
$routes->get('home/getRating', 'Home::getRating');
$routes->get('home/years/(:segment)', 'Home::availableYears/$1');
$routes->post('home/submit_rating', 'Home::submit_rating');

$routes->get('informasi', 'Informasi::index');
$routes->get('informasi/(:segment)', 'Informasi::index/$1');
$routes->get('informasi/cariData', 'Home::cariData');
$routes->get('informasi/getRating', 'Home::getRating');
$routes->post('informasi/submit_rating', 'Home::submit_rating');

// API Documentation UI
$routes->get('listapi', 'ListApi::index');
$routes->get('api/docs', 'ListApi::index');

// -------------------------------------------------------------------------
// Authentication (Web)
// -------------------------------------------------------------------------
$routes->get('auth', 'Auth::index');
$routes->post('auth/cek_login', 'Auth::cek_login');
$routes->post('auth/logout', 'Auth::logout', ['filter' => 'auth']);

// -------------------------------------------------------------------------
// Authenticated Monitoring (Admin & Monitor Roles)
// -------------------------------------------------------------------------
$routes->group('monitoring', ['filter' => ['auth', 'role:admin,monitor']], static function (RouteCollection $routes): void {
    $routes->get('/', 'Monitoring::index');
    $routes->get('cariData', 'Monitoring::cariData');
    $routes->get('cariData/(:num)', 'Monitoring::cariData/$1');
});

// -------------------------------------------------------------------------
// Authenticated Admin Panel (Server-Side RBAC: Admin Only, Explicit Verbs)
// -------------------------------------------------------------------------
$routes->group('', ['filter' => ['auth', 'role:admin']], static function (RouteCollection $routes): void {
    // Master Data: Pengguna, Jabatan, Pangkat/Golongan, Rating
    $routes->get('pengguna', 'Pengguna::index');
    $routes->get('pengguna/create', 'Pengguna::create');
    $routes->post('pengguna/store', 'Pengguna::store');
    $routes->get('pengguna/edit/(:num)', 'Pengguna::edit/$1');
    $routes->post('pengguna/update', 'Pengguna::update');
    $routes->post('pengguna/destroy/(:num)', 'Pengguna::destroy/$1');

    $routes->get('jabatan', 'Jabatan::index');
    $routes->post('jabatan/save', 'Jabatan::save');
    $routes->post('jabatan/update', 'Jabatan::update');
    $routes->post('jabatan/delete/(:num)', 'Jabatan::delete/$1');

    $routes->get('pangkatgol', 'PangkatGol::index');
    $routes->post('pangkatgol/save', 'PangkatGol::save');
    $routes->post('pangkatgol/update', 'PangkatGol::update');
    $routes->post('pangkatgol/delete/(:num)', 'PangkatGol::delete/$1');

    $routes->get('rating', 'Rating::index');
    $routes->post('rating/update', 'Rating::update');
    $routes->post('rating/delete/(:num)', 'Rating::delete/$1');

    // Partner API Keys Management (Admin Only, POST-only mutations)
    $routes->get('apikeys', 'ApiKeys::index');
    $routes->post('apikeys/store', 'ApiKeys::store');
    $routes->post('apikeys/update', 'ApiKeys::update');
    $routes->post('apikeys/toggle/(:num)', 'ApiKeys::toggle/$1');
    $routes->post('apikeys/rotate/(:num)', 'ApiKeys::rotate/$1');
    $routes->post('apikeys/delete/(:num)', 'ApiKeys::delete/$1');

    // Database Backup (Admin Only, POST-only CSRF-protected MySQL Dump Download)
    $routes->get('backup', 'Backup::index');
    $routes->post('backup/download', 'Backup::download');

    // Legacy aliases -> canonical routes
    $routes->get('permohonaninformasi', 'PermohonanInformasi::index');
    $routes->get('keuanganperkara', 'KeuanganPerkara::index');

    // Unified 2-Step Yearly Document Reports (All 15 Transparency Reports)
    // Step 1: Create Year -> Step 2: Add Document Name + Google Drive/HTTPS Link
    $unifiedReportModules = [
        'dipa'              => 'Dipa',
        'rkakl'             => 'Rkakl',
        'neraca'            => 'Neraca',
        'calk'              => 'Calk',
        'realisasianggaran' => 'RealisasiAnggaran',
        'realisasipnbp'     => 'RealisasiPnbp',
        'keuangan'          => 'Keuangan',
        'biayaperkara'      => 'BiayaPerkara',
        'informasipublik'   => 'InformasiPublik',
        'pengaduan'         => 'Pengaduan',
        'tahunan'           => 'Tahunan',
        'lkjip'             => 'Lkjip',
        'asetinventaris'    => 'AsetInventaris',
        'lhkpn'             => 'Lhkpn',
        'lhkasn'            => 'Lhkasn',
    ];
    foreach ($unifiedReportModules as $prefix => $ctrl) {
        $routes->get($prefix, "{$ctrl}::index");
        $routes->get("{$prefix}/show", "{$ctrl}::show");
        $routes->post("{$prefix}/show", "{$ctrl}::show");
        $routes->post("{$prefix}/store", "{$ctrl}::store");
        $routes->get("{$prefix}/edit", "{$ctrl}::edit");
        $routes->post("{$prefix}/edit", "{$ctrl}::edit");
        $routes->post("{$prefix}/update", "{$ctrl}::update");
        $routes->post("{$prefix}/destroy", "{$ctrl}::destroy");
        $routes->get("{$prefix}/detail/(:num)", "{$ctrl}::detail/$1");
        $routes->post("{$prefix}/tambah", "{$ctrl}::tambah");
        $routes->post("{$prefix}/ubah", "{$ctrl}::ubah");
        $routes->post("{$prefix}/hapus/(:num)", "{$ctrl}::hapus/$1");
    }
});

// -------------------------------------------------------------------------
// Backward-Compatible Legacy API Adapter (GET ONLY + Deprecation Headers)
// -------------------------------------------------------------------------
$routes->get('api', 'Api::index');

// -------------------------------------------------------------------------
// REST API v1 (/api/v1/*)
// -------------------------------------------------------------------------
$routes->group('api/v1', ['namespace' => 'App\Controllers\Api\V1'], static function (RouteCollection $routes): void {
    // OpenAPI Specification
    $routes->get('openapi.yaml', 'DocsController::specYaml');
    $routes->get('openapi', 'DocsController::specYaml');

    // Authentication (Token Issuance & Lifecycle)
    $routes->post('auth/login', 'AuthController::login');
    $routes->get('auth/me', 'AuthController::me', ['filter' => 'api_auth']);
    $routes->post('auth/logout', 'AuthController::logout', ['filter' => 'api_auth']);

    // Ratings (Public summary & submission; Admin moderation)
    $routes->get('ratings/summary', 'RatingsController::summary');
    $routes->post('ratings', 'RatingsController::create');
    $routes->get('ratings', 'RatingsController::index', ['filter' => 'api_auth:admin']);
    $routes->delete('ratings/(:num)', 'RatingsController::delete/$1', ['filter' => 'api_auth:admin']);

    // Monitoring (Monitor + Admin)
    $routes->get('monitoring/completeness', 'MonitoringController::completeness', ['filter' => 'api_auth:admin,monitor']);

    // Admin Users & Master Lookups
    $routes->get('users', 'UsersController::index', ['filter' => 'api_auth:admin']);
    $routes->get('users/(:num)', 'UsersController::show/$1', ['filter' => 'api_auth:admin']);
    $routes->delete('users/(:num)', 'UsersController::delete/$1', ['filter' => 'api_auth:admin']);
    $routes->get('jabatan', 'UsersController::jabatan', ['filter' => 'api_auth:admin']);
    $routes->get('pangkat-gol', 'UsersController::pangkatGol', ['filter' => 'api_auth:admin']);

    // Admin Partner API Keys CRUD
    $routes->get('api-keys', 'ApiKeysController::index', ['filter' => 'api_auth:admin']);
    $routes->post('api-keys', 'ApiKeysController::create', ['filter' => 'api_auth:admin']);
    $routes->patch('api-keys/(:num)', 'ApiKeysController::update/$1', ['filter' => 'api_auth:admin']);
    $routes->put('api-keys/(:num)', 'ApiKeysController::update/$1', ['filter' => 'api_auth:admin']);
    $routes->post('api-keys/(:num)/rotate', 'ApiKeysController::rotate/$1', ['filter' => 'api_auth:admin']);
    $routes->delete('api-keys/(:num)', 'ApiKeysController::delete/$1', ['filter' => 'api_auth:admin']);

    // Discovery Catalog
    $routes->get('reports', 'ReportsController::catalog');

    // All 15 RESTful Transparency Report Resources (Unified Year -> Document Links)
    $slugs = [
        'dipa', 'rkakl', 'neraca', 'calk', 'realisasi-anggaran', 'realisasi-pnbp', 'keuangan',
        'biaya-perkara', 'informasi-publik', 'pengaduan',
        'tahunan', 'lkjip', 'aset-inventaris', 'lhkpn', 'lhkasn',
    ];

    // Backward-compatible read aliases for keuangan-perkara -> biaya-perkara
    $routes->get('keuangan-perkara', 'ReportsController::index/biaya-perkara');
    $routes->get('keuangan-perkara/(:num)', 'ReportsController::show/biaya-perkara/$1');
    $routes->get('keuangan-perkara/(:num)/details', 'ReportsController::listDetails/biaya-perkara/$1');

    foreach ($slugs as $slug) {
        // Public Read Endpoints
        $routes->get($slug, "ReportsController::index/{$slug}");
        $routes->get("{$slug}/(:num)", "ReportsController::show/{$slug}/$1");
        $routes->get("{$slug}/(:num)/details", "ReportsController::listDetails/{$slug}/$1");

        // Admin Write Endpoints
        $routes->post($slug, "ReportsController::create/{$slug}", ['filter' => 'api_auth:admin']);
        $routes->put("{$slug}/(:num)", "ReportsController::update/{$slug}/$1", ['filter' => 'api_auth:admin']);
        $routes->patch("{$slug}/(:num)", "ReportsController::update/{$slug}/$1", ['filter' => 'api_auth:admin']);
        $routes->delete("{$slug}/(:num)", "ReportsController::delete/{$slug}/$1", ['filter' => 'api_auth:admin']);
        $routes->post("{$slug}/(:num)/details", "ReportsController::createDetail/{$slug}/$1", ['filter' => 'api_auth:admin']);
        $routes->delete("{$slug}/(:num)/details/(:num)", "ReportsController::deleteDetail/{$slug}/$1/$2", ['filter' => 'api_auth:admin']);
    }
});
