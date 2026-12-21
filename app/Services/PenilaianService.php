<?php

namespace App\Services;

use App\Fuzzy\MamdaniEngine;
use App\Models\Mustahik;
use App\Models\Penilaian;
use App\Models\Periode;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use LogicException;

class PenilaianService
{
    public function __construct(private MamdaniEngine $engine) {}

    /**
     * Hitung (atau hitung ulang) prioritas seluruh mustahik saat ini ke dalam periode.
     * Penilaian mustahik yang sudah dihapus dari data tidak dihapus (riwayat).
     *
     * @return int jumlah mustahik yang dihitung
     */
    public function hitung(Periode $periode): int
    {
        if ($periode->terkunci()) {
            throw new LogicException('Periode ini sudah dikunci dan tidak dapat dihitung ulang.');
        }

        return DB::transaction(function () use ($periode) {
            $jumlah = 0;
            $ditahan = [];
            foreach (Mustahik::query()->orderBy('id')->get() as $m) {
                if ($m->kurang()) {
                    $ditahan[] = $m->id;

                    continue;
                }
                // baris yang sudah ditetapkan Ketua tidak ditimpa; cabut dulu bila datanya perlu diperbarui
                if (Penilaian::where(['periode_id' => $periode->id, 'mustahik_id' => $m->id, 'ditetapkan' => true])->exists()) {
                    continue;
                }
                $hasil = $this->engine->evaluate($m->penghasilan_ribu, $m->tanggungan, $m->skor_tempat_tinggal, $m->skor_kesehatan);
                Penilaian::updateOrCreate(
                    ['periode_id' => $periode->id, 'mustahik_id' => $m->id],
                    [
                        'nama' => $m->nama,
                        'alamat' => $m->alamat,
                        'golongan' => $m->golongan,
                        'penghasilan' => $m->penghasilan,
                        'tanggungan' => $m->tanggungan,
                        'skor_tempat_tinggal' => $m->skor_tempat_tinggal,
                        'skor_kesehatan' => $m->skor_kesehatan,
                        'penilaian_pengurus' => $m->penilaian_pengurus,
                        'detail' => $hasil->toArray(),
                        'z' => round($hasil->z, 2),
                        'kategori' => $hasil->kategori,
                    ]
                );
                $jumlah++;
            }

            // yang syaratnya tidak lengkap dikeluarkan dari peringkat, kecuali sudah ditetapkan
            Penilaian::where('periode_id', $periode->id)->whereIn('mustahik_id', $ditahan)->where('ditetapkan', false)->delete();

            return $jumlah;
        });
    }

    /** Urut: z menurun, tanggungan menurun, penghasilan menaik, nama menaik, id menaik. */
    public function peringkat(Periode $periode): Collection
    {
        return Penilaian::query()
            ->where('periode_id', $periode->id)
            ->orderByDesc('z')
            ->orderByDesc('tanggungan')
            ->orderBy('penghasilan')
            ->orderBy('nama')
            ->orderBy('id')
            ->get();
    }
}
