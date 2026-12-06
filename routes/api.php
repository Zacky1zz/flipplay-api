<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\UserCollectionController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

Route::get('/media', [MediaController::class, 'index']);
Route::get('/media/{media}', [MediaController::class, 'show']);

Route::middleware('auth:api')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);
    });

    Route::middleware('role:creator')->group(function () {
        Route::post('/media', [MediaController::class, 'store']);
        Route::put('/media/{media}', [MediaController::class, 'update']);
        Route::patch('/media/{media}', [MediaController::class, 'update']);
        Route::delete('/media/{media}', [MediaController::class, 'destroy']);
    });

    Route::get('/users/{user}/collection', [
        UserCollectionController::class,
        'index',
    ]);

    Route::post('/users/{user}/collection', [
        UserCollectionController::class,
        'store',
    ]);

    Route::delete('/users/{user}/collection/{media}', [
        UserCollectionController::class,
        'destroy',
    ]);
});
