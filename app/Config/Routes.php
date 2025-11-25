<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Página principal: lista de estudiantes
$routes->get('/', 'Student::index');

// ========= ESTUDIANTES =========
$routes->get('students', 'Student::index');          // Listar estudiantes
$routes->get('students/create', 'Student::create');  // Formulario crear
$routes->post('students/store', 'Student::store');   // Guardar nuevo

$routes->get('students/edit/(:num)', 'Student::edit/$1');     // Formulario editar
$routes->post('students/update/(:num)', 'Student::update/$1'); // Guardar edición

$routes->get('students/delete/(:num)', 'Student::delete/$1');  // Eliminar (opcional)

// ========= CARRERAS =========
$routes->get('careers', 'Career::index');            // Listar carreras
$routes->get('careers/create', 'Career::create');    // Formulario crear
$routes->post('careers/store', 'Career::store');     // Guardar nueva

$routes->get('careers/edit/(:num)', 'Career::edit/$1');       // Formulario editar
$routes->post('careers/update/(:num)', 'Career::update/$1');  // Guardar edición
$routes->get('careers/delete/(:num)', 'Career::delete/$1');


// (Puedes dejar estos comentados si ya no los usas)
// $routes->get('users', 'Users::index');
// $routes->get('users/create', 'Users::create');
// $routes->post('users/store', 'Users::store');
// $routes->get('users/edit/(:num)', 'Users::edit/$1');
// $routes->post('users/update/(:num)', 'Users::update/$1');
// $routes->get('users/delete/(:num)', 'Users::delete/$1');
