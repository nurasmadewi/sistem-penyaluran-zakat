<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CadanganController;
use App\Http\Controllers\EksporController;
use App\Http\Controllers\MustahikController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\PeriodeController;
use App\Models\Mustahik;
use App\Models\Periode;
use Illuminate\Support\Facades\Route;

Route::get('/setup', [AuthController::class, 'setupForm']);
Route::post('/setup', [AuthController::class, 'setup']);
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

Route::middleware('pengurus')->group(function () {
    Route::get('/', fn () => view('beranda', [
        'jumlahMustahik' => Mustahik::count(),
        'periodeTerakhir' => Periode::latest('id')->first(),
    ]));
    Route::resource('mustahik', MustahikController::class)->except('show');
    Route::get('/periode', [PeriodeController::class, 'index']);
    Route::post('/periode', [PeriodeController::class, 'store']);
    Route::get('/periode/{periode}', [PeriodeController::class, 'show']);
    Route::post('/periode/{periode}/hitung', [PeriodeController::class, 'hitung']);
    Route::get('/periode/{periode}/kesesuaian', [PeriodeController::class, 'kesesuaian']);
    Route::get('/periode/{periode}/cetak', [EksporController::class, 'cetak']);
    Route::get('/periode/{periode}/ekspor.csv', [EksporController::class, 'csv']);
    Route::get('/cadangan', [CadanganController::class, 'index']);
    Route::get('/cadangan/unduh', [CadanganController::class, 'unduh']);
    Route::post('/cadangan/pulihkan', [CadanganController::class, 'pulihkan']);
    Route::post('/periode/{periode}/kunci', [PeriodeController::class, 'kunci']);
    Route::get('/penilaian/{penilaian}', [PenilaianController::class, 'show']);
    Route::post('/penilaian/{penilaian}/tetapkan', [PenilaianController::class, 'tetapkan']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/kata-sandi', [AuthController::class, 'gantiForm']);
    Route::post('/kata-sandi', [AuthController::class, 'ganti']);
});
