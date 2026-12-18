<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Beranda: arahkan sesuai role (wajib login)
$routes->get('/', 'Auth::index', ['filter' => 'auth']);

// ---------- Auth (hanya tamu) ----------
$routes->group('', ['filter' => 'guest'], static function ($routes) {
    $routes->get('login', 'Auth::login');
    $routes->post('login', 'Auth::attemptLogin');
    $routes->get('register', 'Auth::register');
    $routes->post('register', 'Auth::attemptRegister');
});
$routes->post('logout', 'Auth::logout', ['filter' => 'auth']);

// ---------- Admin ----------
$routes->group('admin', ['filter' => 'role:admin'], static function ($routes) {
    $routes->get('/', 'Admin::dashboard');

    // Kandidat
    $routes->get('kandidat', 'Admin::kandidat');
    $routes->get('kandidat/tambah', 'Admin::kandidatTambah');
    $routes->post('kandidat/simpan', 'Admin::kandidatSimpan');
    $routes->get('kandidat/edit/(:num)', 'Admin::kandidatEdit/$1');
    $routes->post('kandidat/update/(:num)', 'Admin::kandidatUpdate/$1');
    $routes->post('kandidat/hapus/(:num)', 'Admin::kandidatHapus/$1');

    // Pemilih / DPT
    $routes->get('pemilih', 'Admin::pemilih');
    $routes->get('pemilih/tambah', 'Admin::pemilihTambah');
    $routes->post('pemilih/simpan', 'Admin::pemilihSimpan');
    $routes->get('pemilih/edit/(:num)', 'Admin::pemilihEdit/$1');
    $routes->post('pemilih/update/(:num)', 'Admin::pemilihUpdate/$1');
    $routes->post('pemilih/hapus/(:num)', 'Admin::pemilihHapus/$1');
    $routes->post('pemilih/reset/(:num)', 'Admin::pemilihReset/$1');

    // Pengaturan & hasil
    $routes->get('pengaturan', 'Admin::pengaturan');
    $routes->post('pengaturan', 'Admin::pengaturanSimpan');
    $routes->get('hasil', 'Admin::hasil');
    $routes->get('hasil/data', 'Admin::hasilData');   // JSON untuk auto-refresh grafik
});

// ---------- Pemilih ----------
$routes->group('voting', ['filter' => 'role:pemilih'], static function ($routes) {
    $routes->get('/', 'Pemilih::index');
    $routes->post('pilih', 'Pemilih::pilih');
});
