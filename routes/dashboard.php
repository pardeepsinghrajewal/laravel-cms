<?php

use App\Http\Controllers\Dashboard\CategoryController;
use App\Http\Controllers\Dashboard\CommentController;
use App\Http\Controllers\Dashboard\PermissionController;
use App\Http\Controllers\Dashboard\PostController;
use App\Http\Controllers\Dashboard\ProductCategoryController;
use App\Http\Controllers\Dashboard\ProductController;
use App\Http\Controllers\Dashboard\ProductTagController;
use App\Http\Controllers\Dashboard\RoleController;
use App\Http\Controllers\Dashboard\TagController;
use App\Http\Controllers\Dashboard\UploadController;
use App\Http\Controllers\Dashboard\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('dashboard')
    ->name('dashboard.')
    ->middleware(['auth', 'verified', 'role:super-admin,admin,editor,author,contributor'])
    ->group(function () {
        Route::inertia('/', 'dashboard')->name('index');

        Route::prefix('posts')->name('posts.')->middleware(['role:super-admin,admin,editor'])->group(function () {
            Route::resource('categories', CategoryController::class);
            Route::resource('tags', TagController::class);
            Route::resource('comments', CommentController::class);
        });

        Route::resource('posts', PostController::class);

        Route::middleware('role:super-admin,admin,editor')->group(function () {
            Route::prefix('products')->name('products.')->group(function () {
                Route::resource('categories', ProductCategoryController::class);
                Route::resource('tags', ProductTagController::class);
                Route::resource('comments', CommentController::class);
            });
            Route::resource('products', ProductController::class);
        });

        Route::resource('uploads', UploadController::class);

        Route::middleware('can:manage-users')->group(function () {
            Route::resource('roles', RoleController::class)
                ->except(['show']);

            Route::resource('permissions', PermissionController::class)
                ->except(['show']);

            Route::resource('users', UserController::class)
                ->except(['show']);
        });

    });
