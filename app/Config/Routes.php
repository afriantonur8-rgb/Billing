<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Arahkan root ke halaman login
 $routes->get('/', 'Auth::login');

// Route untuk user biasa
 $routes->get('profil', 'Home::profile');
 $routes->get('riwayat_invoice', 'Home::invoice');

// Route untuk admin
 $routes->get('admin/index', 'InvoiceController::index');
 $routes->get('review', 'InvoiceController::review');
 $routes->get('review/(:num)', 'InvoiceController::review/$1');
 $routes->get('admin/laporan', 'Admin::index');

// 1. Halaman Utama Input Prediksi (sebelumnya 'churn', disesuaikan dengan view)
 $routes->get('churn-prediction', 'ChurnPrediction::index');

// 2. Proses prediksi tunggal dari Form (Method POST)
 $routes->post('churn-prediction/predict-single', 'ChurnPrediction::predictSingle');

// 3. Melihat detail prediksi tunggal dari tombol Detail di List (Method GET dengan ID)
 $routes->get('churn-prediction/predict-single/(:num)', 'ChurnPrediction::predictSingle/$1');

// 4. Mendukung tombol detail jika menggunakan form POST di list.php
 $routes->post('churn-prediction/predict-single/(:num)', 'ChurnPrediction::predictSingle/$1');

// 5. Prediksi semua pelanggan (Method GET)
 $routes->get('churn-prediction/predict-all', 'ChurnPrediction::predictAll');

 $routes->get('invoice/(:segment)/(:num)', 'InvoiceController::show/$1/$2');
 $routes->get('invoice/pdf/(:segment)/(:num)', 'InvoiceController::downloadPdf/$1/$2');
 $routes->post('store', 'InvoiceController::store');
 $routes->get('create', 'Home::create');
 $routes->get('customer_list', 'Home::index');
 $routes->post('home/tambah_customer', 'Home::tambah_customer');
 $routes->post('home/update_features', 'Home::update_features');

// Route untuk autentikasi
 $routes->get('page/login', 'Auth::login');
 $routes->post('cekLogin', 'Auth::cekLogin');
 $routes->get('auth/register', 'Auth::register');
 $routes->get('logout', 'Auth::logout');

//route untuk pembayaran
 $routes->get('pembayaran', 'Pembayaran::create');
 $routes->post('pembayaran/store', 'Pembayaran::store');