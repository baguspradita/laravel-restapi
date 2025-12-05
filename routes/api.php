<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BeritaController;
use App\Http\Controllers\Api\KomentarController;

Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

Route::get('berita', [BeritaController::class, 'index']);
Route::get('berita/{id}', [BeritaController::class, 'show']);
Route::get('berita/{id}/komentar', [KomentarController::class, 'index']);

Route::middleware('auth:api')->group(function () {
    Route::post('berita', [BeritaController::class, 'store']);
    Route::post('berita/{id}/komentar', [KomentarController::class, 'store']);
});
