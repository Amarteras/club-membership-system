<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return '<h1>Laravel is Working!</h1><p>Environment: ' . app()->environment() . '</p><p>Laravel Version: ' . app()->version() . '</p><p>PHP Version: ' . phpversion() . '</p>';
});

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
