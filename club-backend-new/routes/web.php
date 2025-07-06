<?php

use Illuminate\Support\Facades\Route;

// Simplest possible test route
Route::get('/', function () {
    return 'Laravel is working at: ' . now();
});

// Basic info route
Route::get('/info', function () {
    return [
        'status' => 'Laravel loaded successfully',
        'time' => now(),
        'env' => app()->environment(),
        'debug' => config('app.debug'),
        'php' => phpversion(),
        'laravel' => app()->version()
    ];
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

Route::get('/debug', function () {
    return response()->file(public_path('debug.html'));
});

// Diagnostic routes
Route::get('/debug/files', function () {
    $publicPath = public_path();
    $files = [];
    
    try {
        $files['public_path'] = $publicPath;
        $files['exists'] = file_exists($publicPath);
        $files['readable'] = is_readable($publicPath);
        $files['writable'] = is_writable($publicPath);
        
        // List HTML files
        $htmlFiles = glob($publicPath . '/*.html');
        $files['html_files'] = [];
        
        foreach ($htmlFiles as $file) {
            $filename = basename($file);
            $files['html_files'][$filename] = [
                'exists' => file_exists($file),
                'readable' => is_readable($file),
                'size' => file_exists($file) ? filesize($file) : 0,
                'permissions' => file_exists($file) ? substr(sprintf('%o', fileperms($file)), -4) : null
            ];
        }
        
        // Check CSS and JS directories
        $files['css_dir'] = [
            'exists' => file_exists($publicPath . '/css'),
            'readable' => is_readable($publicPath . '/css'),
            'files' => file_exists($publicPath . '/css') ? array_slice(scandir($publicPath . '/css'), 2, 10) : []
        ];
        
        $files['js_dir'] = [
            'exists' => file_exists($publicPath . '/js'),
            'readable' => is_readable($publicPath . '/js'),
            'files' => file_exists($publicPath . '/js') ? array_slice(scandir($publicPath . '/js'), 2, 10) : []
        ];
        
    } catch (Exception $e) {
        $files['error'] = $e->getMessage();
    }
    
    return response()->json($files, 200, [], JSON_PRETTY_PRINT);
});

// Simple test routes
Route::get('/test', function () {
    return 'Test route working!';
});

Route::get('/test-blade', function () {
    return view('welcome');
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
