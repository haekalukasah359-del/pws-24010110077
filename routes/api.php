<?php

use App\Http\Controllers\Api\ProvinceController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CityController;

Route::apiResource('provinces', ProvinceController::class);
Route::apiResource('cities', CityController::class);
Route::get('provinces/{province}/cities', [CityController::class, 'byProvince']);