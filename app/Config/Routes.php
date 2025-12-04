<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

//CRUD for Student
$routes->get('register', 'StudentController::register');
$routes->post('store', 'StudentController::doRegister');
$routes->get('students', 'StudentController::list');
