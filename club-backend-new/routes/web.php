<?php

use Illuminate\Support\Facades\Route;

// Helper function to serve HTML files with better error handling
function serveHtmlFile($filename) {
    try {
        $filePath = public_path($filename);
        
        // Check if file exists and is readable
        if (!file_exists($filePath)) {
            return response()->json([
                'error' => 'File not found',
                'file' => $filename,
                'path' => $filePath
            ], 404);
        }
        
        if (!is_readable($filePath)) {
            return response()->json([
                'error' => 'File not readable',
                'file' => $filename,
                'path' => $filePath
            ], 403);
        }
        
        return response()->file($filePath);
        
    } catch (Exception $e) {
        return response()->json([
            'error' => 'Server error',
            'message' => $e->getMessage(),
            'file' => $filename
        ], 500);
    }
}

// Serve the main frontend application
Route::get('/', function () {
    return serveHtmlFile('home.html');
});

// Frontend routes - serve HTML files from public directory
Route::get('/home', function () {
    return serveHtmlFile('home.html');
});

Route::get('/login', function () {
    return serveHtmlFile('login.html');
});

Route::get('/register', function () {
    return serveHtmlFile('register.html');
});

Route::get('/payment', function () {
    return serveHtmlFile('payment.html');
});

Route::get('/dashboard', function () {
    return serveHtmlFile('dashboard.html');
});

Route::get('/admin', function () {
    return serveHtmlFile('admin_dashboard.html');
});

Route::get('/admin_dashboard', function () {
    return serveHtmlFile('admin_dashboard.html');
});

Route::get('/manage_activities', function () {
    return serveHtmlFile('manage_activities.html');
});

Route::get('/manage_user', function () {
    return serveHtmlFile('manage_user.html');
});

Route::get('/test-frontend', function () {
    return serveHtmlFile('test.html');
});

Route::get('/debug', function () {
    return serveHtmlFile('debug.html');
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
