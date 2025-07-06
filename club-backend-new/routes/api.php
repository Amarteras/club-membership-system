<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\ProductController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Base API route - shows available endpoints
Route::get('/', function () {
    return response()->json([
        'message' => 'Club Membership System API',
        'version' => '1.0',
        'status' => 'active',
        'endpoints' => [
            'health' => '/api/health',
            'auth' => [
                'register' => 'POST /api/register',
                'login' => 'POST /api/login'
            ],
            'resources' => [
                'memberships' => '/api/memberships',
                'members' => '/api/members',
                'users' => '/api/users'
            ]
        ],
        'documentation' => 'https://github.com/balqisstudy/club-membership-system'
    ]);
});

// Health check endpoint
Route::get('/health', function () {
    return response()->json([
        'status' => 'healthy',
        'timestamp' => now()->toISOString()
    ]);
});

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/memberships', [UserController::class, 'memberships']);
Route::get('/products', [ProductController::class, 'index']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);
    Route::get('/profile', [UserController::class, 'profile']);
    Route::put('/profile', [UserController::class, 'updateProfile']);
    Route::get('/admin/dashboard', [UserController::class, 'adminDashboard']);
    Route::get('/admin/manage-users', [UserController::class, 'manageUsers']);
    // Booking routes
    Route::post('/bookings', [BookingController::class, 'store']);
    Route::get('/bookings', [BookingController::class, 'index']);
    Route::delete('/bookings/{id}', [BookingController::class, 'destroy']);
    // Admin user management
    Route::get('/admin/users', [UserController::class, 'index']);
    Route::get('/admin/users/{id}', [UserController::class, 'show']);
    Route::post('/admin/users', [UserController::class, 'store']);
    Route::put('/admin/users/{id}', [UserController::class, 'update']);
    Route::delete('/admin/users/{id}', [UserController::class, 'destroy']);
    // Product routes
    Route::post('/products/{product}/redeem', [ProductController::class, 'redeem']);
    Route::get('/user/redemptions', [ProductController::class, 'userRedemptions']);
    
    // Admin product management
    Route::middleware('admin')->group(function () {
        Route::post('/admin/products', [ProductController::class, 'store']);
        Route::put('/admin/products/{product}', [ProductController::class, 'update']);
        Route::delete('/admin/products/{product}', [ProductController::class, 'destroy']);
    });
});

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});