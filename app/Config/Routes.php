<?php namespace Config;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();

// Load the system's routing file first, so that the app and ENVIRONMENT
// can override as needed.
if (file_exists(SYSTEMPATH . 'Config/Routes.php'))
{
	require SYSTEMPATH . 'Config/Routes.php';
}

/**
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(true);

/**
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

// We get a performance increase by specifying the default
// route since we don't have to scan directories.
$routes->get('/home', 'Home::index');
$routes->get('/informasi/(:num)', 'Informasi::index/$1');
//
$routes->get('/keuanganperkara', 'KeuanganPerkara::index');
$routes->post('/keuanganperkara/importExcel', 'KeuanganPerkara::importExcel');
//
$routes->get('/realisasianggaran', 'RealisasiAnggaran::index');
$routes->post('/realisasianggaran/show', 'RealisasiAnggaran::show');
$routes->post('/realisasianggaran/edit/(:num)', 'RealisasiAnggaran::edit/$1');
$routes->post('/realisasianggaran/store', 'RealisasiAnggaran::store');
$routes->post('/realisasianggaran/update', 'RealisasiAnggaran::update');
$routes->post('/realisasianggaran/destroy', 'RealisasiAnggaran::destroy');
$routes->get('/realisasianggaran/detail/(:num)', 'RealisasiAnggaran::detail/$1');
$routes->post('/realisasianggaran/delete/(:num)', 'RealisasiAnggaran::delete/$1');
$routes->post('/realisasianggaran/importExcel/(:num)', 'RealisasiAnggaran::importExcel/$1');
//
$routes->get('/realisasipnbp', 'RealisasiPnbp::index');
$routes->post('/realisasipnbp/show', 'RealisasiPnbp::show');
$routes->post('/realisasipnbp/edit/(:num)', 'RealisasiPnbp::edit/$1');
$routes->post('/realisasipnbp/store', 'RealisasiPnbp::store');
$routes->post('/realisasipnbp/update', 'RealisasiPnbp::update');
$routes->post('/realisasipnbp/destroy', 'RealisasiPnbp::destroy');
$routes->get('/realisasipnbp/detail/(:num)', 'RealisasiPnbp::detail/$1');
$routes->post('/realisasipnbp/delete/(:num)', 'RealisasiPnbp::delete/$1');
$routes->post('/realisasipnbp/importExcel/(:num)', 'RealisasiPnbp::importExcel/$1');
//
$routes->get('/asetinventaris', 'AsetInventaris::index');
$routes->post('/asetinventaris/show', 'AsetInventaris::show');
$routes->post('/asetinventaris/edit/(:num)', 'AsetInventaris::edit/$1');
$routes->post('/asetinventaris/store', 'AsetInventaris::store');
$routes->post('/asetinventaris/update', 'AsetInventaris::update');
$routes->post('/asetinventaris/destroy', 'AsetInventaris::destroy');
//
$routes->get('/pangkatgol', 'PangkatGol::index');
$routes->post('/pangkatgol/save', 'PangkatGol::save');
$routes->post('/pangkatgol/update', 'PangkatGol::update');
$routes->get('/pangkatgol/delete/(:num)', 'PangkatGol::delete/$1');
//
$routes->get('/informasipublik', 'InformasiPublik::index');
$routes->post('/informasipublik/show', 'InformasiPublik::show');
$routes->post('/informasipublik/edit/(:num)', 'InformasiPublik::edit/$1');
$routes->post('/informasipublik/store', 'InformasiPublik::store');
$routes->post('/informasipublik/update', 'InformasiPublik::update');
$routes->post('/informasipublik/destroy', 'InformasiPublik::destroy');
$routes->get('/informasipublik/detail/(:num)', 'InformasiPublik::detail/$1');
$routes->post('/informasipublik/delete/(:num)', 'InformasiPublik::delete/$1');
$routes->post('/informasipublik/tambah', 'InformasiPublik::tambah');
$routes->post('/informasipublik/ubah', 'InformasiPublik::ubah');
$routes->post('/informasipublik/hapus/(:num)', 'InformasiPublik::hapus/$1');
//
$routes->get('/biayaperkara', 'BiayaPerkara::index');
$routes->post('/biayaperkara/show', 'BiayaPerkara::show');
$routes->post('/biayaperkara/edit/(:num)', 'BiayaPerkara::edit/$1');
$routes->post('/biayaperkara/store', 'BiayaPerkara::store');
$routes->post('/biayaperkara/update', 'BiayaPerkara::update');
$routes->post('/biayaperkara/destroy', 'BiayaPerkara::destroy');
$routes->get('/biayaperkara/detail/(:num)', 'BiayaPerkara::detail/$1');
$routes->post('/biayaperkara/delete/(:num)', 'BiayaPerkara::delete/$1');
$routes->post('/biayaperkara/tambah', 'BiayaPerkara::tambah');
$routes->post('/biayaperkara/ubah', 'BiayaPerkara::ubah');
$routes->post('/biayaperkara/hapus/(:num)', 'BiayaPerkara::hapus/$1');
//
$routes->get('/listapi', 'ListApi::index');
$routes->resource('api');
/**
 * --------------------------------------------------------------------
 * Additional Routing
 * --------------------------------------------------------------------
 *
 * There will often be times that you need additional routing and you
 * need it to be able to override any defaults in this file. Environment
 * based routes is one such time. require() additional route files here
 * to make that happen.
 *
 * You will have access to the $routes object within that file without
 * needing to reload it.
 */
if (file_exists(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php'))
{
	require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}
