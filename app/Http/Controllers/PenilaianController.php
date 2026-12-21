<?php

namespace App\Http\Controllers;

use App\Models\Penilaian;

class PenilaianController extends Controller
{
    public function show(Penilaian $penilaian)
    {
        return view('periode.rincian', ['p' => $penilaian->load('periode'), 'd' => $penilaian->detail]);
    }

    public function tetapkan(Penilaian $penilaian)
    {
        if ($penilaian->periode->terkunci()) {
            return back()->withErrors(['penilaian' => 'Periode sudah dikunci. Penerima tidak bisa diubah.']);
        }
        if ($penilaian->ditetapkan && $penilaian->tersalurkan()) {
            return back()->withErrors(['penilaian' => 'Zakat sudah disalurkan. Batalkan catatan penyaluran lebih dulu.']);
        }
        $ditetapkan = ! $penilaian->ditetapkan;
        if ($ditetapkan && ! $penilaian->memenuhiSyarat()) {
            return back()->withErrors(['penilaian' => 'Syarat dasar mustahik ini belum lengkap atau datanya sudah dihapus.']);
        }
        $penilaian->update(['ditetapkan' => $ditetapkan]);

        $pesan = $ditetapkan
            ? $penilaian->nama.' ditandai sebagai penerima.'
            : 'Tanda penerima untuk '.$penilaian->nama.' dicabut.';
        // pengurus boleh melebihi kuota (keputusan akhir pada pengurus), tetapi diberi tahu
        $kuota = $penilaian->periode->kuotaPenerima();
        $jumlah = $penilaian->periode->penilaians()->where('ditetapkan', true)->count();
        if ($ditetapkan && $kuota !== null && $jumlah > $kuota) {
            $pesan .= " Perhatian: jumlah penerima ({$jumlah}) melebihi kuota ({$kuota}).";
        }

        return back()->with('status', $pesan);
    }

    public function salurkan(Penilaian $penilaian)
    {
        if (! $penilaian->ditetapkan) {
            return back()->withErrors(['penilaian' => 'Mustahik harus ditetapkan sebagai penerima terlebih dahulu sebelum dicatat penyalurannya.']);
        }

        if ($penilaian->periode->terkunci() && $penilaian->tersalurkan()) {
            return back()->withErrors(['penilaian' => 'Periode sudah dikunci. Catatan penyaluran tidak bisa dibatalkan.']);
        }

        $besaran = $penilaian->periode->besaran_bantuan;
        if (! $penilaian->tersalurkan()) {
            if (! $penilaian->memenuhiSyarat()) {
                return back()->withErrors(['penilaian' => 'Syarat dasar mustahik ini belum lengkap atau datanya sudah dihapus.']);
            }
            if (! $besaran) {
                return back()->withErrors(['penilaian' => 'Bendahara belum mengisi besaran per orang pada periode ini.']);
            }
        }

        $penilaian->update($penilaian->tersalurkan()
            // batal salur pada periode terbuka: tujuan dibaca ulang dari data mustahik
            ? ['tersalurkan_at' => null, 'jumlah_disalurkan' => null, 'tujuan_salur' => null]
            : ['tersalurkan_at' => now(), 'jumlah_disalurkan' => $besaran, 'tujuan_salur' => $penilaian->tujuan($penilaian->periode)]);

        return back()->with('status', $penilaian->tersalurkan()
            ? 'Penyaluran untuk '.$penilaian->nama.' dicatat.'
            : 'Status penyaluran untuk '.$penilaian->nama.' dibatalkan.');
    }
}
