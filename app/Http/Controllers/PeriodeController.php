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
            'bentuk' => ['sometimes', 'required', Rule::in(array_keys(Periode::BENTUK))],
            'dana_tersedia' => ['nullable', 'required_with:besaran_bantuan', 'numeric', 'min:0', 'max:100000000000'],
            'besaran_bantuan' => ['nullable', 'required_with:dana_tersedia', 'numeric', 'min:0.1', 'max:100000000000'],
        ], [], ['nama' => 'Nama periode', 'jenis' => 'Jenis zakat', 'bentuk' => 'Bentuk zakat', 'dana_tersedia' => 'Total zakat', 'besaran_bantuan' => 'Bagian per orang']);
        $periode = Periode::create($data);

        return redirect('/periode/'.$periode->id)->with('status', 'Periode dibuat. Selanjutnya klik "Hitung prioritas".');
    }

    public function show(Request $request, Periode $periode, PenilaianService $layanan)
    {
        $peringkat = $layanan->peringkat($periode);
        // kunci koleksi dipertahankan supaya nomor urut tetap nomor peringkat
        $lihat = is_string($x = $request->query('lihat')) ? $x : '';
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

    /** Menetapkan beberapa mustahik yang dicentang sekaligus. */
    public function tetapkanTerpilih(Request $request, Periode $periode)
    {
        if ($periode->terkunci()) {
            return back()->withErrors(['periode' => 'Periode sudah dikunci. Penerima tidak bisa diubah.']);
        }
        $data = $request->validate(['ids' => ['required', 'array'], 'ids.*' => ['integer']], ['ids.required' => 'Centang mustahik lebih dulu.']);
        // dibatasi pada periode ini; yang syaratnya tidak lengkap dilewati
        $dipilih = $periode->penilaians()->whereKey($data['ids'])->where('ditetapkan', false)->get();
        $baru = $dipilih->filter->memenuhiSyarat();
        $baru->each->update(['ditetapkan' => true]);

        $pesan = $baru->count().' penerima ditetapkan.';
        if ($dipilih->count() > $baru->count()) {
            $pesan .= ' '.($dipilih->count() - $baru->count()).' dilewati karena syaratnya belum lengkap.';
        }
        // boleh melebihi kuota (keputusan pada pengurus), tetapi diberi tahu
        $kuota = $periode->kuotaPenerima();
        $jumlah = $periode->penilaians()->where('ditetapkan', true)->count();
        if ($kuota !== null && $jumlah > $kuota) {
            $pesan .= " Perhatian: jumlah penerima ({$jumlah}) melebihi kuota ({$kuota}).";
        }

        return back()->with('status', $pesan);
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
        // periode tanpa zakat yang dikunci tidak akan pernah bisa disalurkan
        if (! $periode->terkunci() && ! $periode->besaran_bantuan) {
            return back()->withErrors(['periode' => 'Isi zakat tersedia dan bagian per orang sebelum mengunci periode.']);
        }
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
            'bentuk' => ['sometimes', 'required', Rule::in(array_keys(Periode::BENTUK))],
            'dana_tersedia' => ['required', 'numeric', 'min:0', 'max:100000000000'],
            'besaran_bantuan' => ['required', 'numeric', 'min:0.1', 'max:100000000000'],
        ], [], [
            'jenis' => 'Jenis zakat',
            'bentuk' => 'Bentuk zakat',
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

        if (isset($data['bentuk']) && $periode->bentukZakat() !== null && $data['bentuk'] !== $periode->bentukZakat()
            && $periode->penilaians()->whereNotNull('tersalurkan_at')->exists()) {
            return back()->withErrors(['bentuk' => 'Bentuk zakat tidak bisa diubah karena sudah ada yang disalurkan.']);
        }

        $periode->update($data);

        return redirect('/periode/'.$periode->id)->with('status', 'Dana zakat dan kuota penerima diperbarui.');
    }
}
