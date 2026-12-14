<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\MyPostController;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\TagController;
use Illuminate\Support\Facades\Route;

// Authentication Routes
Route::middleware('throttle:6,1')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

// Public Routes
Route::get('/posts', [PostController::class, 'index'])->name('api.posts.index');
Route::get('/posts/{slug}', [PostController::class, 'show'])->name('api.posts.show');
Route::get('/categories', [CategoryController::class, 'index'])->name('api.categories.index');
Route::get('/tags', [TagController::class, 'index'])->name('api.tags.index');

// Protected Routes
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Protected Routes
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/user', [AuthController::class, 'user']);
        Route::post('/logout', [AuthController::class, 'logout']);

        Route::apiResource('my-posts', MyPostController::class)
            ->parameters([
                'my-posts' => 'post',
            ])
            ->names([
                'index' => 'api.my-posts.index',
                'store' => 'api.my-posts.store',
                'show' => 'api.my-posts.show',
                'update' => 'api.my-posts.update',
                'destroy' => 'api.my-posts.destroy',
            ]);
    });
});

// Test Route
Route::get('/test', function () {
    return response()->json([
        'message' => 'Hello from Laravel!',
        'status' => 'success',
    ]);
});
