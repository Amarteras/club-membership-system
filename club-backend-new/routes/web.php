<?php

use Illuminate\Support\Facades\Route;

// Simple test route
Route::get('/simple-test', function () {
    return '<h1>Laravel is working!</h1><p>Environment: ' . app()->environment() . '</p><p>Current time: ' . now() . '</p>';
});

// Serve the main frontend application
Route::get('/', function () {
    return '<h1>Frontend Loading...</h1><p>This is a test to verify Laravel is working.</p><p><a href="/api/health">Check API Health</a></p>';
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

Route::get('/test-frontend', function () {
    return response()->file(public_path('test.html'));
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
