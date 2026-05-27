<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ---------------------------------------------------------------
// Root — redirect ke dashboard atau login
// ---------------------------------------------------------------
$routes->get('/', 'DashboardController::index', ['filter' => 'auth']);

// ---------------------------------------------------------------
// Auth (publik — tidak perlu login)
// ---------------------------------------------------------------
$routes->get('auth/login', 'AuthController::login');
$routes->post('auth/login', 'AuthController::loginPost');
$routes->get('auth/register', 'AuthController::register');
$routes->post('auth/register', 'AuthController::registerPost');
$routes->get('auth/forgot', 'AuthController::forgot');
$routes->post('auth/forgot', 'AuthController::forgotPost');
$routes->get('auth/reset', 'AuthController::reset');
$routes->post('auth/reset', 'AuthController::resetPost');
// FIX: logout pakai POST agar terlindungi CSRF
$routes->post('auth/logout', 'AuthController::logout');

// ---------------------------------------------------------------
// Dashboard (proteksi login)
// ---------------------------------------------------------------
$routes->get('dashboard', 'DashboardController::index', ['filter' => 'auth']);

// ---------------------------------------------------------------
// Transaksi (proteksi login)
// ---------------------------------------------------------------
$routes->get('transactions', 'TransactionController::index', ['filter' => 'auth']);
$routes->get('transactions/new/(:segment)', 'TransactionController::create/$1', ['filter' => 'auth']);
$routes->post('transactions/store', 'TransactionController::store', ['filter' => 'auth']);
// PENTING: route literal (export) harus di atas route pattern (:num)
$routes->get('transactions/export', 'TransactionController::export', ['filter' => 'auth']);
$routes->get('transactions/(:num)', 'TransactionController::show/$1', ['filter' => 'auth']);
$routes->get('transactions/edit/(:num)', 'TransactionController::edit/$1', ['filter' => 'auth']);
$routes->post('transactions/update/(:num)', 'TransactionController::update/$1', ['filter' => 'auth']);
$routes->post('transactions/delete/(:num)', 'TransactionController::delete/$1', ['filter' => 'auth']);

// ---------------------------------------------------------------
// Kategori (proteksi login)
// ---------------------------------------------------------------
$routes->get('categories', 'CategoryController::index', ['filter' => 'auth']);
$routes->get('categories/create', 'CategoryController::create', ['filter' => 'auth']);
$routes->post('categories/store', 'CategoryController::store', ['filter' => 'auth']);
$routes->get('categories/edit/(:num)', 'CategoryController::edit/$1', ['filter' => 'auth']);
$routes->post('categories/update/(:num)', 'CategoryController::update/$1', ['filter' => 'auth']);
$routes->post('categories/delete/(:num)', 'CategoryController::delete/$1', ['filter' => 'auth']);

// ---------------------------------------------------------------
// Laporan (proteksi login)
// ---------------------------------------------------------------
$routes->get('reports', 'ReportController::index', ['filter' => 'auth']);
$routes->get('reports/monthly', 'ReportController::monthly', ['filter' => 'auth']);

// ---------------------------------------------------------------
// API (proteksi login)
// ---------------------------------------------------------------
$routes->get('api/presets', 'ApiController::presets', ['filter' => 'auth']);
$routes->get('api/summary', 'ApiController::summary', ['filter' => 'auth']);
$routes->get('api/chart-data', 'ApiController::chartData', ['filter' => 'auth']);

// ---------------------------------------------------------------
// 404 Fallback
// ---------------------------------------------------------------
$routes->set404Override(function () {
    return view('errors/html/error_404');
});
