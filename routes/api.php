<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProvinceController;
use App\Http\Controllers\Api\CityController;
use App\Http\Controllers\Api\DistrictController;
use App\Http\Controllers\Api\AuthController;

Route::post('/auth/login', [AuthController::class, 'login']);

Route::middleware('auth:api')->group(function () {

    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::post('/auth/refresh', [AuthController::class, 'refresh']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    Route::get('/provinces', [ProvinceController::class, 'index']);
    Route::get('/provinces/{id}', [ProvinceController::class, 'show']);
    Route::get('/provinces/{province}/cities', [ProvinceController::class, 'cities']);

    Route::middleware('can:manage-provinces')->group(function () {
        Route::post('/provinces', [ProvinceController::class, 'store']);
        Route::put('/provinces/{id}', [ProvinceController::class, 'update']);
        Route::patch('/provinces/{id}', [ProvinceController::class, 'update']);
        Route::delete('/provinces/{id}', [ProvinceController::class, 'destroy']);
    });

    Route::get('/cities', [CityController::class, 'index']);
    Route::get('/cities/{id}', [CityController::class, 'show']);
    Route::get('/cities/{city}/districts', [CityController::class, 'districts']);

    Route::middleware('can:manage-regions')->group(function () {
        Route::post('/cities', [CityController::class, 'store']);
        Route::put('/cities/{id}', [CityController::class, 'update']);
        Route::patch('/cities/{id}', [CityController::class, 'update']);
        Route::delete('/cities/{id}', [CityController::class, 'destroy']);
    });

    Route::get('/districts', [DistrictController::class, 'index']);
    Route::get('/districts/{id}', [DistrictController::class, 'show']);

    Route::middleware('can:manage-regions')->group(function () {
        Route::post('/districts', [DistrictController::class, 'store']);
        Route::put('/districts/{id}', [DistrictController::class, 'update']);
        Route::patch('/districts/{id}', [DistrictController::class, 'update']);
        Route::delete('/districts/{id}', [DistrictController::class, 'destroy']);
    });

    Route::middleware('can:restore-regions')->group(function () {
        Route::post('/cities/{id}/restore', [CityController::class, 'restore']);
        Route::post('/districts/{id}/restore', [DistrictController::class, 'restore']);
    });
});