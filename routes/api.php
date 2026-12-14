<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CommentController;
use App\Http\Controllers\Api\FavoriteController;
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

// Public Comments
Route::get(
    '/posts/{post:slug}/comments',
    [CommentController::class, 'index']
)->name('api.comments.index');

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

        // Create Comment
        Route::post(
            '/posts/{post:slug}/comments',
            [CommentController::class, 'store']
        )
            ->middleware('throttle:10,1')
            ->name('api.comments.store');

        // Update Comment
        Route::put('/comments/{comment}',
            [CommentController::class, 'update']
        )->name('api.comments.update');

        // Delete Comment
        Route::delete(
            '/comments/{comment}',
            [CommentController::class, 'destroy']
        )->name('api.comments.destroy');
    });

    // Favorites
    Route::get(
        '/favorites',
        [FavoriteController::class, 'index']
    )->name('api.favorites.index');

    Route::get(
        '/favorites/{post}',
        [FavoriteController::class, 'show']
    )->name('api.favorites.show');

    Route::post(
        '/favorites/{post}',
        [FavoriteController::class, 'store']
    )->name('api.favorites.store');

    Route::delete(
        '/favorites/{post}',
        [FavoriteController::class, 'destroy']
    )->name('api.favorites.destroy');
});

// Test Route
Route::get('/test', function () {
    return response()->json([
        'message' => 'Hello from Laravel!',
        'status' => 'success',
    ]);
});
