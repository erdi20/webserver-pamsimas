<?php

namespace Config;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();

// Load the system's routing file first, so that the app and ENVIRONMENT
// can override as needed.
if (file_exists(SYSTEMPATH . 'Config/Routes.php')) {
    require SYSTEMPATH . 'Config/Routes.php';
}

/*
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Front');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override(function(){return view("hal404");});
$routes->setAutoRoute(false);

/*
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

// We get a performance increase by specifying the default
// route since we don't have to scan directories.

$routes->get('/', 'Sistem::index');
$routes->get('signin', 'Sistem::index');
$routes->get('setpass', 'Sistem::setpass');
$routes->post('login', 'Sistem::Login');
$routes->post('gantipassword', 'Sistem::UpdatePassword');
$routes->get('logout', 'Sistem::Logout');
$routes->get('beranda', 'Dashboard::index');
$routes->post('updateprofil', 'Dashboard::updateprofil_upload');
$routes->post('updateprofil2', 'Dashboard::updateprofil');
$routes->post('hapusfoto', 'Dashboard::hapusfotoprofil');
//------------------------------------------------------------
$routes->get('001', 'Basis::x001');
$routes->get('002', 'Basis::x002');
$routes->get('003', 'Basis::x003');
//------------------------------------------------------------
$routes->get('Si933', 'Si933::index');
$routes->group('Si933', function($routes){
    $routes->get('data', 'Si933::json');
    $routes->post('filter', 'Si933::filter');
    $routes->post('tambah', 'Si933::add');
    $routes->post('edit', 'Si933::update');
    $routes->post('hapus', 'Si933::delete');
});
//------------------------------------------------------------
$routes->get('Me776', 'Me776::index');
$routes->group('Me776', function($routes){
    $routes->get('data', 'Me776::json');
    $routes->post('filter', 'Me776::filter');
    $routes->post('tambah', 'Me776::add');
    $routes->post('edit', 'Me776::update');
    $routes->post('hapus', 'Me776::delete');
});
//------------------------------------------------------------
$routes->get('Le409', 'Le409::index');
$routes->group('Le409', function($routes){
    $routes->get('data', 'Le409::json');
    $routes->post('filter', 'Le409::filter');
    $routes->post('tambah', 'Le409::add');
    $routes->post('edit', 'Le409::update');
    $routes->post('hapus', 'Le409::delete');
});
//------------------------------------------------------------
$routes->get('Fo110', 'Fo110::index');
$routes->group('Fo110', function($routes){
    $routes->get('data', 'Fo110::json');
    $routes->post('filter', 'Fo110::filter');
    $routes->post('tambah', 'Fo110::add');
    $routes->post('edit', 'Fo110::update');
    $routes->post('hapus', 'Fo110::delete');
});
//------------------------------------------------------------
$routes->get('Ka556', 'Ka556::index');
$routes->group('Ka556', function($routes){
    $routes->get('data', 'Ka556::json');
    $routes->post('filter', 'Ka556::filter');
    $routes->post('tambah', 'Ka556::add');
    $routes->post('edit', 'Ka556::update');
    $routes->post('hapus', 'Ka556::delete');
});
//------------------------------------------------------------
$routes->get('Dr699', 'Dr699::index');
$routes->group('Dr699', function($routes){
    $routes->get('data', 'Dr699::json');
    $routes->post('filter', 'Dr699::filter');
    $routes->post('tambah', 'Dr699::add');
    $routes->post('edit', 'Dr699::update');
    $routes->post('hapus', 'Dr699::delete');
});
//------------------------------------------------------------
$routes->get('Ak755', 'Ak755::index');
$routes->group('Ak755', function($routes){
    $routes->get('data', 'Ak755::json');
    $routes->post('filter', 'Ak755::filter');
    $routes->post('tambah', 'Ak755::add');
    $routes->post('edit', 'Ak755::update');
    $routes->post('hapus', 'Ak755::delete');
    $routes->post('reset', 'Ak755::reset');
});

//Data Pelanggan
$routes->get('Pe190', 'Pe190::index');
$routes->group('Pe190', function($routes){
    $routes->get('data', 'Pe190::json');
    $routes->post('filter', 'Pe190::filter');
    $routes->post('filter2', 'Pe190::filter2');
    $routes->post('tambah1', 'Pe190::add1');
    $routes->post('tambah2', 'Pe190::add2');
    $routes->post('update', 'Pe190::update');
    $routes->post('update2', 'Pe190::update2');
    $routes->post('hapus', 'Pe190::delete');
    $routes->post('reset', 'Pe190::reset');
    $routes->post('carinik', 'Pe190::carinik');
    $routes->get('getkab/(:any)', 'Pe190::getkab/$1');
    $routes->get('getkec/(:any)', 'Pe190::getkec/$1');
    $routes->get('getdesa/(:any)', 'Pe190::getdesa/$1');
    $routes->get('getdusun/(:any)', 'Pe190::getdusun/$1');
});

//Data sambungan
$routes->get('/Sa340', 'Sa340::index');
$routes->group('Sa340', function($routes){
    $routes->get('datasambungan', 'Sa340::json');
    $routes->post('tambahSambungan', 'Sa340::add');
    $routes->post('filterSambungan', 'Sa340::filter');
    $routes->post('updateSambungan', 'Sa340::update');
    $routes->post('hapusSambungan', 'Sa340::delete');
});

//Data tarif
$routes->get('Ta231', 'Ta231::index');
$routes->group('Ta231', function($routes){
    $routes->get('datatarif', 'Ta231::json');
    $routes->post('tambahTarif', 'Ta231::add');
    $routes->post('filterTarif', 'Ta231::filter');
    $routes->post('updateTarif', 'Ta231::update');
    $routes->post('hapusTarif', 'Ta231::delete');
});

//Data tagihan
$routes->get('/Tr980', 'Tr980::index');
$routes->group('Tr980', function($routes){
    $routes->get('datatagihan', 'Tr980::json');
    $routes->post('generate', 'Tr980::generate');
    $routes->post('denda', 'Tr980::hitungDenda');
    $routes->post('filterData', 'Tr980::setfilter');
});

//Data baca meter
$routes->get('Ba234', 'Ba234::index');
$routes->group('Ba234', function($routes){
    $routes->get('databacameter', 'Ba234::json');
    $routes->post('tambahbacameter', 'Ba234::add');
    $routes->post('filterbacameter', 'Ba234::filter');
    $routes->post('updatebacameter', 'Ba234::update');
    $routes->post('hapusbacameter', 'Ba234::delete');
    $routes->post('tambahbacameter2', 'Ba234::add2');
});

//Data Config
$routes->get('/Co901', 'Co901::index');
$routes->group('Co901', function($routes){
    $routes->get('dataConfig', 'Co901::json');
    $routes->post('tambahConfig', 'Co901::add');
    $routes->post('filterConfig', 'Co901::filter');
    $routes->post('updateConfig', 'Co901::update');
    $routes->post('hapusConfig', 'Co901::delete');
});

//Data denda
$routes->get('De990', 'De990::index');
$routes->group('De990', function($routes){
    $routes->get('dataDenda', 'De990::json');
    $routes->post('addDenda', 'De990::add');
    $routes->post('filterDenda', 'De990::filter');
    $routes->post('updateDenda', 'De990::update');
    $routes->post('hapusDenda', 'De990::delete');
});

//Data fee admin
$routes->get('Fa210', 'Fa210::index');
$routes->group('Fa210', function($routes){
    $routes->get('datafeeadmin', 'Fa210::json');
    $routes->post('addfeeadmin', 'Fa210::add');
    $routes->post('filterfeeadmin', 'Fa210::filter');
    $routes->post('updatefeeadmin', 'Fa210::update');
    $routes->post('hapusfeeadmin', 'Fa210::delete');
});

//Data jenis tagihan
$routes->get('Jt087', 'Jt087::index');
$routes->group('Jt087', function($routes){
    $routes->get('datajtagihan', 'Jt087::json');
    $routes->post('addjtagihan', 'Jt087::add');
    $routes->post('filterjtagihan', 'Jt087::filter');
    $routes->post('updatejtagihan', 'Jt087::update');
    $routes->post('hapusjtagihan', 'Jt087::delete');
});

//Data Pendaftar
$routes->get('Pe109', 'Pe109::index');
$routes->group('Pe109', function($routes){
    $routes->get('data', 'Pe109::json');
    $routes->post('verifikasi', 'Pe109::verifikasi');
});

//Data pembayaran
$routes->get('/Ok089', 'Ok089::index');
$routes->group('Ok089', function($routes){
    $routes->get('datatagihan', 'Ok089::json');
    $routes->post('filterData', 'Ok089::filterData');
    $routes->post('bayar', 'Ok089::bayar');
    $routes->get('nota/(:any)', 'Ok089::nota/$1');
});

/// tambahanku
$routes->get('Admin_laporan', 'AdminLaporan::index');
$routes->post('Admin_laporan/assign', 'AdminLaporan::assign');
$routes->post('Admin_laporan/verifikasi', 'AdminLaporan::verifikasi');

//punya castamer
$routes->post('apipublic/login', 'ApiPublic::login');
$routes->get('jenis-aduan', 'ApiPublic::getJenisAduan');
$routes->post('pengaduan', 'ApiPublic::storePengaduan');
$routes->post('pengaduan/umum', 'ApiPublic::storePengaduanUmum');
$routes->get('pengaduan', 'ApiPublic::getPengaduan');
$routes->post('pengaduan/batal', 'ApiPublic::batalPengaduan');
//tagihan castamer
$routes->get('apipublic/tagihan', 'ApiPublic::getTagihan');
$routes->post('apipublic/pembayaran/buat-pembayaran', 'ApiPublic::buatPembayaran');
$routes->post('apipublic/pembayaran/status', 'ApiPublic::statusPembayaran');
$routes->post('apipublic/pembayaran/batal', 'ApiPublic::batalPembayaran');
$routes->post('apipublic/notification', 'ApiPublic::notification');
$routes->post('apipublic/pembayaran/update-status', 'ApiPublic::updateStatusLunas');
//berita castamer
// Ganti bagian rute pe199 dengan kode ini:
$routes->get('Pe199', 'Pe199::index');
$routes->group('Pe199', function($routes){
    $routes->post('simpan', 'Pe199::simpan');
    $routes->post('status', 'Pe199::status');
    $routes->post('hapus',  'Pe199::delete');
});

$routes->get('polling', 'ApiPublic::polling');
$routes->get('cek_polling', 'ApiPublic::cek_polling');

$routes->get('apipublic/halaman', 'ApiPublic::halaman');
$routes->get('apipublic/berita', 'ApiPublic::berita');
$routes->get('apipublic/berita/(:num)', 'ApiPublic::beritaDetail/$1');
///----//////////////////
$routes->get('api/apipetugas/profil/(:any)', 'API\ApiPetugas::get_profil/$1');
$routes->get('api/apipetugas/tugas/(:any)', 'API\ApiPetugas::get_tugas/$1');
$routes->get('api/apipetugas/riwayat/(:any)', 'API\ApiPetugas::get_riwayat/$1');
$routes->post('api/apipetugas/submit_penanganan', 'API\ApiPetugas::submit_penanganan');
// Rute opsi (options) biarkan tetap ada
// Rute untuk membaca gambar dari folder writable
$routes->get('img_penanganan/(:any)', 'ImageReader::penanganan/$1');
$routes->get('img_laporan/(:any)', 'ImageReader::laporan/$1');
$routes->post('Admin_laporan/hapus', 'AdminLaporan::hapus');
$routes->group('api', ['namespace' => 'App\Controllers\API'], static function ($routes) {
    // Tambahkan baris OPTIONS ini khusus untuk menangani CORS Preflight
    $routes->options('apipetugas/login', 'ApiPetugas::options'); 
    
  	
  
    $routes->post('apipetugas/login', 'ApiPetugas::login');
    $routes->get('apipetugas/login', 'ApiPetugas::login');
  	$routes->post('apipelapor/submit', 'ApiPelapor::submit_laporan');
  
  	$routes->post('apipetugas/submit_penanganan', 'ApiPetugas::submit_penanganan');
  

  
  	
  
});

/*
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
if (file_exists(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}

//---------------API-----------------

