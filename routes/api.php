<?php

use App\Http\Controllers\Api\MahasiswaController;
use Illuminate\Support\Facades\Route;

// Semua route di file ini otomatis memakai prefix /api
Route::apiResource('mahasiswa', MahasiswaController::class);
