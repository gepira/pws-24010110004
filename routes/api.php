<?php

use App\Http\Controllers\Api\ProvinceController;
use App\Http\Controllers\Api\CityController;
use Illuminate\Support\Facades\Route;

Route::apiResource('provinces', ProvinceController::class);
Route::apiResource('cities', CityController::class);
