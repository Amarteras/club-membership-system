<?php

use Illuminate\Support\Facades\Route;

// Serve the main frontend application
Route::get('/', function () {
    return response('<h1>Laravel is working!</h1><p>If you see this, the basic routing works.</p><a href="/test-view">Test View</a>', 200)
        ->header('Content-Type', 'text/html');
});

Route::get('/test-view', function () {
    try {
        return view('home-simple');
    } catch (\Exception $e) {
        return response()->json([
            'error' => 'View compilation error',
            'message' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine()
        ], 500);
    }
});

Route::get('/test-home', function () {
    try {
        return view('home');
    } catch (\Exception $e) {
        return response()->json([
            'error' => 'Home view error',
            'message' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine()
        ], 500);
    }
});

// Frontend routes - temporarily use simple responses
Route::get('/home', function () {
    return response('<h1>Home Page</h1><a href="/login">Login</a> | <a href="/register">Register</a>', 200)
        ->header('Content-Type', 'text/html');
});

Route::get('/login', function () {
    try {
        return view('login');
    } catch (\Exception $e) {
        return response()->json([
            'error' => 'Login view error',
            'message' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine()
        ], 500);
    }
})->name('login');

Route::get('/register', function () {
    try {
        return view('register');
    } catch (\Exception $e) {
        return response()->json([
            'error' => 'Register view error', 
            'message' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine()
        ], 500);
    }
})->name('register');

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
