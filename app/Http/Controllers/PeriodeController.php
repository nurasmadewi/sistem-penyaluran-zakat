<?php

namespace App\Http\Controllers;

use App\Models\Mustahik;
use App\Models\Periode;
use App\Services\KesesuaianService;
use App\Services\PenilaianService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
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
            'dana_tersedia' => ['nullable', 'required_with:besaran_bantuan', 'numeric', 'min:0', 'max:100000000000'],
            'besaran_bantuan' => ['nullable', 'required_with:dana_tersedia', 'numeric', 'min:0.1', 'max:100000000000'],
        ], [], ['nama' => 'Nama periode', 'jenis' => 'Jenis zakat', 'dana_tersedia' => 'Total zakat', 'besaran_bantuan' => 'Bagian per orang']);
        $periode = Periode::create($data);

        return redirect('/periode/'.$periode->id)->with('status', 'Periode dibuat. Selanjutnya Sekretaris menghitung prioritas.');
    }

    public function show(Request $request, Periode $periode, PenilaianService $layanan)
    {
        $peringkat = $layanan->peringkat($periode);
        // kunci koleksi dipertahankan supaya nomor urut tetap nomor peringkat
        $lihat = (string) $request->query('lihat', '');
        $tampil = match ($lihat) {
            'penerima' => $peringkat->where('ditetapkan', true),
            'belum' => $peringkat->where('ditetapkan', false),
            default => $peringkat,
        };
        $hal = Paginator::resolveCurrentPage();

        return view('periode.show', [
            'periode' => $periode,
            'peringkat' => $peringkat,
            'lihat' => $lihat,
            'daftar' => new LengthAwarePaginator($tampil->forPage($hal, 10), $tampil->count(), 10, $hal,
                ['path' => $request->url(), 'query' => $request->query()]),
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
            ? 'Belum ada mustahik untuk dinilai. Mustahik mendaftar lewat formulir pendaftaran.'
            : "Prioritas {$jumlah} mustahik berhasil dihitung.";
        $ditahan = Mustahik::all()->filter->kurang()->count();
        if ($ditahan > 0) {
            $pesan .= " {$ditahan} mustahik tidak ikut dihitung karena syarat belum lengkap.";
        }

        return redirect('/periode/'.$periode->id)->with('status', $pesan);
    }

    /** Tandai peringkat teratas sebagai penerima sampai kuota terisi; yang sudah ditetapkan tetap. */
    public function tetapkanOtomatis(Periode $periode, PenilaianService $layanan)
    {
        $kuota = $periode->kuotaPenerima();
        if ($periode->terkunci() || $kuota === null) {
            return back()->withErrors(['periode' => $periode->terkunci() ? 'Periode sudah dikunci.' : 'Bendahara belum mengisi zakat tersedia dan besaran per orang.']);
        }
        $peringkat = $layanan->peringkat($periode);
        $sisa = $kuota - $peringkat->where('ditetapkan', true)->count();
        $baru = $peringkat->where('ditetapkan', false)->filter->memenuhiSyarat()->take(max(0, $sisa));
        $baru->each->update(['ditetapkan' => true]);

        return back()->with('status', $baru->count().' penerima ditetapkan sesuai urutan dan kuota. Periksa, lalu kunci periode untuk mengesahkan.');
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
            $periode->penilaians()->where('ditetapkan', true)->get()
                ->each(fn ($p) => $p->update(['tujuan_salur' => $p->tujuan($periode)]));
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
            'dana_tersedia' => ['required', 'numeric', 'min:0', 'max:100000000000'],
            'besaran_bantuan' => ['required', 'numeric', 'min:0.1', 'max:100000000000'],
        ], [], [
            'jenis' => 'Jenis zakat',
            'dana_tersedia' => 'Zakat tersedia',
            'besaran_bantuan' => 'Besaran bantuan per penerima',
        ]);

        if ((float) $data['besaran_bantuan'] !== (float) $periode->besaran_bantuan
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
