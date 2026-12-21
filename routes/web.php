<?php

use App\Http\Controllers\AturanController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DatabaseController;
use App\Http\Controllers\EksporController;
use App\Http\Controllers\HimpunanController;
use App\Http\Controllers\MustahikController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\PeriodeController;
use App\Http\Controllers\PublikController;
use App\Models\Mustahik;
use App\Models\Periode;
use Illuminate\Support\Facades\Route;

Route::get('/setup', [AuthController::class, 'setupForm']);
Route::post('/setup', [AuthController::class, 'setup']);
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

// tanpa akun: calon mustahik
Route::view('/daftar', 'publik.daftar');
Route::post('/daftar', [PublikController::class, 'daftar'])->middleware('throttle:5,1');
Route::match(['get', 'post'], '/cek', [PublikController::class, 'cek'])->middleware('throttle:10,1');

Route::middleware('pengurus')->group(function () {
    Route::get('/', fn () => view('beranda', [
        'jumlahMustahik' => Mustahik::count(),
        'periodeTerakhir' => Periode::latest('id')->first(),
    ]));

    Route::middleware('peran:sekretaris')->group(function () {
        Route::resource('mustahik', MustahikController::class)->only('index', 'show', 'edit', 'update', 'destroy'); // data baru hanya lewat /daftar
        Route::get('/mustahik/{mustahik}/berkas/{jenis}', [MustahikController::class, 'berkas']);
    });

    // periode dikelola bendahara; sekretaris hanya melihat
    Route::middleware('peran:bendahara')->group(function () {
        Route::post('/periode', [PeriodeController::class, 'store']);
        Route::post('/periode/{periode}/anggaran', [PeriodeController::class, 'anggaran']);
        Route::post('/periode/{periode}/hitung', [PeriodeController::class, 'hitung']);
        Route::post('/periode/{periode}/tetapkan', [PeriodeController::class, 'tetapkanTerpilih']);
        Route::post('/periode/{periode}/kunci', [PeriodeController::class, 'kunci']);
        Route::post('/penilaian/{penilaian}/tetapkan', [PenilaianController::class, 'tetapkan']);
        Route::post('/penilaian/{penilaian}/salurkan', [PenilaianController::class, 'salurkan']);
    });

    Route::get('/database', [DatabaseController::class, 'index'])->middleware('peran:sekretaris,bendahara');
    Route::view('/laporan', 'laporan')->middleware('peran:sekretaris,bendahara');
    Route::get('/periode', [PeriodeController::class, 'index']);
    Route::get('/periode/{periode}', [PeriodeController::class, 'show']);
    Route::get('/periode/{periode}/kesesuaian', [PeriodeController::class, 'kesesuaian']);
    Route::get('/penilaian/{penilaian}', [PenilaianController::class, 'show']);
    Route::get('/periode/{periode}/penerima', [PeriodeController::class, 'penerima']);

    Route::middleware('peran:sekretaris,bendahara')->group(function () {
        Route::get('/periode/{periode}/cetak', [EksporController::class, 'cetak']);
        Route::get('/periode/{periode}/laporan', [PeriodeController::class, 'laporan']);
        Route::get('/periode/{periode}/ekspor.csv', [EksporController::class, 'csv']);
    });

    Route::middleware('peran:sekretaris')->group(function () {
        Route::get('/pengguna', [PenggunaController::class, 'index']);
        Route::post('/pengguna', [PenggunaController::class, 'store']);
        Route::put('/pengguna/{user}', [PenggunaController::class, 'update']);
        Route::delete('/pengguna/{user}', [PenggunaController::class, 'destroy']);
        Route::get('/aturan', [AturanController::class, 'index']);
        Route::post('/aturan', [AturanController::class, 'update']);
        Route::post('/aturan/reset', [AturanController::class, 'reset']);
        Route::get('/himpunan', [HimpunanController::class, 'index']);
        Route::post('/himpunan', [HimpunanController::class, 'update']);
        Route::post('/himpunan/reset', [HimpunanController::class, 'reset']);
    });

    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/profil', [AuthController::class, 'profilForm']);
    Route::post('/profil', [AuthController::class, 'profil'])->middleware('throttle:5,1');
});
