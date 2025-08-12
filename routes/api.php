<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DudiController;
use App\Http\Controllers\LogbookController;
use App\Http\Controllers\MagangController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::controller(AuthController::class)->group(function() {
    Route::post('/login', 'login');
    Route::post('/register', 'register');
    Route::post('/logout', 'logout')->middleware('auth:sanctum');
    Route::post('/verify-token', 'verifyToken')->middleware('auth:sanctum');
});

Route::apiResource('dashboard', DashboardController::class);

Route::controller(DudiController::class)->group(function () {
    Route::get('/dudi', 'index');
    Route::get('/dudi/{id}', 'show');
    Route::post('/dudi', 'store');
    Route::put('/dudi/{id}', 'update');
    Route::delete('/dudi/{id}', 'destroy');
});

Route::controller(MagangController::class)->group(function () {
    Route::get('/magang', 'index');
    Route::get('/magang/user/{id}', 'magangByUser');
    Route::post('/magang', 'store');
    Route::put('/magang/{id}', 'update');
    Route::delete('/magang/{id}', 'destroy');
});

Route::controller(LogbookController::class)->group(function () {
    Route::get('/logbook', 'index');
    Route::get('/logbook/user/{id}', 'getByIdUser');
    Route::post('/logbook', 'store');
    Route::put('/logbook/{id}', 'update');
    Route::delete('/logbook/{id}', 'destroy');
});

Route::controller(SiswaController::class)->group(function () {
    Route::get('/siswa', 'index');
    Route::post('/siswa', 'store');
    Route::put('/siswa/{id}', 'update');
    Route::delete('/siswa/{id}', 'destroy');
});

Route::get('/get-user/{id}', [UserController::class, 'getUser']);

Route::middleware('auth:sanctum')->get('/me', function (Request $request) {
    return response()->json([
        'user' => $request->user()
    ]);
});