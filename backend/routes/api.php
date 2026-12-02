<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\StoreController;
use App\Http\Controllers\Api\CountyController;
use App\Http\Controllers\Api\StoreControllerAdmin;
use App\Http\Controllers\Api\UserControllerAdmin;
use App\Http\Controllers\Api\ReviewControllerAdmin;
use App\Http\Controllers\Api\ReviewController;
use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\ProductCategoryController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Public authentication
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

Route::get('/stores',                  [StoreController::class, 'index']);
Route::get('/stores/{store}',          [StoreController::class, 'show']);
Route::get('/counties',                [CountyController::class, 'index']);
Route::get('/stores/{store}/reviews',  [ReviewController::class, 'index']);  
Route::post('/stores/{store}/reviews', [ReviewController::class, 'store']);
Route::get('/categories', [ProductCategoryController::class, 'index']);

// Auth routes
Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user',    fn(Request $r) => $r->user());

    //Routes specified for admin
    Route::middleware('admin')->prefix('admin')->group(function () {

        // Dashboard
        Route::get('/', [AdminController::class, 'index']);

        // Store verification 
        Route::patch('/stores/{store}/verify', [AdminController::class, 'verify']);

        // Store status (Verify / Reject buttons in the table) 
        Route::patch('/stores/{store}/status', [StoreControllerAdmin::class, 'updateStatus']);

        // Store CRUD
        Route::get('/stores',              [StoreControllerAdmin::class, 'index']);
        Route::post('/stores',             [StoreControllerAdmin::class, 'store']);
        Route::post('/stores/{store}',     [StoreControllerAdmin::class, 'update']);
        Route::delete('/stores/{store}',   [StoreControllerAdmin::class, 'destroy']);

        // User management
        Route::get('/users',               [UserControllerAdmin::class, 'index']);
        Route::patch('/users/{user}/role', [UserControllerAdmin::class, 'updateRole']);

        // Review moderation
        Route::get('/reviews',                       [ReviewControllerAdmin::class, 'index']);
        Route::patch('/reviews/{review}/status',     [ReviewControllerAdmin::class, 'updateStatus']);
    });
});