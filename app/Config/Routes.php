<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Arahkan root ke halaman login
$routes->get('/', 'Auth::login');

// Route untuk user biasa
$routes->get('user', 'Home::index');
$routes->get('profil', 'Home::profile');
$routes->get('riwayat_invoice', 'Home::invoice');



// Route untuk admin
$routes->get('admin/index', 'InvoiceController::index');
$routes->get('review', 'InvoiceController::review');
$routes->get('review/(:num)', 'InvoiceController::review/$1');
$routes->get('admin/laporan', 'Admin::index');
$routes->get('churn', 'ChurnPrediction::index');
$routes->get('invoice/(:segment)/(:num)', 'InvoiceController::show/$1/$2');
$routes->post('store', 'InvoiceController::store');
$routes->get('create', 'Home::create');

// Route untuk autentikasi
$routes->get('page/login', 'Auth::login');
$routes->post('cekLogin', 'Auth::cekLogin');
$routes->get('auth/register', 'Auth::register');
$routes->get('logout', 'Auth::logout');

//route untuk pembayaran
$routes->get('pembayaran', 'Pembayaran::create');
$routes->post('pembayaran/store', 'Pembayaran::store');

