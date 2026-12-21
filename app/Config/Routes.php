<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('login', 'Auth::login');
$routes->post('auth/start', 'Auth::start');
$routes->get('auth/logout', 'Auth::logout');
$routes->get('/', 'Home::index');
$routes->get('health', 'Home::health');
$routes->get('m/(:segment)', 'Home::module/$1');
$routes->post('employees/save', 'Hr::saveEmployee');
$routes->post('records/save', 'Hr::saveRecord');
$routes->post('records/delete/(:num)', 'Hr::deleteRecord/$1');
$routes->post('attendance/checkin', 'Workflows::checkin');
$routes->post('attendance/generate', 'Workflows::generateAttendance');
$routes->post('payroll/generate', 'Workflows::generatePayroll');
$routes->post('payslips/generate', 'Workflows::generatePayslip');
$routes->get('slip/(:num)/print', 'Workflows::printSlip/$1');
