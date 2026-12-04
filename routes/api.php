<?php

use App\Http\Controllers\Api\MahasiswaController;
use App\Http\Controllers\Api\MataKuliahController;
use Illuminate\Support\Facades\Route;

// Versi API ada di URL: /api/v1/... Perubahan yang merusak klien lama masuk ke /api/v2/...
Route::prefix('v1')->middleware('throttle:api')->group(function () {
    Route::apiResource('mahasiswa', MahasiswaController::class);

    // Nested resource: /api/v1/mahasiswa/{nim}/transkrip
    Route::get('mahasiswa/{mahasiswa}/transkrip', [MahasiswaController::class, 'transkrip']);

    // Route dari Pertemuan 10, ikut masuk versi v1
    Route::apiResource('matkul', MataKuliahController::class)->only(['index', 'show', 'store']);
});
