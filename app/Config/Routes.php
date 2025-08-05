<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Home route - halaman utama
$routes->get('/home', 'Home::index');

// Default route - redirect to login
$routes->get('/', 'AuthController::login');

// Authentication Routes
$routes->group('auth', function($routes) {
    $routes->get('login', 'AuthController::login');
    $routes->post('login', 'AuthController::attemptLogin');
    $routes->get('register', 'AuthController::register');
    $routes->post('register', 'AuthController::attemptRegister');
    $routes->get('logout', 'AuthController::logout');
    $routes->get('forgot-password', 'AuthController::forgotPassword');
    $routes->post('change-password', 'AuthController::changePassword');
    $routes->get('reset-password', 'AuthController::showResetForm');
    $routes->post('reset-password', 'AuthController::resetPassword');
});// User Routes (Protected)
$routes->group('user', ['filter' => 'auth:user'], function($routes) {
    $routes->get('dashboard', 'UserController::dashboard');
    $routes->get('create-report', 'UserController::createReport');
    $routes->post('store-report', 'UserController::storeReport');
    $routes->get('reports', 'UserController::reports');
    $routes->get('report/(:num)', 'UserController::reportDetail/$1');
    $routes->get('profile', 'UserController::profile');
    $routes->post('update-profile', 'UserController::updateProfile');
    $routes->post('change-password', 'UserController::changePassword');
    $routes->post('upload-file', 'UserController::uploadFile');
});

// Admin Routes (Protected)
$routes->group('admin', ['filter' => 'auth'], function($routes) {
    $routes->get('dashboard', 'AdminController::dashboard');
    $routes->get('reports', 'AdminController::reports');
    $routes->get('reports/(:num)', 'AdminController::reportDetail/$1');
    $routes->get('reports/(:num)/edit', 'AdminController::editReport/$1');
    $routes->post('reports/(:num)/update', 'AdminController::updateReport/$1');
    $routes->post('update-report-status', 'AdminController::updateReportStatus');
    $routes->get('users', 'AdminController::users');
    $routes->get('users/(:num)', 'AdminController::userDetail/$1');
    $routes->get('users/(:num)/edit', 'AdminController::editUser/$1');
    $routes->post('users/(:num)/update', 'AdminController::updateUser/$1');
    $routes->post('update-user-status', 'AdminController::updateUserStatus');
    $routes->post('toggle-user-status', 'AdminController::toggleUserStatus');
    $routes->get('analytics', 'AdminController::analytics');
    $routes->get('download-file/(:num)', 'AdminController::downloadFile/$1');
    $routes->get('export-reports', 'AdminController::exportReports');
    $routes->get('stats', 'AdminController::getReportStats');
});

// API Routes for AJAX calls
$routes->group('api', function($routes) {
    $routes->post('upload-file', 'FileController::upload');
    $routes->delete('delete-file/(:num)', 'FileController::delete/$1');
});

// Existing routes (preserved for backward compatibility)
$routes->get('/HaloDunia', 'HelloWorld::HaloDunia');
$routes->get('/form', 'FormController::index');
$routes->post('/submit-form', 'FormController::submit');
$routes->get('/latihanview', 'HelloWorld::index');
$routes->get('/profil', 'Profil::index');
$routes->get('/portofolio', 'Portofolio::profil');
$routes->get('/portofolio/skill', 'Portofolio::skill');
$routes->get('/crud', 'Crud::index');
$routes->get('/crud/tambah', 'Crud::tambah');
$routes->post('/crud/tambah', 'Crud::tambah');
$routes->get('/crud/edit/(:segment)', 'Crud::edit/$1');   
$routes->post('/crud/editan', 'CRUD::editan');
$routes->get('/crud/hapus/(:segment)', 'Crud::hapus/$1');

// Test route untuk debug database
$routes->get('debug-db', 'DebugController::testDatabase');
$routes->get('reset-admin', 'DebugController::resetPassword');
$routes->get('test-form', 'DebugController::testForm');
