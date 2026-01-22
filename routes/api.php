<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PublicProductController;
use App\Http\Controllers\Api\Admin\ProductController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Public API Routes (no auth required) - without version prefix
Route::get('/products', [PublicProductController::class, 'index']);
Route::get('/products/{slug}', [PublicProductController::class, 'show']);
Route::post('/auth/login', [AuthController::class, 'login']);

// Public API Routes with v1 prefix (alternative)
Route::prefix('v1')->group(function () {
    Route::get('/products', [PublicProductController::class, 'index']);
    Route::get('/products/{slug}', [PublicProductController::class, 'show']);
    Route::post('/auth/login', [AuthController::class, 'login']);
});

// Admin API Routes (auth required)
Route::prefix('admin')->middleware(['auth:sanctum'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    
    Route::apiResource('products', ProductController::class);
    Route::post('/products/{id}/restore', [ProductController::class, 'restore']);
    Route::delete('/products/{id}/force', [ProductController::class, 'forceDelete']);
    Route::patch('/products/{product}/toggle-status', [ProductController::class, 'toggleStatus']);
});

// Also with v1 prefix
Route::prefix('v1/admin')->middleware(['auth:sanctum'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    
    Route::apiResource('products', ProductController::class);
    Route::post('/products/{id}/restore', [ProductController::class, 'restore']);
    Route::delete('/products/{id}/force', [ProductController::class, 'forceDelete']);
    Route::patch('/products/{product}/toggle-status', [ProductController::class, 'toggleStatus']);
});
