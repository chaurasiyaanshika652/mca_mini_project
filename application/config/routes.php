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
|	$route['default_controller'] = 'auth';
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
$route['default_controller'] = 'home';

$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;


$route['ebooks'] = 'ebooks/index';
$route['ebooks/(:num)'] = 'ebooks/read/$1';
$route['ebooks/read/(:num)'] = 'ebooks/read/$1';

$route['books'] = 'home/index';
$route['books/(:num)'] = 'home/books/details/$1';

$route['auth'] = 'admin/login/index';
$route['admin'] = 'admin/dashboard/index';
$route['admin/login'] = 'admin/login/index';
$route['admin/login/logout'] = 'admin/login/logout';
$route['admin/dashboard'] = 'admin/dashboard/index';

$route['admin/books'] = 'admin/books/index';
$route['admin/books/add'] = 'admin/books/add';
$route['admin/books/edit/(:num)'] = 'admin/books/edit/$1';
$route['admin/books/delete/(:num)'] = 'admin/books/delete/$1';

$route['admin/members'] = 'admin/members/index';
$route['admin/members/add'] = 'admin/members/add';
$route['admin/members/edit/(:num)'] = 'admin/members/edit/$1';
$route['admin/members/delete/(:num)'] = 'admin/members/delete/$1';

$route['admin/bookissues'] = 'admin/bookissues/index';
$route['admin/bookissues/issue'] = 'admin/bookissues/issue';
$route['admin/bookissues/return_book/(:num)'] = 'admin/bookissues/return_book/$1';
$route['admin/bookissues/overdue'] = 'admin/bookissues/overdue';

$route['admin/ebooks'] = 'admin/ebooks/index';
$route['admin/ebooks/add'] = 'admin/ebooks/add';
$route['admin/ebooks/preview/(:num)'] = 'admin/ebooks/preview/$1';
$route['admin/ebooks/delete/(:num)'] = 'admin/ebooks/delete/$1';

$route['admin/reports'] = 'admin/reports/index';
$route['admin/reports/fines'] = 'admin/reports/fines';
$route['admin/reports/pay_fine/(:num)'] = 'admin/reports/pay_fine/$1';

$route['admin/settings'] = 'admin/settings/index';
