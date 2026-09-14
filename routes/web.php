<?php

return [
    // ==========================================
    // KHÁCH HÀNG (CUSTOMER) & CHUNG
    // ==========================================
    '/' => [
        'controller' => 'MovieController',
        'method' => 'index'
    ],

    '/movies' => [
        'controller' => 'MovieController',
        'method' => 'movies'
    ],

    '/movie-detail' => [
        'controller' => 'MovieController',
        'method' => 'detail'
    ],

    '/showtimes' => [
        'controller' => 'ShowtimeController',
        'method' => 'index'
    ],

    '/seats' => [
        'controller' => 'SeatController',
        'method' => 'index'
    ],

    '/booking' => [
        'GET'  => ['controller' => 'BookingController', 'method' => 'index'],
        'POST' => ['controller' => 'BookingController', 'method' => 'store']
    ],

    '/history' => [
        'controller' => 'BookingController',
        'method' => 'history'
    ],

    '/promotions' => [
        'controller' => 'PromotionController',
        'method' => 'index'
    ],

    '/cinemas' => [
        'controller' => 'CinemaController',
        'method' => 'index'
    ],

    // ==========================================
    // XÁC THỰC (AUTHENTICATION)
    // ==========================================
    '/login' => [
        'GET'  => ['controller' => 'AuthController', 'method' => 'login'],
        'POST' => ['controller' => 'AuthController', 'method' => 'authenticate']
    ],

    '/register' => [
        'GET'  => ['controller' => 'CustomerController', 'method' => 'register'],
        'POST' => ['controller' => 'CustomerController', 'method' => 'store']
    ],

    '/logout' => [
        'controller' => 'AuthController',
        'method' => 'logout'
    ],

    // ==========================================
    // NHÂN VIÊN (STAFF)
    // ==========================================
    '/staff' => [
        'controller' => 'EmployeeController',
        'method' => 'index'
    ],

    '/staff/customers' => [
        'controller' => 'EmployeeController',
        'method' => 'customers'
    ],

    '/staff/bookings' => [
        'controller' => 'EmployeeController',
        'method' => 'bookings'
    ],

    '/staff/payment' => [
        'GET'  => ['controller' => 'PaymentController', 'method' => 'index'],
        'POST' => ['controller' => 'PaymentController', 'method' => 'store']
    ],

    '/staff/cancel-booking' => [
        'POST' => ['controller' => 'BookingController', 'method' => 'cancel']
    ],

    // ==========================================
    // QUẢN TRỊ VIÊN (ADMIN)
    // ==========================================
    '/admin' => [
        'controller' => 'AdminController',
        'method' => 'index'
    ],

    '/admin/movies' => [
        'GET'  => ['controller' => 'AdminController', 'method' => 'movies'],
        'POST' => ['controller' => 'AdminController', 'method' => 'createMovie']
    ],

    '/admin/showtimes' => [
        'GET'  => ['controller' => 'ShowtimeController', 'method' => 'admin'],
        'POST' => ['controller' => 'ShowtimeController', 'method' => 'create']
    ],

    '/admin/cinemas' => [
        'GET'  => ['controller' => 'AdminController', 'method' => 'cinemas'],
        'POST' => ['controller' => 'AdminController', 'method' => 'createCinema']
    ],

    '/admin/rooms' => [
        'GET'  => ['controller' => 'AdminController', 'method' => 'rooms'],
        'POST' => ['controller' => 'AdminController', 'method' => 'createRoom']
    ],

    '/admin/seats' => [
        'controller' => 'AdminController',
        'method' => 'seats'
    ],

    '/admin/promotions' => [
        'GET'  => ['controller' => 'AdminController', 'method' => 'promotions'],
        'POST' => ['controller' => 'AdminController', 'method' => 'createPromotion']
    ],

    '/admin/employees' => [
        'GET'  => ['controller' => 'AdminController', 'method' => 'employees'],
        'POST' => ['controller' => 'AdminController', 'method' => 'createEmployee']
    ],
];