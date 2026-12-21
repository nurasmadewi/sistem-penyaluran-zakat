<?php

namespace App\Services;

use App\Models\Periode;
use Illuminate\Support\Collection;

/** Laporan kesesuaian hasil sistem dengan penilaian pengurus: rumus (3.5) proposal. */
class KesesuaianService
{
    /** Skala 1-5 dipadankan ke tiga kategori sistem: 1-2 rendah, 3 sedang, 4-5 tinggi. Data lama berupa kata dibiarkan. */
    public static function kategori(string $nilai): string
    {
        return ['1' => 'rendah', '2' => 'rendah', '3' => 'sedang', '4' => 'tinggi', '5' => 'tinggi'][$nilai] ?? $nilai;
    }

    /** @return array{total:int,sesuai:int,akurasi:float,baris:Collection} */
    public function laporan(Periode $periode): array
    {
        $baris = $periode->penilaians()
            ->whereNotNull('penilaian_pengurus')
            ->orderBy('nama')
            ->get()
            ->each(fn ($p) => $p->setAttribute('sesuai', $p->kategori === self::kategori($p->penilaian_pengurus)));

        $total = $baris->count();
        $sesuai = $baris->where('sesuai', true)->count();

        return [
            'total' => $total,
            'sesuai' => $sesuai,
            'akurasi' => $total === 0 ? 0.0 : $sesuai / $total * 100,
            'baris' => $baris,
        ];
    }
}
