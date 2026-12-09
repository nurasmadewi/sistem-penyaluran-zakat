<?php

namespace App\Http\Controllers;

use App\Models\Mustahik;
use App\Models\Periode;
use App\Services\KesesuaianService;
use App\Services\PenilaianService;
use Illuminate\Http\Request;
use LogicException;

class PeriodeController extends Controller
{
    public function index()
    {
        return view('periode.index', [
            'daftar' => Periode::query()->withCount('penilaians')->orderByDesc('id')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(['nama' => ['required', 'string', 'max:100']], [], ['nama' => 'Nama periode']);
        $periode = Periode::create($data);

        return redirect('/periode/'.$periode->id)->with('status', 'Periode dibuat. Klik "Hitung prioritas" untuk menilai mustahik.');
    }

    public function show(Periode $periode, PenilaianService $layanan)
    {
        return view('periode.show', [
            'periode' => $periode,
            'peringkat' => $layanan->peringkat($periode),
            'adaMustahik' => Mustahik::query()->exists(),
        ]);
    }

    public function hitung(Periode $periode, PenilaianService $layanan)
    {
        try {
            $jumlah = $layanan->hitung($periode);
        } catch (LogicException $e) {
            return back()->withErrors(['periode' => $e->getMessage()]);
        }
        $pesan = $jumlah === 0
            ? 'Belum ada mustahik untuk dinilai. Tambahkan data di menu Mustahik.'
            : "Prioritas {$jumlah} mustahik berhasil dihitung.";

        return redirect('/periode/'.$periode->id)->with('status', $pesan);
    }

    public function kunci(Periode $periode)
    {
        if (! $periode->terkunci()) {
            $periode->update(['dikunci_at' => now()]);
        }

        return redirect('/periode/'.$periode->id)->with('status', 'Periode dikunci. Hasil tidak akan berubah lagi.');
    }

    public function kesesuaian(Periode $periode, KesesuaianService $layanan)
    {
        return view('periode.kesesuaian', ['periode' => $periode, 'laporan' => $layanan->laporan($periode)]);
    }
}
