<?php

defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'welcome/index';
$route['welcome/getfees/(:any)/(:any)/(:any)/(:any)'] = 'welcome/getfeesByParent/$1/$2/$3/$4';
$route['welcome/payfeesByParent/(:any)/(:any)/(:any)/(:any)'] = 'Welcome/payfeesByParent/$1/$2/$3/$4';
$route['welcome/sendFeeLinkSMS'] = 'Welcome/sendFeeLinkSMS';
$route['welcome/getcollectfee'] = 'welcome/getcollectfee';
$route['welcome/callback'] = 'welcome/callback';
$route['welcome/successinvoice/(:any)/(:any)'] = 'welcome/successinvoice/$1/$2';
$route['user/resetpassword/([a-z]+)/(:any)'] = 'site/resetpassword/$1/$2';
$route['admin/resetpassword/(:any)'] = 'site/admin_resetpassword/$1';
$route['admin/unauthorized'] = 'admin/admin/unauthorized';
$route['parent/unauthorized'] = 'parent/parents/unauthorized';
$route['student/unauthorized'] = 'user/user/unauthorized';
$route['teacher/unauthorized'] = 'teacher/teacher/unauthorized';
$route['accountant/unauthorized'] = 'accountant/accountant/unauthorized';
$route['librarian/unauthorized'] = 'librarian/librarian/unauthorized';
$route['404_override'] = 'school/show_404';
$route['translate_uri_dashes'] = FALSE;
$route['cron/(:any)'] = 'cron/index/$1';

//======= front url rewriting==========
$route['page/(:any)'] = 'welcome/page/$1';
$route['read/(:any)'] = 'welcome/read/$1';
$route['online_admission'] = 'welcome/admission';
$route['frontend'] = 'welcome';
