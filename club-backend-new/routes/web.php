<?php

use Illuminate\Support\Facades\Route;

// Serve the main frontend application
Route::get('/', function () {
    return file_get_contents(public_path('home.html'));
});

// Frontend routes - serve HTML files from public directory
Route::get('/home', function () {
    return file_get_contents(public_path('home.html'));
});

Route::get('/login', function () {
    return file_get_contents(public_path('login.html'));
});

Route::get('/register', function () {
    return file_get_contents(public_path('register.html'));
});

Route::get('/payment', function () {
    return file_get_contents(public_path('payment.html'));
});

Route::get('/dashboard', function () {
    return file_get_contents(public_path('dashboard.html'));
});

Route::get('/admin', function () {
    return file_get_contents(public_path('admin_dashboard.html'));
});

Route::get('/admin_dashboard', function () {
    return file_get_contents(public_path('admin_dashboard.html'));
});

Route::get('/test-frontend', function () {
    return file_get_contents(public_path('test.html'));
});

// Legacy routes for testing
Route::get('/test', function () {
    return 'Simple test route working!';
});

Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'message' => 'Laravel is running',
        'timestamp' => now(),
        'environment' => app()->environment(),
        'php_version' => phpversion(),
        'laravel_version' => app()->version()
    ]);
});
