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
|	http://codeigniter.com/user_guide/general/routing.html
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
$route['default_controller'] = "home";

//admin
$route['admin'] = "admin";
$route['admin/(:any)'] = "admin/$1";
$route['404'] = 'home/page_not_found';
$route['contact_us'] = 'home/contact_us';
$route['service'] = 'home/service';
$route['vendor'] = 'home/vendor';
$route['all_booking'] = 'home/all_booking';

$route['all_voucher'] = 'home/all_voucher';
$route['voucher_detail/(:any)'] = 'home/voucher_detail/$1';
// $route['client'] = 'home/client';
// $route['agency'] = 'home/agency';

$route['inquirySubmit'] = "home/inquirySubmit";
$route['serviceEntry'] = "home/serviceEntry";
$route['about'] = 'home/aboadut';
$route['category_assets'] = 'home/category_assets';
$route['sort'] = 'home/sort';
$route['faqs'] = 'home/faqs';
$route['virtualevent'] = 'home/virtualevent';
$route['privacy_policy'] = 'home/privacy_policy';
// $route['brand_detail/(:any)'] = 'home/brand_detail/$1';

$route['customer_detail/(:any)'] = 'home/customer_detail/$1';
$route['agency_client/(:any)'] = 'home/agency_client/$1';
// $route['miscellaneous/(:any)'] = 'home/miscellaneous/$1';

$route['dashboard/booking_detail/(:any)'] = 'dashboard/booking_detail/$1';

//////////stories////////
$route['stories'] = 'stories/index';

$route['login'] = "user/login";
$route['logout'] = "user/logout";
$route['register'] = "user/register";

////stripe payment ////
$route['dashboard/addspotcheckout/(:any)'] = "dashboard/addspotcheckout/$1";

$route['dashboard'] = "dashboard/profile";
$route['dashboard/booking'] = "dashboard/booking";
$route['dashboard/add-clans'] = "dashboard/add_clans";
$route['dashboard/all-clans'] = "dashboard/all_clans";
$route['dashboard/addclass/(:any)'] = 'dashboard/addclass/$1';
$route['dashboard/clan_classes/(:any)'] = 'dashboard/clan_classes/$1';
// $route['dashboard/orderhistory'] = "/dashboard/orderhistory";
$route['dashboard/profile'] = "dashboard/info";
$route['(:any)\.xml'] = "home/sitemap";

$route['translate_uri_dashes'] = true;
