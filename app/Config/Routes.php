<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// AUTH
$routes->get('/', 'AuthController::login');
$routes->get('/login', 'AuthController::login');
$routes->post('/login', 'AuthController::doLogin');
$routes->get('/logout', 'AuthController::logout');

// DASHBOARD (Semua user yang login bisa akses, tapi isinya beda)
$routes->get('/dashboard', 'DashboardController::index');

// TIKET (Akses: Admin & Ticketing)
$routes->group('tickets', function($routes) {
    $routes->get('/', 'TicketController::index'); // Riwayat Tiket
    $routes->get('order', 'TicketController::order'); // Halaman Pesan
    $routes->post('process-order', 'TicketController::processOrder');
    $routes->get('seats/(:num)', 'TicketController::getSeats/$1'); 
    $routes->post('refund/(:num)', 'TicketController::refund/$1'); // TAMBAHKAN INI
    
    // Pembayaran & Tiket Fisik
    $routes->get('payment/(:num)', 'TicketController::payment/$1');
    $routes->post('confirm-payment/(:num)', 'TicketController::confirmPayment/$1');
    $routes->post('cancel/(:num)', 'TicketController::cancel/$1');
    $routes->get('view/(:num)', 'TicketController::view/$1'); // Cetak Tiket
});

// KHUSUS KONDEKTUR (GATE CONTROL)
$routes->group('gate', function($routes) {
    $routes->get('/', 'GateController::index'); // Halaman Scan
    $routes->post('checkin', 'GateController::processCheckin');
    $routes->get('manifest/(:num)', 'GateController::manifest/$1'); // Lihat penumpang di kereta
});

// OPERASIONAL (Akses: Admin)
$routes->group('trains', function($routes) {
    $routes->get('/', 'TrainController::index');
    $routes->get('create', 'TrainController::create');
    $routes->post('store', 'TrainController::store');
    $routes->get('edit/(:num)', 'TrainController::edit/$1');
    $routes->post('update/(:num)', 'TrainController::update/$1');
    $routes->post('delete/(:num)', 'TrainController::delete/$1');
});

$routes->group('routes', function($routes) {
    $routes->get('/', 'RouteController::index');
    $routes->get('create', 'RouteController::create');
    $routes->post('store', 'RouteController::store');
    $routes->get('edit/(:num)', 'RouteController::edit/$1');
    $routes->post('update/(:num)', 'RouteController::update/$1');
    $routes->post('delete/(:num)', 'RouteController::delete/$1');
});

$routes->group('schedules', function($routes) {
    $routes->get('/', 'ScheduleController::index');
    $routes->get('create', 'ScheduleController::create');
    $routes->post('store', 'ScheduleController::store');
    $routes->get('edit/(:num)', 'ScheduleController::edit/$1');
    $routes->post('update/(:num)', 'ScheduleController::update/$1');
    $routes->post('delete/(:num)', 'ScheduleController::delete/$1');
    $routes->post('generate-seats/(:num)', 'ScheduleController::generateSeats/$1'); 
});

// MANAJEMEN PEGAWAI (Akses: Admin)
$routes->group('users', function($routes) {
    $routes->get('/', 'UserController::index');
    $routes->get('create', 'UserController::create');
    $routes->post('store', 'UserController::store');
    $routes->get('edit/(:num)', 'UserController::edit/$1');
    $routes->post('update/(:num)', 'UserController::update/$1');
    $routes->post('delete/(:num)', 'UserController::delete/$1');
});

// LAPORAN
$routes->group('reports', function($routes) {
    $routes->get('/', 'ReportController::index');
    $routes->post('generate', 'ReportController::generate');
    $routes->get('download/(:any)', 'ReportController::download/$1');
});