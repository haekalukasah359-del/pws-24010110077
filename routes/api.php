<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProvinceController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CityController;
use App\Http\Controllers\Api\DistrictController;

// Autentikasi
Route::prefix('auth')->group(function () {
    Route::post('login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1');
    Route::post('refresh', [AuthController::class, 'refresh']);

    Route::middleware('auth:api')->group(function () {
        Route::get('me', [AuthController::class, 'me']);
        Route::post('logout', [AuthController::class, 'logout']);
    });
});

// Province: wajib login
// Route::middleware('auth:api')->group(function () {
//     // Semua user yang login boleh membaca
//     Route::apiResource('provinces', ProvinceController::class)
//         ->only(['index', 'show']);

//     // Hanya admin yang boleh menulis
//     Route::apiResource('provinces', ProvinceController::class)
//         ->except(['index', 'show'])
//         ->middleware('can:manage-provinces');
// });

Route::middleware('auth:api')->group(function () {
    Route::apiResource('provinces', ProvinceController::class)->only(['index', 'show']);
    Route::middleware('can:manage-provinces')->group(function () {
        Route::apiResource('provinces', ProvinceController::class)->only(['store', 'update', 'destroy']);
    });
});

Route::middleware('auth:api')->group(function () {

    // Baca: semua peran yang sudah login
    Route::get('provinces/{province}/cities', [CityController::class, 'byProvince']);
    Route::get('cities/{city}/districts', [DistrictController::class, 'byCity']);
    Route::apiResource('cities', CityController::class)->only(['index', 'show']);
    Route::apiResource('districts', DistrictController::class)->only(['index', 'show']);

    // Tulis: admin dan operator
    Route::middleware('can:manage-regions')->group(function () {
        Route::apiResource('cities', CityController::class)->only(['store', 'update', 'destroy']);
        Route::apiResource('districts', DistrictController::class)->only(['store', 'update', 'destroy']);
    });

    // Restore: admin saja
    Route::middleware('can:restore-regions')->group(function () {
        Route::post('cities/{id}/restore', [CityController::class, 'restore']);
        Route::post('districts/{id}/restore', [DistrictController::class, 'restore']);
    });
});