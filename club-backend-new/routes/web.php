<?php

use Illuminate\Support\Facades\Route;

// Home page - serve the main club homepage
Route::get('/', function () {
    return response()->file(public_path('home.html'));
});

// Home page route (alternative)
Route::get('/home', function () {
    return response()->file(public_path('home.html'));
});

// Login page
Route::get('/login', function () {
    return response()->file(public_path('login.html'));
});

// Register page
Route::get('/register', function () {
    return response()->file(public_path('register.html'));
});

// About page
Route::get('/about', function () {
    return response()->file(public_path('about.html'));
});

// Services page
Route::get('/services', function () {
    return response()->file(public_path('services.html'));
});

// Products page
Route::get('/products', function () {
    return response()->file(public_path('products.html'));
});

// Booking page
Route::get('/booking', function () {
    return response()->file(public_path('booking.html'));
});

// View schedule page
Route::get('/view-schedule', function () {
    return response()->file(public_path('view-schedule.html'));
});

// Policy page
Route::get('/policy', function () {
    return response()->file(public_path('policy.html'));
});

// Laravel status diagnostic route
Route::get('/laravel-status', function () {
    return 'Laravel is working at: ' . now();
});

// Payment page
Route::get('/payment', function () {
    return response()->file(public_path('payment.html'));
});

// User Dashboard
Route::get('/dashboard', function () {
    return response()->file(public_path('dashboard.html'));
});

// Admin routes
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

// Diagnostic and API routes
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
    return response()->json([
        'message' => 'Blade templates have been removed - using HTML files instead',
        'available_pages' => [
            '/',
            '/home',
            '/login',
            '/register',
            '/about',
            '/services',
            '/products',
            '/booking',
            '/payment',
            '/dashboard',
            '/admin'
        ]
    ]);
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
