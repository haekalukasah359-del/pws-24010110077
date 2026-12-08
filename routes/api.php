<?php

use App\Http\Controllers\Api\ProvinceController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CityController;
use App\Http\Controllers\DistrictController;

Route::apiResource('provinces', ProvinceController::class);
Route::apiResource('cities', CityController::class);
Route::get('provinces/{province}/cities', [CityController::class, 'byProvince']);
Route::get('cities/{city}/districts', [DistrictController::class, 'byCity']);
Route::apiResource('districts', DistrictController::class);