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
$routes->setDefaultController('Publiccontroller');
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
$routes->get('/', 'Publiccontroller::index');
$routes->get('/auth', 'AuthController::index');
$routes->post('/auth', 'AuthController::index');
$routes->get('/logout', 'AuthController::logout');
$routes->set404Override('App\Controllers\Errors::show404');

$routes->post('ckeditor/upload', 'Ckeditor::upload');


$routes->get('extra_curriculum', 'Publiccontroller::list_courses');
$routes->get('extra_curriculum/(:any)', 'Publiccontroller::view_course/$1');

$routes->get('news', 'Publiccontroller::list_news');
$routes->get('news/(:any)', 'Publiccontroller::view_news/$1');

$routes->get('faculties', 'Publiccontroller::staff');


$routes->get("the_founder", "Publiccontroller::the_founder");
$routes->get('about', 'Publiccontroller::about');
$routes->get('gallery', 'Publiccontroller::gallery');
$routes->get('admission', 'Publiccontroller::admissions');
$routes->get('documents', 'Publiccontroller::documents');
$routes->get('events', 'Publiccontroller::events');
$routes->post('receive_messages', 'Publiccontroller::receive_messages');

$routes->post('subscribe', 'NewsletterController::subscribe');


$routes->get('verify-email/(:any)', 'NewsletterController::verify_email/$1');
$routes->get('verifypayment', 'Publiccontroller::verify_receipt');

$routes->post("promotion/list", "Publiccontroller::public_promotion_list");






// ========== ADMIN ACCESS ONLY ==========

$routes->group("", ['filter'=>'agentProtector'], function($routes){

// dashboard home 
$routes->get('/dashboard', 'Dashboard::index');

// category routes 
$routes->get('/dashboard/category', 'CategoryController::index');
$routes->post('/dashboard/category', 'CategoryController::index');
$routes->get('/dashboard/category/delete/(:any)', 'CategoryController::delete/$1');

// blog routes
$routes->get('/dashboard/blog', 'BlogController::index');
$routes->post('/dashboard/blog', 'BlogController::index');
$routes->get('/dashboard/edit/blog/(:any)', 'BlogController::edit/$1');
$routes->post('/dashboard/edit/blog/(:any)', 'BlogController::edit/$1');
$routes->get('/dashboard/delete/blog/(:any)', 'BlogController::delete/$1');



// blog routes
$routes->get('/dashboard/courses', 'CoursesController::index');
$routes->post('/dashboard/courses', 'CoursesController::index');
$routes->get('/dashboard/edit/courses/(:any)', 'CoursesController::edit/$1');
$routes->post('/dashboard/edit/courses/(:any)', 'CoursesController::edit/$1');
$routes->get('/dashboard/delete/courses/(:any)', 'CoursesController::delete/$1');
$routes->get('/dashboard/vocational_class_stud_list/(:num)/(:num)', 'CoursesController::vocational_class_stud_list/$1/$2');


// team members routes
$routes->get('/dashboard/team', 'TeamMemberController::index');
$routes->post('/dashboard/team', 'TeamMemberController::create');
$routes->get('/dashboard/team/edit/(:any)', 'TeamMemberController::edit/$1');
$routes->post('/dashboard/team/edit/(:any)', 'TeamMemberController::edit/$1');
$routes->get('/dashboard/team/delete/(:any)', 'TeamMemberController::delete/$1');



//StaffController
$routes->get('/dashboard/staff', 'StaffController::index');
$routes->post('/dashboard/staff', 'StaffController::index');
$routes->get('/dashboard/staff/edit/(:any)', 'StaffController::edit/$1');
$routes->post('/dashboard/staff/update/(:any)', 'StaffController::update/$1');
$routes->get('/dashboard/staff/delete/(:any)', 'StaffController::delete/$1');



// testimonials routes
$routes->get('/dashboard/testimonials', 'TestimonialsController::index');
$routes->post('/dashboard/testimonials', 'TestimonialsController::index');
$routes->get('/dashboard/edit/testimonials/(:any)', 'TestimonialsController::edit/$1');
$routes->post('/dashboard/edit/testimonials/(:any)', 'TestimonialsController::edit/$1');
$routes->get('/dashboard/delete/testimonials/(:any)', 'TestimonialsController::delete/$1');




$routes->get('/dashboard/gallery', 'GalleryController::index');
$routes->post('/dashboard/gallery/store', 'GalleryController::store');
$routes->get('/dashboard/delete/gallery/(:num)', 'GalleryController::delete/$1');


// events routes 
$routes->get('/dashboard/events', 'EventController::index');
$routes->post('/dashboard/events/create', 'EventController::create');
$routes->get('/dashboard/events/view/(:num)', 'EventController::view/$1');
$routes->post('/dashboard/events/update/(:num)', 'EventController::update/$1');
$routes->get('/dashboard/events/delete/(:num)', 'EventController::delete/$1');


$routes->get('/dashboard/documents', 'DocumentController::index');
$routes->get('/dashboard/documents/view/(:num)', 'DocumentController::view/$1');
$routes->post("/dashboard/documents/upload", 'DocumentController::upload');
$routes->get("/dashboard/documents/accessibility/(:num)", 'DocumentController::accessbility/$1');
$routes->get("/dashboard/documents/delete/(:num)", 'DocumentController::delete/$1');
$routes->get("/dashboard/documents/download/(:num)", 'DocumentController::download/$1');

$routes->get('/dashboard/students', 'StudentController::index');
$routes->post('/dashboard/student/store', 'StudentController::store');

$routes->post('/dashboard/students/update_stud/(:num)', 'StudentController::store_update/$1');


$routes->get('/dashboard/students', 'StudentController::index');
$routes->get('/dashboard/students/view/(:num)', 'StudentController::view/$1');
$routes->get('/dashboard/students/reject/(:num)', 'StudentController::reject/$1');
$routes->get('/dashboard/students/approve/(:num)', 'StudentController::approve/$1');
$routes->get('/dashboard/students/suspend/(:num)', 'StudentController::suspend/$1');
$routes->get('/dashboard/students/ntr/(:num)', 'StudentController::ntr/$1');


$routes->post('/dashboard/applicants/addNote/(:num)', 'NotesOnApplicants::addNote/$1');
$routes->get('/dashboard/applicants/deleteNote/(:num)', 'NotesOnApplicants::deleteNote/$1');


$routes->get('/dashboard/classes', 'ClassesController::index');
$routes->post('/dashboard/classes', 'ClassesController::index');
$routes->get('/dashboard/classes/(:num)/(:num)', 'ClassesController::view_a_class/$1/$2');
$routes->post('/dashboard/classe/balance/(:num)/(:num)', 'ClassesController::get_balance_list/$1/$2');
$routes->post('/dashboard/classes/generate_report', 'ClassesController::generate_report');


$routes->post('/dashboard/save_requirement/(:num)/(:num)', 'RequirementController::save_requirement/$1/$2');


$routes->post('/dashboard/payments/store', 'PaymentController::store');
$routes->post('/dashboard/payments/update/(:num)', 'PaymentController::store_update/$1');
$routes->post('/dashboard/payments/financial_report', 'PaymentController::financial_report');
$routes->post('/dashboard/payments/financial_report', 'PaymentController::financial_report');
$routes->get('/dashboard/payment/receipt/(:num)', 'PaymentController::receipt/$1');
$routes->post('/dashboard/payments/delete', 'PaymentController::delete_receipt');
$routes->get('/dashboard/requirement_payment_list/(:num)', 'PaymentController::requirement_payment_list/$1');

$routes->get('/dashboard/payment_log', 'PaymentController::payment_log');

$routes->post('/dashboard/mail_receipt', 'PaymentController::mail_receipt');


$routes->post('/dashboard/save_student_note', 'StudentFolderController::store');

$routes->get('dashboard/unreadMessages', 'MessagesController::unreadMessages');
$routes->get('dashboard/messages', 'MessagesController::index');
$routes->get('dashboard/messages/delete/(:num)', 'MessagesController::delete/$1');

$routes->post('dashboard/change_pin', 'PinController::change_pin');



$routes->get('dashboard/subscribers', 'NewsletterController::view_subscribers');
$routes->get('dashboard/subscribers/delete/(:num)', 'NewsletterController::delete_subscriber/$1');

$routes->post("/dashboard/promotion/create", "StudentPromotionController::create");
$routes->get("/dashboard/promotion/list/(:num)/(:num)", "StudentPromotionController::index/$1/$2");
$routes->get("/dashboard/promotion/delete/(:num)", "StudentPromotionController::delete/$1");

});
/*
 * --------------------------------------------------------------------
 * Additional Routing
 * --------------------------------------------------------------------
 *
 * There will often be times that you need additional routing and you
 * need it to be able to override any defaults in this file. Environment
 * based routes is one such time. require() additional route files here
 * to make that happen.
 *
 * You will have access to the $routes object within that file without
 * needing to reload it.
 */
if (is_file(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}
