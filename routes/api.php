<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MahasiswaController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->middleware('throttle:api')->group(function () {
    Route::post('login', [AuthController::class, 'login'])->middleware('throttle:login');
    Route::apiResource('mahasiswa', MahasiswaController::class)->only(['index', 'show']);
    Route::get('mahasiswa/{mahasiswa}/transkrip', [MahasiswaController::class, 'transkrip']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('me', [AuthController::class, 'me']);
        Route::post('logout', [AuthController::class, 'logout']);
        Route::apiResource('mahasiswa', MahasiswaController::class)->only(['store', 'update', 'destroy']);
    });
});
