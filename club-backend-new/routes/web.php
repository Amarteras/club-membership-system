<?php

use Illuminate\Support\Facades\Route;

// Serve the main frontend application
Route::get('/', function () {
    $filePath = public_path('home.html');
    if (file_exists($filePath)) {
        return response()->file($filePath);
    }
    return response()->json([
        'error' => 'File not found',
        'path' => $filePath,
        'public_path' => public_path(),
        'files' => array_slice(scandir(public_path()), 0, 10)
    ], 404);
});

// Frontend routes - serve HTML files from public directory
Route::get('/home', function () {
    $filePath = public_path('home.html');
    if (file_exists($filePath)) {
        return response()->file($filePath);
    }
    return response()->json(['error' => 'home.html not found', 'path' => $filePath], 404);
});

Route::get('/login', function () {
    $filePath = public_path('login.html');
    if (file_exists($filePath)) {
        return response()->file($filePath);
    }
    return response()->json(['error' => 'login.html not found', 'path' => $filePath], 404);
});

Route::get('/register', function () {
    $filePath = public_path('register.html');
    if (file_exists($filePath)) {
        return response()->file($filePath);
    }
    return response()->json(['error' => 'register.html not found', 'path' => $filePath], 404);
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
