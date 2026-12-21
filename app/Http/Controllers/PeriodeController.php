<?php

namespace App\Http\Controllers;

use App\Models\Mustahik;
use App\Models\Periode;
use App\Services\KesesuaianService;
use App\Services\PenilaianService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use LogicException;

class PeriodeController extends Controller
{
    public function index()
    {
        return view('periode.index', [
            'daftar' => Periode::query()
                ->withCount(['penilaians', 'penilaians as penerima_count' => fn ($q) => $q->where('ditetapkan', true)])
                ->withSum('penilaians as disalurkan', 'jumlah_disalurkan')
                ->orderByDesc('id')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'jenis' => ['required', Rule::in(array_keys(Periode::JENIS))],
        ], [], ['nama' => 'Nama periode', 'jenis' => 'Jenis zakat']);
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
        $ditahan = Mustahik::all()->filter->kurang()->count();
        if ($ditahan > 0) {
            $pesan .= " {$ditahan} mustahik tidak ikut dihitung karena syarat belum lengkap.";
        }

        return redirect('/periode/'.$periode->id)->with('status', $pesan);
    }

    public function penerima(Periode $periode, PenilaianService $layanan)
    {
        return view('periode.penerima', [
            'periode' => $periode,
            'penerima' => $layanan->peringkat($periode)->where('ditetapkan', true)->values(),
        ]);
    }

    public function laporan(Periode $periode, PenilaianService $layanan)
    {
        return view('periode.laporan', [
            'periode' => $periode,
            'penerima' => $layanan->peringkat($periode)->where('ditetapkan', true)->values(),
        ]);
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

    public function anggaran(Request $request, Periode $periode)
    {
        if ($periode->terkunci()) {
            return back()->withErrors(['periode' => 'Periode sudah dikunci. Anggaran tidak bisa diubah.']);
        }
        $data = $request->validate([
            'jenis' => ['sometimes', 'required', Rule::in(array_keys(Periode::JENIS))],
            'dana_tersedia' => ['required', 'integer', 'min:0', 'max:100000000000'],
            'besaran_bantuan' => ['required', 'integer', 'min:1', 'max:100000000000'],
        ], [], [
            'jenis' => 'Jenis zakat',
            'dana_tersedia' => 'Dana zakat tersedia',
            'besaran_bantuan' => 'Besaran bantuan per penerima',
        ]);

        if ((int) $data['besaran_bantuan'] !== (int) $periode->besaran_bantuan
            && $periode->penilaians()->whereNotNull('tersalurkan_at')->exists()) {
            return back()->withErrors(['besaran_bantuan' => 'Besaran tidak bisa diubah karena sudah ada zakat yang disalurkan.']);
        }

        if (isset($data['jenis']) && $periode->jenis !== null && $data['jenis'] !== $periode->jenis
            && $periode->penilaians()->whereNotNull('tersalurkan_at')->exists()) {
            return back()->withErrors(['jenis' => 'Jenis zakat tidak bisa diubah karena sudah ada yang disalurkan.']);
        }

        $periode->update($data);

        return redirect('/periode/'.$periode->id)->with('status', 'Dana zakat dan kuota penerima diperbarui.');
    }
}
