<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Usuarios::login');
$routes->get('/', 'Home::index');


$routes->group('unidades', function($routes) {
    $routes->get('/', 'Unidades::index');
    $routes->get('nuevo', 'Unidades::nuevo');
    $routes->get('eliminados', 'Unidades::eliminados');
    $routes->post('insertar', 'Unidades::insertar');

    $routes->get('editar/(:num)', 'Unidades::editar/$1');
    $routes->post('actualizar', 'Unidades::actualizar');
    $routes->get('eliminar/(:num)','Unidades::eliminar/$1' );
    $routes->get('reingresar/(:num)','Unidades::reingresar/$1' );
});

$routes->group('categorias', function($routes) {
    $routes->get('/', 'categorias::index');
    $routes->get('nuevo', 'categorias::nuevo');
    $routes->get('eliminados', 'categorias::eliminados');
    $routes->post('insertar', 'categorias::insertar');

    $routes->get('editar/(:num)', 'categorias::editar/$1');
    $routes->post('actualizar', 'categorias::actualizar');
    $routes->get('eliminar/(:num)','categorias::eliminar/$1' );
    $routes->get('reingresar/(:num)','categorias::reingresar/$1' );
});

$routes->group('productos', function($routes) {
    $routes->get('/', 'productos::index');
    $routes->get('nuevo', 'productos::nuevo');
    $routes->get('eliminados', 'productos::eliminados');
    $routes->post('insertar', 'productos::insertar');

    $routes->get('editar/(:num)', 'productos::editar/$1');
    $routes->post('actualizar', 'productos::actualizar');
    $routes->get('eliminar/(:num)','productos::eliminar/$1' );
    $routes->get('reingresar/(:num)','productos::reingresar/$1' );
});

$routes->group('clientes', function($routes) {
    $routes->get('/', 'clientes::index');
    $routes->get('nuevo', 'clientes::nuevo');
    $routes->get('eliminados', 'clientes::eliminados');
    $routes->post('insertar', 'clientes::insertar');

    $routes->get('editar/(:num)', 'clientes::editar/$1');
    $routes->post('actualizar', 'clientes::actualizar');
    $routes->get('eliminar/(:num)','clientes::eliminar/$1' );
    $routes->get('reingresar/(:num)','clientes::reingresar/$1' );
});

$routes->group('configuracion', function($routes) {
    $routes->get('/', 'configuracion::index');
    $routes->get('nuevo', 'configuracion::nuevo');
    $routes->get('eliminados', 'configuracion::eliminados');
    $routes->post('insertar', 'configuracion::insertar');

    $routes->get('editar/(:num)', 'configuracion::editar/$1');
    $routes->post('actualizar', 'configuracion::actualizar');
    $routes->get('eliminar/(:num)','configuracion::eliminar/$1' );
    $routes->get('reingresar/(:num)','configuracion::reingresar/$1' );
});

$routes->group('usuarios', function($routes) {
    $routes->get('/', 'usuarios::index');
    $routes->get('nuevo', 'usuarios::nuevo');
    $routes->get('eliminados', 'usuarios::eliminados');
    $routes->post('insertar', 'usuarios::insertar');
    $routes->get('editar/(:num)', 'usuarios::editar/$1');
    $routes->post('actualizar', 'usuarios::actualizar');
    $routes->get('eliminar/(:num)','usuarios::eliminar/$1' );
    $routes->get('reingresar/(:num)','usuarios::reingresar/$1' );
    $routes->get('login', 'usuarios::login');    // Ruta para el login (GET)
    $routes->post('valida', 'usuarios::valida');
    $routes->get('logout', 'usuarios::logout');
    $routes->get('cambia_password', 'usuarios::cambia_password');
    $routes->get('actualizar_password', 'usuarios::actualizar_password');
    $routes->post('actualizar_password', 'usuarios::actualizar_password');
});

$routes->get('ventas', 'ventas::index');
$routes->post('ventas/guardar', 'ventas::guardar');
$routes->get('ventas/ver/(:num)', 'ventas::ver/$1');
$routes->get('ventas/ticket/(:num)', 'ventas::ticket/$1');
$routes->get('ventas/listado', 'ventas::listado');
$routes->get('ventas/grafico', 'ventas::grafico');
$routes->get('ventas/datosGrafico', 'ventas::datosGrafico');
$routes->get('ventas/exportarExcel', 'Ventas::exportarExcel');








