<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// ---------------------------------------------------------------
// DEFAULT
// ---------------------------------------------------------------
$routes->get('/', 'Auth::index');

// ---------------------------------------------------------------
// AUTH
// ---------------------------------------------------------------
$routes->get('login',  'Auth::index');
$routes->post('login', 'Auth::login');
$routes->get('logout', 'Auth::logout');

// ---------------------------------------------------------------
// ADMIN ROUTES (protected by AdminFilter)
// ---------------------------------------------------------------
$routes->group('admin', ['filter' => 'AdminFilter'], function ($routes) {

    $routes->get('dashboard', 'Admin\Dashboard::index');

    // Departments
    $routes->get('departments',              'Admin\Departments::index');
    $routes->post('departments/store',       'Admin\Departments::store');
    $routes->post('departments/delete/(:num)', 'Admin\Departments::delete/$1');

    // Contacts (backed by Users controller)
    $routes->get('contacts',                'Admin\Users::index');
    $routes->get('contacts/create',         'Admin\Users::create');
    $routes->post('contacts/store',         'Admin\Users::store');
    $routes->get('contacts/edit/(:num)',    'Admin\Users::edit/$1');
    $routes->post('contacts/update/(:num)', 'Admin\Users::update/$1');
    $routes->post('contacts/delete/(:num)', 'Admin\Users::delete/$1');

    // Messages
    $routes->get('messages',             'Admin\Messages::index');
    $routes->get('messages/compose',     'Admin\Messages::compose');
    $routes->post('messages/send',       'Admin\Messages::send');

    // Notifications
    $routes->get('notifications',        'Admin\Notifications::index');
    $routes->get('notifications/create', 'Admin\Notifications::create');
    $routes->post('notifications/send',  'Admin\Notifications::send');
    $routes->get('notifications/poll',   'Admin\Notifications::poll');

    // Audit Logs
    $routes->get('audit-logs',           'Admin\AuditLogs::index');
    $routes->get('audit-logs/download',  'Admin\AuditLogs::download');

    // Profile
    $routes->get('profile',              'Admin\Profile::index');
    $routes->post('profile/update',      'Admin\Profile::update');

    // Chat
    $routes->get('chat',                 'Admin\Chat::index');
    $routes->get('chat/(:num)',          'Admin\Chat::room/$1');
    $routes->post('chat/send',           'Admin\Chat::send');
    $routes->get('chat/poll/(:num)',     'Admin\Chat::poll/$1');
});

// ---------------------------------------------------------------
// USER ROUTES (protected by UserFilter)
// ---------------------------------------------------------------
$routes->group('user', ['filter' => 'UserFilter'], function ($routes) {

    $routes->get('dashboard',            'User\Dashboard::index');

    // Contacts
    $routes->get('contacts',             'User\Contacts::index');
    $routes->get('contacts/view/(:num)', 'User\Contacts::view/$1');

    // Notifications
    $routes->get('notifications',                      'User\Notifications::index');
    $routes->post('notifications/read/(:num)',          'User\Notifications::markRead/$1');
    $routes->post('notifications/read-all',            'User\Notifications::markAllRead');
    $routes->post('notifications/delete/(:num)',        'User\Notifications::delete/$1');
    $routes->post('notifications/clear',               'User\Notifications::clearAll');
    $routes->get('notifications/poll',                 'User\Notifications::poll');

    // Messages
    $routes->get('messages',             'User\Messages::index');

    // Chat
    $routes->get('chat',                 'User\Chat::index');
    $routes->get('chat/(:num)',          'User\Chat::room/$1');
    $routes->post('chat/send',           'User\Chat::send');
    $routes->get('chat/poll/(:num)',     'User\Chat::poll/$1');

    // Profile
    $routes->get('profile',              'User\Profile::index');
    $routes->post('profile/update',      'User\Profile::update');
});
