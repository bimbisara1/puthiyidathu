<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// -------------------------------------------------------------------------
// Auth routes — Auth\AuthController
// -------------------------------------------------------------------------
$routes->get('login',                       'Auth\AuthController::login');
$routes->post('login',                      'Auth\AuthController::loginPost');
$routes->get('register',                    'Auth\AuthController::register');
$routes->post('register',                   'Auth\AuthController::registerPost');
$routes->get('logout',                      'Auth\AuthController::logout');
$routes->get('forgot-password',             'Auth\AuthController::forgotPassword');
$routes->post('forgot-password',            'Auth\AuthController::forgotPasswordPost');
$routes->get('reset-password/(:segment)',   'Auth\AuthController::resetPassword/$1');
$routes->post('reset-password',             'Auth\AuthController::resetPasswordPost');
$routes->get('verify-otp',                  'Auth\AuthController::verifyOtp');
$routes->post('verify-otp',                 'Auth\AuthController::verifyOtp');

// -------------------------------------------------------------------------
// Media serving route — MediaController
// -------------------------------------------------------------------------
$routes->get('media/(:any)', 'MediaController::serve/$1');

// -------------------------------------------------------------------------
// Public routes — HomeController
// -------------------------------------------------------------------------
$routes->get('/',          'Home\HomeController::index');
$routes->get('about',      'Home\HomeController::about');
$routes->get('events',     'Home\HomeController::events');
$routes->get('contact',    'Home\HomeController::contact');
$routes->post('contact',   'Home\HomeController::contactPost');
$routes->post('newsletter','Home\HomeController::newsletter');

// -------------------------------------------------------------------------
// Public routes — VazhipadController
// -------------------------------------------------------------------------
$routes->get('vazhipads',            'Vazhipad\VazhipadController::index');
$routes->get('vazhipads/search',     'Vazhipad\VazhipadController::search');
$routes->get('vazhipads/by-devotee', 'Vazhipad\VazhipadController::byDevotee');
$routes->get('vazhipads/(:segment)', 'Vazhipad\VazhipadController::detail/$1');

// -------------------------------------------------------------------------
// Booking routes — BookingController
// -------------------------------------------------------------------------
$routes->get('booking/cart',                    'Booking\BookingController::cart');
$routes->post('booking/cart/add',               'Booking\BookingController::addToCart');
$routes->post('booking/cart/remove',            'Booking\BookingController::removeFromCart');
$routes->post('booking/cart/update',            'Booking\BookingController::updateCart');
$routes->post('booking/cart/offering/add',      'Booking\BookingController::addOffering');
$routes->post('booking/cart/offering/remove',   'Booking\BookingController::removeOffering');
$routes->get('booking/checkout',                'Booking\BookingController::checkout');
$routes->post('booking/confirm',                'Booking\BookingController::confirm');
$routes->post('booking/confirm-direct',         'Booking\BookingController::confirmDirect');
$routes->get('booking/success/(:segment)',      'Booking\BookingController::success/$1');
$routes->get('my-bookings',                     'Booking\BookingController::myBookings');
$routes->get('my-bookings/(:num)/receipt',      'Booking\BookingController::downloadReceipt/$1');
$routes->get('my-bookings/(:num)',              'Booking\BookingController::bookingDetail/$1');

// -------------------------------------------------------------------------
// User profile routes — ProfileController
// -------------------------------------------------------------------------
$routes->get('dashboard',       'User\ProfileController::dashboard');
$routes->get('profile',         'User\ProfileController::profile');
$routes->post('profile',        'User\ProfileController::updateProfile');
$routes->post('profile/email',  'User\ProfileController::updateEmail');
$routes->get('my-donations',    'User\ProfileController::donations');

// -------------------------------------------------------------------------
// Donation routes — DonationController
// -------------------------------------------------------------------------
$routes->get('donate',                      'Donation\DonationController::index');
$routes->post('donate',                     'Donation\DonationController::store');
$routes->post('donate/callback',            'Donation\DonationController::paymentCallback');
$routes->get('donate/success/(:segment)',   'Donation\DonationController::success/$1');

// -------------------------------------------------------------------------
// Gallery routes — GalleryController
// -------------------------------------------------------------------------
$routes->get('gallery',             'Gallery\GalleryController::index');
$routes->get('gallery/(:segment)',  'Gallery\GalleryController::album/$1');

// -------------------------------------------------------------------------
// Monthly Pooja routes — MonthlyPoojaController
// -------------------------------------------------------------------------
$routes->get('monthly-pooja',             'MonthlyPooja\MonthlyPoojaController::index');
$routes->post('monthly-pooja/subscribe',  'MonthlyPooja\MonthlyPoojaController::subscribe');
$routes->get('monthly-pooja/calendar',    'MonthlyPooja\MonthlyPoojaController::calendar');

// -------------------------------------------------------------------------
// Notification routes — NotificationController
// -------------------------------------------------------------------------
$routes->get('notifications',                       'Notification\NotificationController::index');
$routes->post('notifications/(:num)/read',          'Notification\NotificationController::markRead/$1');
$routes->post('notifications/read-all',             'Notification\NotificationController::markAllRead');
$routes->get('notifications/count',                 'Notification\NotificationController::unreadCount');

// -------------------------------------------------------------------------
// Temple Admin routes — Admin\TempleAdmin\*
// -------------------------------------------------------------------------
$routes->group('temple-admin', ['filter' => 'role:temple_admin,super_admin'], function($routes) {
    $routes->get('/', 'Admin\TempleAdmin\DashboardController::index');
    // Bookings
    $routes->get('bookings', 'Admin\TempleAdmin\BookingController::index');
    $routes->get('bookings/create', 'Admin\TempleAdmin\BookingController::create');
    $routes->post('bookings', 'Admin\TempleAdmin\BookingController::store');
    $routes->get('bookings/(:num)', 'Admin\TempleAdmin\BookingController::detail/$1');
    $routes->get('bookings/(:num)/approve', 'Admin\TempleAdmin\BookingController::approve/$1');
    $routes->get('bookings/(:num)/reject', 'Admin\TempleAdmin\BookingController::reject/$1');
    // Devotees
    $routes->get('devotees', 'Admin\TempleAdmin\DevoteeController::index');
    $routes->get('devotees/(:num)/edit', 'Admin\TempleAdmin\DevoteeController::edit/$1');
    $routes->post('devotees/(:num)', 'Admin\TempleAdmin\DevoteeController::update/$1');
    // Donations
    $routes->get('donations', 'Admin\TempleAdmin\DonationController::index');
    $routes->get('donations/create', 'Admin\TempleAdmin\DonationController::create');
    $routes->post('donations', 'Admin\TempleAdmin\DonationController::store');
});

// -------------------------------------------------------------------------
// Super Admin routes — Admin\SuperAdmin\*
// -------------------------------------------------------------------------
$routes->group('admin', ['filter' => 'role:super_admin'], function($routes) {
    // Dashboard
    $routes->get('/', 'Admin\SuperAdmin\DashboardController::index');
    $routes->get('chart-data', 'Admin\SuperAdmin\DashboardController::chartData');

    // Temple Admins CRUD
    $routes->get('temple-admins', 'Admin\SuperAdmin\TempleAdminController::index');
    $routes->get('temple-admins/create', 'Admin\SuperAdmin\TempleAdminController::create');
    $routes->post('temple-admins', 'Admin\SuperAdmin\TempleAdminController::store');
    $routes->get('temple-admins/(:num)/edit', 'Admin\SuperAdmin\TempleAdminController::edit/$1');
    $routes->put('temple-admins/(:num)', 'Admin\SuperAdmin\TempleAdminController::update/$1');
    $routes->post('temple-admins/(:num)', 'Admin\SuperAdmin\TempleAdminController::update/$1'); // fallback
    $routes->get('temple-admins/(:num)/deactivate', 'Admin\SuperAdmin\TempleAdminController::deactivate/$1');
    $routes->get('temple-admins/(:num)/delete', 'Admin\SuperAdmin\TempleAdminController::delete/$1');

    // Devotees CRUD
    $routes->get('devotees', 'Admin\SuperAdmin\DevoteeAdminController::index');
    $routes->get('devotees/create', 'Admin\SuperAdmin\DevoteeAdminController::create');
    $routes->post('devotees', 'Admin\SuperAdmin\DevoteeAdminController::store');
    $routes->get('devotees/(:num)/edit', 'Admin\SuperAdmin\DevoteeAdminController::edit/$1');
    $routes->put('devotees/(:num)', 'Admin\SuperAdmin\DevoteeAdminController::update/$1');
    $routes->post('devotees/(:num)', 'Admin\SuperAdmin\DevoteeAdminController::update/$1'); // fallback
    $routes->get('devotees/(:num)/delete', 'Admin\SuperAdmin\DevoteeAdminController::delete/$1');

    // Vazhipads CRUD
    $routes->get('vazhipads', 'Admin\SuperAdmin\VazhipadAdminController::index');
    $routes->get('vazhipads/create', 'Admin\SuperAdmin\VazhipadAdminController::create');
    $routes->post('vazhipads', 'Admin\SuperAdmin\VazhipadAdminController::store');
    $routes->get('vazhipads/(:num)/edit', 'Admin\SuperAdmin\VazhipadAdminController::edit/$1');
    $routes->put('vazhipads/(:num)', 'Admin\SuperAdmin\VazhipadAdminController::update/$1');
    $routes->post('vazhipads/(:num)', 'Admin\SuperAdmin\VazhipadAdminController::update/$1'); // fallback
    $routes->get('vazhipads/(:num)/delete', 'Admin\SuperAdmin\VazhipadAdminController::delete/$1');

    // Bookings
    $routes->get('bookings', 'Admin\SuperAdmin\BookingAdminController::index');
    $routes->get('bookings/(:num)', 'Admin\SuperAdmin\BookingAdminController::detail/$1');
    $routes->get('bookings/(:num)/approve', 'Admin\SuperAdmin\BookingAdminController::approve/$1');
    $routes->get('bookings/(:num)/reject', 'Admin\SuperAdmin\BookingAdminController::reject/$1');

    // Donations
    $routes->get('donations', 'Admin\SuperAdmin\DonationAdminController::index');
    $routes->get('donations/(:num)', 'Admin\SuperAdmin\DonationAdminController::detail/$1');

    // Gallery
    $routes->get('gallery', 'Admin\SuperAdmin\GalleryAdminController::index');
    $routes->get('gallery/create-album', 'Admin\SuperAdmin\GalleryAdminController::createAlbum');
    $routes->post('gallery/store-album', 'Admin\SuperAdmin\GalleryAdminController::storeAlbum');
    $routes->get('gallery/(:num)/edit', 'Admin\SuperAdmin\GalleryAdminController::editAlbum/$1');
    $routes->put('gallery/(:num)', 'Admin\SuperAdmin\GalleryAdminController::updateAlbum/$1');
    $routes->post('gallery/(:num)', 'Admin\SuperAdmin\GalleryAdminController::updateAlbum/$1'); // fallback
    $routes->get('gallery/(:num)/delete', 'Admin\SuperAdmin\GalleryAdminController::deleteAlbum/$1');
    $routes->post('gallery/(:num)/upload', 'Admin\SuperAdmin\GalleryAdminController::uploadImages/$1');
    $routes->get('gallery/image/(:num)/delete', 'Admin\SuperAdmin\GalleryAdminController::deleteImage/$1');

    // Monthly Pooja
    $routes->get('monthly-pooja', 'Admin\SuperAdmin\MonthlyPoojaAdminController::index');
    $routes->get('monthly-pooja/create', 'Admin\SuperAdmin\MonthlyPoojaAdminController::create');
    $routes->post('monthly-pooja', 'Admin\SuperAdmin\MonthlyPoojaAdminController::store');
    $routes->get('monthly-pooja/(:num)/edit', 'Admin\SuperAdmin\MonthlyPoojaAdminController::edit/$1');
    $routes->put('monthly-pooja/(:num)', 'Admin\SuperAdmin\MonthlyPoojaAdminController::update/$1');
    $routes->post('monthly-pooja/(:num)', 'Admin\SuperAdmin\MonthlyPoojaAdminController::update/$1'); // fallback
    $routes->get('monthly-pooja/(:num)/deactivate', 'Admin\SuperAdmin\MonthlyPoojaAdminController::deactivate/$1');
    $routes->get('monthly-pooja/(:num)/delete', 'Admin\SuperAdmin\MonthlyPoojaAdminController::delete/$1');

    // Content Management
    $routes->get('content/sliders', 'Admin\SuperAdmin\ContentAdminController::sliders');
    $routes->post('content/sliders/store', 'Admin\SuperAdmin\ContentAdminController::storeSlider');
    $routes->get('content/sliders/(:num)/delete', 'Admin\SuperAdmin\ContentAdminController::deleteSlider/$1');
    $routes->get('content/testimonials', 'Admin\SuperAdmin\ContentAdminController::testimonials');
    $routes->post('content/testimonials/store', 'Admin\SuperAdmin\ContentAdminController::storeTestimonial');
    $routes->get('content/testimonials/(:num)/delete', 'Admin\SuperAdmin\ContentAdminController::deleteTestimonial/$1');
    $routes->get('content/events', 'Admin\SuperAdmin\ContentAdminController::events');
    $routes->post('content/events/store', 'Admin\SuperAdmin\ContentAdminController::storeEvent');
    $routes->get('content/events/(:num)/delete', 'Admin\SuperAdmin\ContentAdminController::deleteEvent/$1');

    // Settings
    $routes->get('settings', 'Admin\SuperAdmin\SettingsController::index');
    $routes->post('settings', 'Admin\SuperAdmin\SettingsController::update');

    // Reports
    $routes->get('reports', 'Admin\SuperAdmin\ReportController::index');
    $routes->get('reports/bookings/export-pdf', 'Admin\SuperAdmin\ReportController::exportBookingsPdf');
    $routes->get('reports/bookings/export-excel', 'Admin\SuperAdmin\ReportController::exportBookingsExcel');
    $routes->get('reports/donations/export-pdf', 'Admin\SuperAdmin\ReportController::exportDonationsPdf');
    $routes->get('reports/donations/export-excel', 'Admin\SuperAdmin\ReportController::exportDonationsExcel');
});
