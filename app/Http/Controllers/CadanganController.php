<?php

namespace App\Http\Controllers;

use App\Exceptions\InvalidBackupException;
use App\Services\BackupService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CadanganController extends Controller
{
    public function index()
    {
        return view('cadangan.index', ['folder' => config('zakat.backup_dir')]);
    }

    public function unduh(BackupService $layanan)
    {
        $path = $layanan->buat();

        return response()->download($path, basename($path))->deleteFileAfterSend(true);
    }

    public function pulihkan(Request $request, BackupService $layanan)
    {
        $request->validate(['berkas' => ['required', 'file', 'max:204800']], [], ['berkas' => 'Berkas cadangan']);
        try {
            $layanan->pulihkan($request->file('berkas')->getRealPath());
        } catch (InvalidBackupException $e) {
            return back()->withErrors(['berkas' => $e->getMessage()]);
        }
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('status', 'Data berhasil dipulihkan. Masuk dengan kata sandi yang berlaku saat cadangan itu dibuat.');
    }
}
