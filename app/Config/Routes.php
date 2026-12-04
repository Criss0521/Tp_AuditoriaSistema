
<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Panel::index');
$routes->get('/panel', 'Panel::index');

// Clientes
$routes->get('/Clientes', 'Clientes::index');
$routes->get('/Clientes/nuevo', 'Clientes::nuevo');
$routes->post('/Clientes/insertar', 'Clientes::insertar');
$routes->get('/clientes/editar/(:num)', 'Clientes::editar/$1');
$routes->post('/clientes/actualizar/(:num)', 'Clientes::actualizar/$1');
$routes->post('/clientes/borrar/(:num)', 'Clientes::borrar/$1');

// Auditoría
$routes->get('/auditoria', 'Auditoria::historial');

// Integridad
$routes->get('/integridad', 'IntegridadController::verificar');
$routes->post('/integridad/inicializar', 'IntegridadController::inicializar');

// Otras secciones existentes
$routes->get('/condiciones', 'Condiciones::index');
$routes->get('/usuario', 'Usuario::index');
