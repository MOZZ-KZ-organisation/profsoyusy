<?php

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\SanatoriumController;
use App\Http\Controllers\SportController;
use App\Http\Controllers\TouristSpotController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\AdminMiddleware;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

Route::post('/admin/login', [AdminController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user/profile', [UserController::class, 'profile']);
    Route::put('/user/profile', [UserController::class, 'updateProfile']);

    Route::get('/sports', [SportController::class, 'index']);
    Route::get('/sports/{id}', [SportController::class, 'show']);
    Route::post('/sports/apply', [SportController::class, 'apply']);

    Route::get('/sanatoriums', [SanatoriumController::class, 'index']);
    Route::get('/sanatoriums/{id}', [SanatoriumController::class, 'show']);
    Route::post('/sanatoriums/apply', [SanatoriumController::class, 'apply']);

    Route::get('/tourist-spots', [TouristSpotController::class, 'index']);
    Route::get('/tourist-spots/{id}', [TouristSpotController::class, 'show']);
    Route::post('/tourist-spots/apply', [TouristSpotController::class, 'apply']);

    Route::get('/news', [NewsController::class, 'index']);
    Route::get('/news/{id}', [NewsController::class, 'show']);

    Route::get('/user/applications', [UserController::class, 'applications']);
    
    Route::middleware([AdminMiddleware::class])->group(function() {
        Route::post('/sports', [SportController::class, 'store']);
        Route::put('/sports/{id}', [SportController::class, 'update']);
        Route::delete('/sports/{id}', [SportController::class, 'destroy']);
        Route::get('/sport-applications', [SportController::class, 'applications']);
        Route::delete('/sport-applications/{id}', [SportController::class, 'destroyApplication']);

        Route::post('/sanatoriums', [SanatoriumController::class, 'store']);
        Route::put('/sanatoriums/{id}', [SanatoriumController::class, 'update']);
        Route::delete('/sanatoriums/{id}', [SanatoriumController::class, 'destroy']);
        Route::get('/sanatorium-applications', [SanatoriumController::class, 'applications']);
        Route::delete('/sanatorium-applications/{id}', [SanatoriumController::class, 'destroyApplication']);

        Route::post('/tourist-spots', [TouristSpotController::class, 'store']);
        Route::put('/tourist-spots/{id}', [TouristSpotController::class, 'update']);
        Route::delete('/tourist-spots/{id}', [TouristSpotController::class, 'destroy']);
        Route::get('/tourist-spot-applications', [TouristSpotController::class, 'applications']);
        Route::delete('/tourist-spot-applications/{id}', [TouristSpotController::class, 'destroyApplication']);

        Route::post('/news', [NewsController::class, 'store']);
        Route::put('/news/{id}', [NewsController::class, 'update']);
        Route::delete('/news/{id}', [NewsController::class, 'destroy']);
    });
});