<?php

use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\PostController;
use App\Http\Controllers\Api\V1\TokenController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function (): void {
    Route::post('/auth/token', [TokenController::class, 'store'])->middleware('throttle:6,1');
    Route::delete('/auth/token', [TokenController::class, 'destroy'])->middleware('auth:sanctum');

    Route::get('/user', function (Request $request) {
        return $request->user();
    })->middleware('auth:sanctum');

    Route::middleware('auth:sanctum')->group(function (): void {
        Route::get('/posts', [PostController::class, 'index']);
        Route::apiResource('posts', PostController::class)->except(['index']);
        Route::apiResource('categories', CategoryController::class);
    });
});
