<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MustahikController;
use Illuminate\Support\Facades\Route;

Route::get('/setup', [AuthController::class, 'setupForm']);
Route::post('/setup', [AuthController::class, 'setup']);
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

Route::middleware('pengurus')->group(function () {
    Route::view('/', 'beranda');
    Route::resource('mustahik', MustahikController::class)->except('show');
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/kata-sandi', [AuthController::class, 'gantiForm']);
    Route::post('/kata-sandi', [AuthController::class, 'ganti']);
});
