<?php
use App\Http\Controllers\Api\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\OrderController;

// Kelompokkan route dengan middleware auth:sanctum
Route::middleware('auth:sanctum')->group(function () {

    // Get user information
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Products
    Route::apiResource('/api-products', ProductController::class);

    // Categories
    Route::apiResource('/api-categories', CategoryController::class);

    // Orders
    Route::post('/api-orders', [OrderController::class, 'store']);
});

// login route tanpa middleware
Route::post('/login', [AuthController::class, 'login']);

// logout route dengan middleware
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
