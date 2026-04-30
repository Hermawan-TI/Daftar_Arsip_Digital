<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// Public Routes
$routes->get('/', 'Home::index');
$routes->get('/search', 'Home::search');
$routes->get('/arsip/detail/(:num)', 'Arsip::detail/$1');
$routes->get('/arsip/download/(:num)', 'Arsip::download/$1');
$routes->get('/arsip/preview/(:num)', 'Arsip::preview/$1');
$routes->get('/arsip/preview-excel/(:num)', 'Arsip::previewExcel/$1');

// API Routes
$routes->get('/api/suggestions', 'Api::suggestions');
$routes->get('/api/quick-search', 'Api::quickSearch');
$routes->get('/api/kategori-by-jenis', 'Api::kategoriByJenis');

// Admin Routes - Login
$routes->get('/admin/login', 'Admin\Auth::login');
$routes->post('/admin/login', 'Admin\Auth::processLogin');
$routes->get('/admin/logout', 'Admin\Auth::logout');

// Admin Routes - Protected
$routes->group('admin', ['filter' => 'auth'], function($routes) {
    $routes->get('dashboard', 'Admin\Dashboard::index');
    
    // Ganti Password
    $routes->get('ganti-password', 'Admin\Auth::gantiPassword');
    $routes->post('ganti-password', 'Admin\Auth::prosesGantiPassword');
    
    // Arsip Management
    $routes->get('arsip', 'Admin\ArsipAdmin::index');
    $routes->get('arsip/create', 'Admin\ArsipAdmin::create');
    $routes->post('arsip/store', 'Admin\ArsipAdmin::store');
    $routes->get('arsip/edit/(:num)', 'Admin\ArsipAdmin::edit/$1');
    $routes->post('arsip/update/(:num)', 'Admin\ArsipAdmin::update/$1');
    $routes->get('arsip/delete/(:num)', 'Admin\ArsipAdmin::delete/$1');
    $routes->get('arsip/arsipkan/(:num)', 'Admin\ArsipAdmin::arsipkan/$1');
    
    // Kategori Management
    $routes->get('kategori', 'Admin\KategoriAdmin::index');
    $routes->get('kategori/create', 'Admin\KategoriAdmin::create');
    $routes->post('kategori/store', 'Admin\KategoriAdmin::store');
    $routes->get('kategori/edit/(:num)', 'Admin\KategoriAdmin::edit/$1');
    $routes->post('kategori/update/(:num)', 'Admin\KategoriAdmin::update/$1');
    $routes->get('kategori/delete/(:num)', 'Admin\KategoriAdmin::delete/$1');
    
    // Instansi Management
    $routes->get('instansi', 'Admin\InstansiAdmin::index');
    $routes->get('instansi/create', 'Admin\InstansiAdmin::create');
    $routes->post('instansi/store', 'Admin\InstansiAdmin::store');
    $routes->get('instansi/edit/(:num)', 'Admin\InstansiAdmin::edit/$1');
    $routes->post('instansi/update/(:num)', 'Admin\InstansiAdmin::update/$1');
    $routes->get('instansi/delete/(:num)', 'Admin\InstansiAdmin::delete/$1');
    
    // Laporan
    $routes->get('laporan', 'Admin\LaporanAdmin::index');
    $routes->get('laporan/per-tahun', 'Admin\LaporanAdmin::perTahun');
    $routes->get('laporan/per-bulan', 'Admin\LaporanAdmin::perBulan');
    $routes->get('laporan/per-hari', 'Admin\LaporanAdmin::perHari');
    $routes->get('laporan/semua-arsip', 'Admin\LaporanAdmin::semuaArsip');
    
    // Download Laporan Excel
    $routes->get('laporan/download-per-tahun', 'Admin\LaporanAdmin::downloadPerTahun');
    $routes->get('laporan/download-per-bulan', 'Admin\LaporanAdmin::downloadPerBulan');
    $routes->get('laporan/download-per-hari', 'Admin\LaporanAdmin::downloadPerHari');
    $routes->get('laporan/download-semua-arsip', 'Admin\LaporanAdmin::downloadSemuaArsip');
    
    // Download Laporan PDF
    $routes->get('laporan/download-per-tahun-pdf', 'Admin\LaporanAdmin::downloadPerTahunPdf');
    $routes->get('laporan/download-per-bulan-pdf', 'Admin\LaporanAdmin::downloadPerBulanPdf');
    $routes->get('laporan/download-per-hari-pdf', 'Admin\LaporanAdmin::downloadPerHariPdf');
    $routes->get('laporan/download-semua-arsip-pdf', 'Admin\LaporanAdmin::downloadSemuaArsipPdf');
    
    // Download Laporan
    $routes->get('laporan/download/per-tahun', 'Admin\LaporanAdmin::downloadPerTahun');
    $routes->get('laporan/download/per-bulan', 'Admin\LaporanAdmin::downloadPerBulan');
    $routes->get('laporan/download/per-hari', 'Admin\LaporanAdmin::downloadPerHari');
});
