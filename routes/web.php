<?php

use App\Http\Controllers\AturanController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CadanganController;
use App\Http\Controllers\EksporController;
use App\Http\Controllers\HimpunanController;
use App\Http\Controllers\MustahikController;
use App\Http\Controllers\PenggunaController;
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

    Route::middleware('peran:sekretaris,bidang_sosial')->group(function () {
        Route::resource('mustahik', MustahikController::class)->except('show');
        Route::post('/periode', [PeriodeController::class, 'store']);
        Route::post('/periode/{periode}/hitung', [PeriodeController::class, 'hitung']);
        Route::post('/penilaian/{penilaian}/salurkan', [PenilaianController::class, 'salurkan']);
    });

    Route::post('/periode/{periode}/anggaran', [PeriodeController::class, 'anggaran'])
        ->middleware('peran:sekretaris,bendahara');

    Route::get('/periode', [PeriodeController::class, 'index']);
    Route::get('/periode/{periode}', [PeriodeController::class, 'show']);
    Route::get('/periode/{periode}/kesesuaian', [PeriodeController::class, 'kesesuaian']);
    Route::get('/penilaian/{penilaian}', [PenilaianController::class, 'show']);
    Route::get('/periode/{periode}/penerima', [PeriodeController::class, 'penerima']);

    Route::middleware('peran:sekretaris,ketua')->group(function () {
        Route::post('/periode/{periode}/kunci', [PeriodeController::class, 'kunci']);
        Route::post('/penilaian/{penilaian}/tetapkan', [PenilaianController::class, 'tetapkan']);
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
        Route::get('/cadangan', [CadanganController::class, 'index']);
        Route::get('/cadangan/unduh', [CadanganController::class, 'unduh']);
        Route::post('/cadangan/pulihkan', [CadanganController::class, 'pulihkan']);
    });

    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/kata-sandi', [AuthController::class, 'gantiForm']);
    Route::post('/kata-sandi', [AuthController::class, 'ganti']);
});
