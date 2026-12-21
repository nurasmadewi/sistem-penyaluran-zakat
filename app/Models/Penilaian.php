<?php

namespace App\Models;

use App\Fuzzy\Variables;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['periode_id', 'mustahik_id', 'nama', 'alamat', 'golongan', 'penghasilan', 'tanggungan', 'skor_tempat_tinggal',
    'skor_kesehatan', 'penilaian_pengurus', 'detail', 'z', 'kategori', 'ditetapkan', 'tersalurkan_at', 'jumlah_disalurkan'])]
class Penilaian extends Model
{
    protected $table = 'penilaians';

    protected function casts(): array
    {
        return [
            'detail' => 'array',
            'z' => 'float',
            'penghasilan' => 'integer',
            'tanggungan' => 'integer',
            'skor_tempat_tinggal' => 'integer',
            'skor_kesehatan' => 'integer',
            'ditetapkan' => 'boolean',
            'tersalurkan_at' => 'datetime',
        ];
    }

    /** Syarat dasar diperiksa ulang pada data mustahik saat ini. */
    public function memenuhiSyarat(): bool
    {
        $m = Mustahik::find($this->mustahik_id);

        return $m !== null && ! $m->kurang();
    }

    public function tersalurkan(): bool
    {
        return $this->tersalurkan_at !== null;
    }

    public function periode(): BelongsTo
    {
        return $this->belongsTo(Periode::class);
    }

    /** Titik [z, mu] himpunan hasil komposisi (Min lalu Max), untuk grafik rincian. */
    public function kurvaKomposisi(): array
    {
        $agregasi = $this->detail['agregasi'] ?? [];
        $titik = [];
        for ($z = 0; $z <= 100; $z++) {
            $mu = 0.0;
            foreach ($agregasi as $himpunan => $alpha) {
                $mu = max($mu, min((float) $alpha, Variables::keluaran($himpunan, $z, $this->detail['himpunan_keluaran'] ?? null)));
            }
            $titik[] = [$z, $mu];
        }

        return $titik;
    }
}
