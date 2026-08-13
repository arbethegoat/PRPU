<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/userguide3/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['default_controller']   = 'Inicio';
$route['404_override']         = '';
$route['translate_uri_dashes'] = FALSE;

$route['autenticacion']            = 'Autenticacion/index';
$route['autenticacion/login']      = 'Autenticacion/login';
$route['autenticacion/registro']   = 'Autenticacion/registro';
$route['autenticacion/registrar']  = 'Autenticacion/registrar';
$route['autenticacion/cerrar_sesion'] = 'Autenticacion/cerrar_sesion';

$route['reporte/crear']            = 'Reporte/crear';
$route['reporte/guardar']          = 'Reporte/guardar';
$route['reporte/ver/(:num)']       = 'Reporte/ver/$1';
$route['reporte/valorar/(:num)']   = 'Reporte/valorar/$1';

//

$route['admin']                   = 'Admin/index';
$route['admin/usuarios']           = 'Admin/usuarios';
$route['admin/reporte/(:num)']     = 'Admin/reporte/$1';                            
$route['admin/actualizar_estado_reporte'] = 'Admin/actualizar_estado_reporte';

$route['autenticacion/recuperar']           = 'Autenticacion/recuperar';
$route['autenticacion/enviar_recuperacion'] = 'Autenticacion/enviar_recuperacion';
$route['autenticacion/nueva_password/(:any)'] = 'Autenticacion/nueva_password/$1';
$route['autenticacion/guardar_password/(:any)'] = 'Autenticacion/guardar_password/$1';

$route['autenticacion/enviar_recuperacion'] = 'Autenticacion/enviar_recuperacion';
$route['autenticacion/nueva_password/(:any)'] = 'Autenticacion/nueva_password/$1';
$route['autenticacion/guardar_password/(:any)'] = 'Autenticacion/guardar_password/$1';
