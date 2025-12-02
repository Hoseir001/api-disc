<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->group('api', function ($routes) {
    $routes->post('auth/register', 'Api\AuthController::register');
    $routes->post('auth/login', 'Api\AuthController::login');
});

// Admin Routes
    $routes->get('admin', 'Admin\AuthController::login');
    $routes->get('admin/login', 'Admin\AuthController::login');
    $routes->post('admin/login', 'Admin\AuthController::processLogin');
    $routes->get('admin/logout', 'Admin\AuthController::logout');

    $routes->group('admin', ['filter' => 'adminAuth'], function ($routes) {
        $routes->get('dashboard', 'Admin\DashboardController::index');
        
        $routes->get('users', 'Admin\UserController::index');
        $routes->get('users/edit/(:num)', 'Admin\UserController::edit/$1');
        $routes->post('users/update/(:num)', 'Admin\UserController::update/$1');
        $routes->post('users/delete/(:num)', 'Admin\UserController::delete/$1');
});