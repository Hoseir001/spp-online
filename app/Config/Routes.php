<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Akses utama dan login
$routes->get('/', 'AuthController::login');
$routes->get('login', 'AuthController::login');
$routes->post('loginProcess', 'AuthController::loginProcess');
$routes->get('logout', 'AuthController::logout');

// Rute Registrasi
$routes->get('register/wali', 'AuthController::registerWali');
$routes->post('register/wali/process', 'AuthController::registerWaliProcess');

$routes->get('register/admin', 'AuthController::registerAdmin');
$routes->post('register/admin/process', 'AuthController::registerAdminProcess');

$routes->get('register/kepsek', 'AuthController::registerKepsek');
$routes->post('register/kepsek/process', 'AuthController::registerKepsekProcess');

// Halaman Dashboard Pasca-login
$routes->group('dashboard', ['filter' => 'auth'], function($routes) {
    $routes->get('wali', 'AuthController::dashboardWali', ['filter' => 'auth:wali']);
    $routes->get('admin', 'AuthController::dashboardAdmin', ['filter' => 'auth:admin']);
    // PERUBAHAN: Dialihkan ke DashboardController untuk memproses data grafik real-time
    $routes->get('kepsek', 'DashboardController::index', ['filter' => 'auth:ks']);
});

// Rute Manajemen Master Data Admin
$routes->group('admin', ['filter' => 'auth:admin'], function($routes) {
    // Tahun Pelajaran
    $routes->get('tahun-pelajaran', 'TahunPelajaranController::index');
    $routes->post('tahun-pelajaran/store', 'TahunPelajaranController::store');
    $routes->get('tahun-pelajaran/toggle/(:num)', 'TahunPelajaranController::toggle/$1');
    $routes->get('tahun-pelajaran/delete/(:num)', 'TahunPelajaranController::delete/$1');

    // Siswa
    $routes->get('siswa', 'SiswaController::index');
    $routes->get('siswa/create', 'SiswaController::create');
    $routes->post('siswa/store', 'SiswaController::store');
    $routes->get('siswa/edit/(:segment)', 'SiswaController::edit/$1');
    $routes->post('siswa/update/(:segment)', 'SiswaController::update/$1');
    $routes->get('siswa/delete/(:segment)', 'SiswaController::delete/$1');

    // Kelas & Ruang Kelas
    $routes->get('kelas', 'KelasController::index');
    $routes->post('kelas/store', 'KelasController::storeKelas');
    $routes->get('kelas/delete/(:num)', 'KelasController::deleteKelas');

    $routes->post('ruang/store', 'KelasController::storeRuang');
    $routes->get('ruang/delete/(:num)', 'KelasController::deleteRuang');

    // Distribusi Kelas Siswa
    $routes->get('distribusi', 'KelasController::distribusiIndex');
    $routes->post('distribusi/proses', 'KelasController::prosesDistribusi');
    $routes->get('distribusi/batal/(:num)', 'KelasController::batalDistribusi');

    // Tagihan SPP
    $routes->get('tagihan', 'TagihanController::index');
    $routes->get('tagihan/create', 'TagihanController::create');
    $routes->post('tagihan/store-bulk', 'TagihanController::storeBulk');
    $routes->post('tagihan/store-individual', 'TagihanController::storeIndividual');
    $routes->get('tagihan/delete/(:num)', 'TagihanController::delete/$1');

    $routes->get('monitoring', 'TagihanController::monitoring');
    $routes->get('laporan', 'TagihanController::laporanView');
    $routes->post('laporan/export', 'TagihanController::laporanExport');
});

// Rute untuk Wali Murid
$routes->group('wali', ['filter' => 'auth:wali'], function($routes) {
    $routes->get('pilih-anak', 'AuthController::pilihAnakView');
    $routes->get('set-anak/(:segment)', 'AuthController::setAnakActive/$1');
    
    $routes->get('tagihan', 'PaymentController::tagihanWali');
    $routes->post('bayar/token', 'PaymentController::getSnapToken');

    $routes->get('riwayat', 'PaymentController::riwayatWali');
    $routes->get('cetak-bukti/(:segment)', 'PaymentController::cetakBukti/$1');
});

// PERUBAHAN: Penambahan Rute Baru untuk Kepala Sekolah
$routes->group('kepsek', ['filter' => 'auth:ks'], function($routes) {
    $routes->get('arsip', 'DashboardController::arsip');
    $routes->post('arsip/export', 'DashboardController::exportPDF');
});

// Endpoint Webhook / Callback Midtrans (Harus bisa diakses POST secara publik)
$routes->post('webhook/midtrans', 'WebhookController::terima');