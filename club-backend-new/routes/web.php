<?php

use Illuminate\Support\Facades\Route;

// Serve the main frontend application
Route::get('/', function () {
    return response()->file(public_path('home.html'));
});

// Frontend routes - serve HTML files from public directory
Route::get('/home', function () {
    return response()->file(public_path('home.html'));
});

Route::get('/login', function () {
    return response()->file(public_path('login.html'));
});

Route::get('/register', function () {
    return response()->file(public_path('register.html'));
});

Route::get('/payment', function () {
    return response()->file(public_path('payment.html'));
});

Route::get('/dashboard', function () {
    return response()->file(public_path('dashboard.html'));
});

Route::get('/admin', function () {
    return response()->file(public_path('admin_dashboard.html'));
});

Route::get('/admin_dashboard', function () {
    return response()->file(public_path('admin_dashboard.html'));
});

Route::get('/manage_activities', function () {
    return response()->file(public_path('manage_activities.html'));
});

Route::get('/manage_user', function () {
    return response()->file(public_path('manage_user.html'));
});

Route::get('/test-frontend', function () {
    return response()->file(public_path('test.html'));
});

// Simple test routes
Route::get('/test', function () {
    return 'Test route working!';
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
