<?php

namespace App\Services;

use App\Models\Periode;
use Illuminate\Support\Collection;

/** Laporan kesesuaian hasil sistem dengan penilaian pengurus: rumus (3.5) proposal. */
class KesesuaianService
{
    /** @return array{total:int,sesuai:int,akurasi:float,baris:Collection} */
    public function laporan(Periode $periode): array
    {
        $baris = $periode->penilaians()
            ->whereNotNull('penilaian_pengurus')
            ->orderBy('nama')
            ->get()
            ->each(fn ($p) => $p->setAttribute('sesuai', $p->kategori === $p->penilaian_pengurus));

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
