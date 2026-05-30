<?php

namespace Config;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();

/*
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Frontend');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();

// The Auto Routing (Legacy) is very dangerous. It is easy to create vulnerable apps
// where controller filters or CSRF protection are bypassed.
// If you don't want to define all routes, please use the Auto Routing (Improved).
// Set `$autoRoutesImproved` to true in `app/Config/Feature.php` and set the following to true.
// $routes->setAutoRoute(false);

/*
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

// We get a performance increase by specifying the default
// route since we don't have to scan directories.


// Frontend Controller
$routes->get('/', 'Frontend::index');
$routes->get('home', 'Frontend::index');
$routes->get('leadership', 'Frontend::leadership');
$routes->get('our-curriculum', 'Frontend::our_curriculum');
$routes->get('infrastructure', 'Frontend::infrastructure');
$routes->get('kindergarden', 'Frontend::kindergarden');
$routes->get('contact-us','Frontend::contactUs');
$routes->get('contact-us/(:any)','Frontend::contactUs/$1');
$routes->get('cbse-mandatory-disclosures','Frontend::cbse_mandatory_disclosures');
$routes->get('apply-now','Frontend::career');
$routes->post('save_career_enquiry','Frontend::save_career_enquiry');
$routes->post('save-join-our-enquiry','Frontend::join_our_enquiry');
$routes->get('apply/(:any)','Frontend::career_detail/$1');

//$routes->get('product-details/(:any)','Frontend::fetchProduct/$1');


// $routes->match(['get','post'],'upload_image','Frontend::upload_ck_image');
// $routes->match(['get','post'],'carus-lab/upload_image','Frontend::upload_ck_image');

$routes->get('about-us','Frontend::aboutUs');


$routes->post('contact_send_enquiry','Frontend::contact_send_enquiry');
$routes->match(['get', 'post'], 'getCountry', 'Frontend::getCountry');

//AdminLogin Controller

$routes->get('admin_console','AdminLogin::index');
$routes->get('admin','AdminLogin::index'); 
$routes->post('admin_console/verify_','AdminLogin::Login_verifY_');


// Backend Controller

$routes->get('admin','admin\Backend::index',['filter' => 'adminlogin']);
$routes->match(['get','post'],'admin/dashboard','admin\Backend::index');
$routes->get('admin/logout','admin\Backend::logout');
$routes->match(['get', 'post'], 'admin/profile', 'admin\Backend::profile');
$routes->get('admin/permission-denied','admin\Backend::permission_denied',['filter' => 'adminlogin']);


$routes->get('admin/users','admin\Backend::users');
$routes->match(['get', 'post'], 'admin/add_user', 'admin\Backend::add_user');
$routes->match(['get', 'post'], 'admin/add_user/(:num)', 'admin\Backend::add_user/$1');
$routes->post('admin/delete_users','admin\Backend::delete_users');


$routes->get('admin/user_group','admin\Backend::user_group');
$routes->match(['get', 'post'], 'admin/add_user_group', 'admin\Backend::add_user_group');
$routes->match(['get', 'post'], 'admin/add_user_group/(:num)', 'admin\Backend::add_user_group/$1');
$routes->post('admin/delete_user_group','admin\Backend::delete_user_group');


$routes->get('admin/menu','admin\Backend::menu');
$routes->match(['get', 'post'], 'admin/add_menu', 'admin\Backend::add_menu');
$routes->match(['get', 'post'], 'admin/add_menu/(:num)', 'admin\Backend::add_menu/$1');
$routes->post('admin/delete_menu','admin\Backend::delete_menu');

$routes->get('admin/front_menu','admin\Backend::front_menu');
$routes->match(['get', 'post'], 'admin/add_front_menu', 'admin\Backend::add_front_menu');
$routes->match(['get', 'post'], 'admin/add_front_menu/(:num)', 'admin\Backend::add_front_menu/$1');
$routes->post('admin/delete_front_menu','admin\Backend::delete_front_menu');


$routes->get('admin/setting','admin\Backend::setting');
$routes->match(['get', 'post'], 'admin/edit_setting', 'admin\Backend::edit_setting');
$routes->match(['get', 'post'], 'admin/edit_setting/(:num)', 'admin\Backend::edit_setting/$1');
$routes->post('admin/delete_front_menu','admin\Backend::delete_front_menu');

$routes->post('admin/chartData','admin\Backend::chartData');

//home
$routes->get('admin/banner','admin\Cms::banner');
$routes->match(['get', 'post'], 'admin/add_banner', 'admin\Cms::add_banner');
$routes->match(['get', 'post'], 'admin/add_banner/(:num)', 'admin\Cms::add_banner/$1');
$routes->post('admin/delete_banner','admin\Cms::delete_banner');

$routes->get('admin/notice_board','admin\Cms::notice_board');
$routes->match(['get', 'post'], 'admin/add_notice_board', 'admin\Cms::add_notice_board');
$routes->match(['get', 'post'], 'admin/add_notice_board/(:num)', 'admin\Cms::add_notice_board/$1');
$routes->post('admin/delete_notice_board','admin\Cms::delete_notice_board');

$routes->get('admin/home_key_usp','admin\Cms::home_key_usp');
$routes->match(['get', 'post'], 'admin/add_home_key_usp', 'admin\Cms::add_home_key_usp');
$routes->match(['get', 'post'], 'admin/add_home_key_usp/(:num)', 'admin\Cms::add_home_key_usp/$1');
$routes->post('admin/delete_home_key_usp','admin\Cms::delete_home_key_usp');

$routes->get('admin/facilities','admin\Cms::facilities');
$routes->match(['get', 'post'], 'admin/add_facilities', 'admin\Cms::add_facilities');
$routes->match(['get', 'post'], 'admin/add_facilities/(:num)', 'admin\Cms::add_facilities/$1');
$routes->post('admin/delete_facilities','admin\Cms::delete_facilities');


$routes->get('admin/home_heading','admin\Cms::home_heading');
$routes->match(['get', 'post'], 'admin/add_home_heading', 'admin\Cms::add_home_heading');
$routes->match(['get', 'post'], 'admin/add_home_heading/(:num)', 'admin\Cms::add_home_heading/$1');

$routes->get('admin/continent','admin\Cms::continent');
$routes->match(['get', 'post'], 'admin/add_continent', 'admin\Cms::add_continent');
$routes->match(['get', 'post'], 'admin/add_continent/(:num)', 'admin\Cms::add_continent/$1');

$routes->get('admin/country','admin\Cms::country');
$routes->match(['get', 'post'], 'admin/add_country', 'admin\Cms::add_country');
$routes->match(['get', 'post'], 'admin/add_country/(:num)', 'admin\Cms::add_country/$1');

//infrastructure
$routes->get('admin/infrastructure_heading','admin\Cms::infrastructure_heading');
$routes->match(['get', 'post'], 'admin/add_infrastructure_heading', 'admin\Cms::add_infrastructure_heading');
$routes->match(['get', 'post'], 'admin/add_infrastructure_heading/(:num)', 'admin\Cms::add_infrastructure_heading/$1');

$routes->get('admin/infrastructure','admin\Cms::infrastructure');
$routes->match(['get', 'post'], 'admin/add_infrastructure', 'admin\Cms::add_infrastructure');
$routes->match(['get', 'post'], 'admin/add_infrastructure/(:num)', 'admin\Cms::add_infrastructure/$1');
$routes->post('admin/delete_infrastructure','admin\Cms::delete_infrastructure');

$routes->get('admin/infrastructure_service','admin\Cms::infrastructure_service');
$routes->match(['get', 'post'], 'admin/add_infrastructure_service', 'admin\Cms::add_infrastructure_service');
$routes->match(['get', 'post'], 'admin/add_infrastructure_service/(:num)', 'admin\Cms::add_infrastructure_service/$1');
$routes->post('admin/delete_infrastructure_service','admin\Cms::delete_infrastructure_service');

// Module Controller

$routes->get('admin/team','admin\Module::team');
$routes->match(['get','post'],'admin/add_team','admin\Module::add_team');
$routes->match(['get', 'post'], 'admin/add_team/(:num)', 'admin\Module::add_team/$1');
$routes->post('admin/delete_team','admin\Module::delete_team');

$routes->get('admin/gallery','admin\Module::gallery');
$routes->match(['get','post'],'admin/add_gallery','admin\Module::add_gallery');
$routes->match(['get', 'post'], 'admin/add_gallery/(:num)', 'admin\Module::add_gallery/$1');
$routes->post('admin/delete_gallery','admin\Module::delete_gallery');

$routes->get('admin/core_icon','admin\Module::core_icon');
$routes->match(['get','post'],'admin/add_core_icon','admin\Module::add_core_icon');
$routes->match(['get', 'post'], 'admin/add_core_icon/(:num)', 'admin\Module::add_core_icon/$1');
$routes->post('admin/delete_core_icon','admin\Module::delete_core_icon');

$routes->get('admin/industries_faq','admin\Module::industries_faq');
$routes->match(['get','post'],'admin/add_industries_faq','admin\Module::add_industries_faq');
$routes->match(['get', 'post'], 'admin/add_industries_faq/(:num)', 'admin\Module::add_industries_faq/$1');
$routes->post('admin/delete_industries_faq','admin\Module::delete_industries_faq');


$routes->get('admin/testimonial','admin\Module::testimonial');
$routes->match(['get', 'post'], 'admin/add_testimonial', 'admin\Module::add_testimonial');
$routes->match(['get', 'post'], 'admin/add_testimonial/(:num)', 'admin\Module::add_testimonial/$1');
$routes->post('admin/delete_testimonial','admin\Module::delete_testimonial');

$routes->get('admin/testimonial_heading','admin\Cms::testimonial_heading');
$routes->match(['get', 'post'], 'admin/add_testimonial_heading', 'admin\Cms::add_testimonial_heading');
$routes->match(['get', 'post'], 'admin/add_testimonial_heading/(:num)', 'admin\Cms::add_testimonial_heading/$1');


$routes->get('admin/partners','admin\Module::partners');
$routes->match(['get', 'post'], 'admin/add_partner', 'admin\Module::add_partner');
$routes->match(['get', 'post'], 'admin/add_partner/(:num)', 'admin\Module::add_partner/$1');
$routes->post('admin/delete_partner','admin\Module::delete_partner');

$routes->get('admin/curriculum','admin\Module::curriculum');
$routes->match(['get', 'post'], 'admin/add_curriculum', 'admin\Module::add_curriculum');
$routes->match(['get', 'post'], 'admin/add_curriculum/(:num)', 'admin\Module::add_curriculum/$1');
$routes->post('admin/delete_curriculum','admin\Module::delete_curriculum');



$routes->get('admin/faqs','admin\Module::faqs');
$routes->match(['get', 'post'], 'admin/add_faq', 'admin\Module::add_faq');
$routes->match(['get', 'post'], 'admin/add_faq/(:num)', 'admin\Module::add_faq/$1');
$routes->post('admin/delete_faq','admin\Module::delete_faq');

$routes->get('admin/journey','admin\Module::journey');
$routes->match(['get', 'post'], 'admin/add_journey', 'admin\Module::add_journey');
$routes->match(['get', 'post'], 'admin/add_journey/(:num)', 'admin\Module::add_journey/$1');
$routes->post('admin/delete_journey','admin\Module::delete_journey');


$routes->get('admin/reach','admin\Module::reach');
$routes->match(['get', 'post'], 'admin/add_reach', 'admin\Module::add_reach');
$routes->match(['get', 'post'], 'admin/add_reach/(:num)', 'admin\Module::add_reach/$1');
$routes->post('admin/delete_reach','admin\Module::delete_reach');





$routes->group('admin', function($routes)
{
    $routes->add('pages', 'admin\Module::pages');
    $routes->add('add_pages', 'admin\Module::add_pages');
    $routes->add('add_pages/(:num)', 'admin\Module::add_pages/$1');
    $routes->post('delete_pages','admin\Module::delete_pages');

    $routes->add('sliders', 'admin\Module::sliders');
    $routes->add('add_slider', 'admin\Module::add_slider');
    $routes->add('add_slider/(:num)', 'admin\Module::add_slider/$1');
    $routes->post('delete_slider','admin\Module::delete_slider');

});

///////////////

// MEDIA Controller

$routes->get('admin/blogs','admin\Media::blogs');
$routes->match(['get', 'post'], 'admin/add_blog', 'admin\Media::add_blog');
$routes->match(['get', 'post'], 'admin/add_blog/(:num)', 'admin\Media::add_blog/$1');
$routes->post('admin/delete_blogs','admin\Media::delete_blogs');


$routes->get('admin/blog_category','admin\Media::blog_category');
$routes->match(['get', 'post'], 'admin/add_blog_category', 'admin\Media::add_blog_category');
$routes->match(['get', 'post'], 'admin/add_blog_category/(:num)', 'admin\Media::add_blog_category/$1');
$routes->post('admin/delete_blog_category','admin\Media::delete_blog_category');


$routes->get('admin/media','admin\Media::media');
$routes->match(['get', 'post'], 'admin/add_media', 'admin\Media::add_media');
$routes->match(['get', 'post'], 'admin/add_media/(:num)', 'admin\Media::add_media/$1');
$routes->post('admin/delete_media','admin\Media::delete_media');


$routes->get('admin/media_category','admin\Media::media_category');
$routes->match(['get', 'post'], 'admin/add_media_category', 'admin\Media::add_media_category');
$routes->match(['get', 'post'], 'admin/add_media_category/(:num)', 'admin\Media::add_media_category/$1');
$routes->post('admin/delete_media_category','admin\Media::delete_media_category');

//research_heading
$routes->get('admin/research_heading','admin\Cms::research_heading');
$routes->match(['get', 'post'], 'admin/add_research_heading', 'admin\Cms::add_research_heading');
$routes->match(['get', 'post'], 'admin/add_research_heading/(:num)', 'admin\Cms::add_research_heading/$1');

$routes->get('admin/research_action','admin\Cms::research_action');
$routes->match(['get', 'post'], 'admin/add_research_action', 'admin\Cms::add_research_action');
$routes->match(['get', 'post'], 'admin/add_research_action/(:num)', 'admin\Cms::add_research_action/$1');
$routes->post('admin/delete_research_action','admin\Cms::delete_research_action');

$routes->get('admin/research_story','admin\Cms::research_story');
$routes->match(['get', 'post'], 'admin/add_research_story', 'admin\Cms::add_research_story');
$routes->match(['get', 'post'], 'admin/add_research_story/(:num)', 'admin\Cms::add_research_story/$1');
$routes->post('admin/delete_research_story','admin\Cms::delete_research_story');

$routes->get('admin/research_drug_discovery','admin\Cms::research_drug_discovery');
$routes->match(['get', 'post'], 'admin/add_research_drug_discovery', 'admin\Cms::add_research_drug_discovery');
$routes->match(['get', 'post'], 'admin/add_research_drug_discovery/(:num)', 'admin\Cms::add_research_drug_discovery/$1');
$routes->post('admin/delete_research_drug_discovery','admin\Cms::delete_research_drug_discovery');



//kindergarden_heading
$routes->get('admin/kindergarden_heading','admin\Cms::kindergarden_heading');
$routes->match(['get', 'post'], 'admin/add_kindergarden_heading', 'admin\Cms::add_kindergarden_heading');
$routes->match(['get', 'post'], 'admin/add_kindergarden_heading/(:num)', 'admin\Cms::add_kindergarden_heading/$1');
/////////CMS CONTROLLER
$routes->get('admin/about_heading','admin\Cms::about_heading');
$routes->match(['get', 'post'], 'admin/add_about_heading', 'admin\Cms::add_about_heading');
$routes->match(['get', 'post'], 'admin/add_about_heading/(:num)', 'admin\Cms::add_about_heading/$1');
//about_mission
$routes->get('admin/about_mission','admin\Cms::about_mission');
$routes->match(['get', 'post'], 'admin/add_about_mission', 'admin\Cms::add_about_mission');
$routes->match(['get', 'post'], 'admin/add_about_mission/(:num)', 'admin\Cms::add_about_mission/$1');
$routes->post('admin/delete_about_mission','admin\Cms::delete_about_mission');
//about_core_value
$routes->get('admin/about_core_value','admin\Cms::about_core_value');
$routes->match(['get', 'post'], 'admin/add_about_core_value', 'admin\Cms::add_about_core_value');
$routes->match(['get', 'post'], 'admin/add_about_core_value/(:num)', 'admin\Cms::add_about_core_value/$1');
$routes->post('admin/delete_about_core_value','admin\Cms::delete_about_core_value');
//about_innovation
$routes->get('admin/about_innovation','admin\Cms::about_innovation');
$routes->match(['get', 'post'], 'admin/add_about_innovation', 'admin\Cms::add_about_innovation');
$routes->match(['get', 'post'], 'admin/add_about_innovation/(:num)', 'admin\Cms::add_about_innovation/$1');
$routes->post('admin/delete_about_innovation','admin\Cms::delete_about_innovation');
//global_presence
$routes->get('admin/global_presence','admin\Cms::global_presence');
$routes->match(['get', 'post'], 'admin/add_global_presence', 'admin\Cms::add_global_presence');
$routes->match(['get', 'post'], 'admin/add_global_presence/(:num)', 'admin\Cms::add_global_presence/$1');
$routes->post('admin/delete_global_presence','admin\Cms::delete_global_presence');
//milestones
$routes->get('admin/milestones','admin\Cms::milestones');
$routes->match(['get', 'post'], 'admin/add_milestones', 'admin\Cms::add_milestones');
$routes->match(['get', 'post'], 'admin/add_milestones/(:num)', 'admin\Cms::add_milestones/$1');
$routes->post('admin/delete_milestones','admin\Cms::delete_milestones');
// catalogue_category
$routes->get('admin/catalogue_category','admin\Cms::catalogue_category');
$routes->match(['get', 'post'], 'admin/add_catalogue_category', 'admin\Cms::add_catalogue_category');
$routes->match(['get', 'post'], 'admin/add_catalogue_category/(:num)', 'admin\Cms::add_catalogue_category/$1');
$routes->post('admin/delete_catalogue_category','admin\Cms::delete_catalogue_category');
// catalogues
$routes->get('admin/catalogues','admin\Cms::catalogues');
$routes->match(['get', 'post'], 'admin/add_catalogues', 'admin\Cms::add_catalogues');
$routes->match(['get', 'post'], 'admin/add_catalogues/(:num)', 'admin\Cms::add_catalogues/$1');
$routes->post('admin/delete_catalogues','admin\Cms::delete_catalogues');
//Smart Galarie
$routes->get('admin/smart_galarie','admin\cms::smart_galarie');
$routes->match(['get', 'post'], 'admin/add_smart_galarie', 'admin\cms::add_smart_galarie');
$routes->match(['get', 'post'], 'admin/add_smart_galarie/(:num)', 'admin\cms::add_smart_galarie/$1');
$routes->post('admin/delete_smart_galarie','admin\cms::delete_smart_galarie');


//kindergarden_category
$routes->get('admin/kindergarden_category','admin\Cms::kindergarden_category');
$routes->match(['get', 'post'], 'admin/add_kindergarden_category', 'admin\Cms::add_kindergarden_category');
$routes->match(['get', 'post'], 'admin/add_kindergarden_category/(:num)', 'admin\Cms::add_kindergarden_category/$1');
$routes->post('admin/delete_kindergarden_category','admin\Cms::delete_kindergarden_category');

//sustainability_category
$routes->get('admin/cbsc_disclosures','admin\Cms::cbsc_disclosures');
$routes->match(['get', 'post'], 'admin/add_cbsc_disclosures', 'admin\Cms::add_cbsc_disclosures');
$routes->match(['get', 'post'], 'admin/add_cbsc_disclosures/(:num)', 'admin\Cms::add_cbsc_disclosures/$1');
$routes->post('admin/delete_cbsc_disclosures','admin\Cms::delete_cbsc_disclosures');

//sustainability_category
$routes->get('admin/sustainability_category','admin\Cms::sustainability_category');
$routes->match(['get', 'post'], 'admin/add_sustainability_category', 'admin\Cms::add_sustainability_category');
$routes->match(['get', 'post'], 'admin/add_sustainability_category/(:num)', 'admin\Cms::add_sustainability_category/$1');
$routes->post('admin/delete_sustainability_category','admin\Cms::delete_sustainability_category');



//sustainability_project
$routes->get('admin/sustainability_project','admin\Cms::sustainability_project');
$routes->match(['get', 'post'], 'admin/add_sustainability_project', 'admin\Cms::add_sustainability_project');
$routes->match(['get', 'post'], 'admin/add_sustainability_project/(:num)', 'admin\Cms::add_sustainability_project/$1');
$routes->post('admin/delete_sustainability_project','admin\Cms::delete_sustainability_project');
//sustainability_gallery
$routes->get('admin/sustainability_gallery','admin\Cms::sustainability_gallery');
$routes->match(['get', 'post'], 'admin/add_sustainability_gallery', 'admin\Cms::add_sustainability_gallery');
$routes->match(['get', 'post'], 'admin/add_sustainability_gallery/(:num)', 'admin\Cms::add_sustainability_gallery/$1');
$routes->post('admin/delete_sustainability_gallery','admin\Cms::delete_sustainability_gallery');
//sustainability_heading
$routes->get('admin/sustainability_heading','admin\Cms::sustainability_heading');
$routes->match(['get', 'post'], 'admin/add_sustainability_heading', 'admin\Cms::add_sustainability_heading');
$routes->match(['get', 'post'], 'admin/add_sustainability_heading/(:num)', 'admin\Cms::add_sustainability_heading/$1');
//leadership_heading
$routes->get('admin/leadership_heading','admin\Cms::leadership_heading');
$routes->match(['get', 'post'], 'admin/add_leadership_heading', 'admin\Cms::add_leadership_heading');
$routes->match(['get', 'post'], 'admin/add_leadership_heading/(:num)', 'admin\Cms::add_leadership_heading/$1');


//dealer
$routes->get('admin/contact_info','admin\Cms::contact_info');
$routes->match(['get', 'post'], 'admin/add_contact_info', 'admin\Cms::add_contact_info');
$routes->match(['get', 'post'], 'admin/add_contact_info/(:num)', 'admin\Cms::add_contact_info/$1');
$routes->post('admin/delete_contact_info','admin\Cms::delete_contact_info');
//contact_heading
$routes->get('admin/contact_heading','admin\Cms::contact_heading');
$routes->match(['get', 'post'], 'admin/add_contact_heading', 'admin\Cms::add_contact_heading');
$routes->match(['get', 'post'], 'admin/add_contact_heading/(:num)', 'admin\Cms::add_contact_heading/$1');



// CAEERR CONTROLLER
//career_heading
$routes->get('admin/career_heading','admin\Career::career_heading');
$routes->match(['get', 'post'], 'admin/add_career_heading', 'admin\Career::add_career_heading');
$routes->match(['get', 'post'], 'admin/add_career_heading/(:num)', 'admin\Career::add_career_heading/$1');
//career_benefits
$routes->get('admin/career_benefits','admin\Career::career_benefits');
$routes->match(['get', 'post'], 'admin/add_career_benefits', 'admin\Career::add_career_benefits');
$routes->match(['get', 'post'], 'admin/add_career_benefits/(:num)', 'admin\Career::add_career_benefits/$1');
$routes->post('admin/delete_career_benefits','admin\Career::delete_career_benefits');
//life_heading
$routes->get('admin/life_heading','admin\Cms::life_heading');
$routes->match(['get', 'post'], 'admin/add_life_heading', 'admin\Cms::add_life_heading');
$routes->match(['get', 'post'], 'admin/add_life_heading/(:num)', 'admin\Cms::add_life_heading/$1');
//life_testimonial
$routes->get('admin/life_testimonial','admin\Cms::life_testimonial');
$routes->match(['get', 'post'], 'admin/add_life_testimonial', 'admin\Cms::add_life_testimonial');
$routes->match(['get', 'post'], 'admin/add_life_testimonial/(:num)', 'admin\Cms::add_life_testimonial/$1');
$routes->post('admin/delete_life_testimonial','admin\Cms::delete_life_testimonial');


//
//life_testimonial
$routes->get('admin/life_testimonial','admin\Cms::life_testimonial');
$routes->match(['get', 'post'], 'admin/add_life_testimonial', 'admin\Cms::add_life_testimonial');
$routes->match(['get', 'post'], 'admin/add_life_testimonial/(:num)', 'admin\Cms::add_life_testimonial/$1');
$routes->post('admin/delete_life_testimonial','admin\Cms::delete_life_testimonial');

//galleries
$routes->get('admin/careergalleries','admin\Career::careergalleries');
$routes->match(['get', 'post'], 'admin/add_careergalleries', 'admin\Career::add_careergalleries');
$routes->match(['get', 'post'], 'admin/add_careergalleries/(:num)', 'admin\Career::add_careergalleries/$1');
$routes->post('admin/delete_careergalleries','admin\Career::delete_careergalleries');
//career_core_value
$routes->get('admin/career_core_value','admin\Career::career_core_value');
$routes->match(['get', 'post'], 'admin/add_career_core_value', 'admin\Career::add_career_core_value');
$routes->match(['get', 'post'], 'admin/add_career_core_value/(:num)', 'admin\Career::add_career_core_value/$1');
$routes->post('admin/delete_career_core_value','admin\Career::delete_career_core_value');



$routes->get('admin/careers','admin\Career::careers');
$routes->match(['get', 'post'], 'admin/add_career', 'admin\Career::add_career');
$routes->match(['get', 'post'], 'admin/add_career/(:num)', 'admin\Career::add_career/$1');
$routes->post('admin/delete_careers','admin\Career::delete_careers');

$routes->get('admin/career_category','admin\Career::career_category');
$routes->match(['get', 'post'], 'admin/add_career_category', 'admin\Career::add_career_category');
$routes->match(['get', 'post'], 'admin/add_career_category/(:num)', 'admin\Career::add_career_category/$1');
$routes->post('admin/delete_career_category','admin\Career::delete_career_category');

$routes->get('admin/career_location','admin\Career::career_location');
$routes->match(['get', 'post'], 'admin/add_career_location', 'admin\Career::add_career_location');
$routes->match(['get', 'post'], 'admin/add_career_location/(:num)', 'admin\Career::add_career_location/$1');
$routes->post('admin/delete_career_location','admin\Career::delete_career_location');


$routes->match(['get', 'post'], 'admin/career_enquiry', 'admin\Career::career_enquiry');
$routes->post('admin/delete_career_enquiry','admin\Career::delete_career_enquiry');

// ENQUIRY CONTROLLER

$routes->match(['get', 'post'], 'admin/enquiry', 'admin\Enquiry::enquiry');
$routes->post('admin/delete_enquiry','admin\Enquiry::delete_enquiry');
//product_purchase_enquiry
$routes->match(['get', 'post'], 'admin/product_purchase_enquiry', 'admin\Enquiry::product_purchase_enquiry');
$routes->post('admin/delete_product_purchase_enquiry','admin\Enquiry::delete_product_purchase_enquiry');

//product_heading
$routes->get('admin/product_heading','admin\Cms::product_heading');
$routes->match(['get', 'post'], 'admin/add_product_heading', 'admin\Cms::add_product_heading');
$routes->match(['get', 'post'], 'admin/add_product_heading/(:num)', 'admin\Cms::add_product_heading/$1');

//PRODUCT CONTROLLER
//product_category
$routes->get('admin/product_category','admin\Product::product_category');
$routes->match(['get', 'post'], 'admin/add_product_category', 'admin\Product::add_product_category');
$routes->match(['get', 'post'], 'admin/add_product_category/(:num)', 'admin\Product::add_product_category/$1');
$routes->post('admin/delete_product_category','admin\Product::delete_product_category');

//product OPtion
$routes->get('admin/product_option','admin\Product::product_option');
$routes->match(['get', 'post'], 'admin/add_product_option', 'admin\Product::add_product_option');
$routes->match(['get', 'post'], 'admin/add_product_option/(:num)', 'admin\Product::add_product_option/$1');
$routes->post('admin/delete_product_option','admin\Product::delete_product_option');


//product_subcategory
$routes->get('admin/product_subcategory','admin\Product::product_subcategory');
$routes->match(['get', 'post'], 'admin/add_product_subcategory', 'admin\Product::add_product_subcategory');
$routes->match(['get', 'post'], 'admin/add_product_subcategory/(:num)', 'admin\Product::add_product_subcategory/$1');
$routes->post('admin/delete_product_subcategory','admin\Product::delete_product_subcategory');


$routes->match(['get', 'post'], 'admin/getSubCategoryViaCategoryId', 'admin\Product::getSubCategoryViaCategoryId');
$routes->match(['get', 'post'], 'admin/getTabListViaCategoryId', 'admin\Product::getTabListViaCategoryId');
$routes->match(['get', 'post'], 'admin/getSubTabListViaTabId', 'admin\Product::getSubTabListViaTabId');
$routes->match(['get', 'post'], 'admin/getSubOption', 'admin\Product::getSubOption');
$routes->match(['get', 'post'], 'admin/getCountry', 'admin\Product::getCountry');


//product
$routes->get('admin/product','admin\Product::product');
$routes->match(['get', 'post'], 'admin/add_product', 'admin\Product::add_product');
$routes->match(['get', 'post'], 'admin/add_product/(:num)', 'admin\Product::add_product/$1');
$routes->post('admin/delete_product','admin\Product::delete_product');


//product Import
$routes->match(['get','post'],'admin/import_product','admin\Product::import_product');
$routes->match(['get','post'],'admin/import_product_specification','admin\Product::import_product_specification');
$routes->match(['get','post'],'admin/import_product_variation','admin\Product::import_product_variation');

//upload image
$routes->get('admin/all_images','admin\Product::all_images');
$routes->match(['get', 'post'], 'admin/add_images', 'admin\Product::add_images');

// tec search 

$routes->get('tc-search','Frontend::tc_search');


if (is_file(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}



