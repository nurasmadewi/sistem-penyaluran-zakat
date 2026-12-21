<?php

namespace App\Models;

use Database\Factories\MustahikFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['nama', 'alamat', 'golongan', 'penghasilan', 'tanggungan', 'skor_tempat_tinggal', 'skor_kesehatan', 'penilaian_pengurus', 'catatan', 'terdata', 'ada_ktp', 'ada_kk', 'ada_sktm'])]
class Mustahik extends Model
{
    /** @use HasFactory<MustahikFactory> */
    use HasFactory;

    protected $table = 'mustahiks';

    /** Syarat dasar sebelum dinilai (proposal 3.4.2). */
    public const SYARAT = ['terdata' => 'Terdata resmi', 'ada_ktp' => 'KTP', 'ada_kk' => 'Kartu Keluarga', 'ada_sktm' => 'SKTM'];

    /** @return list<string> syarat yang belum dipenuhi */
    public function kurang(): array
    {
        return array_values(array_filter(self::SYARAT, fn ($k) => ! $this->$k, ARRAY_FILTER_USE_KEY));
    }

    protected function casts(): array
    {
        return [
            'penghasilan' => 'integer',
            'tanggungan' => 'integer',
            'skor_tempat_tinggal' => 'integer',
            'skor_kesehatan' => 'integer',
            'terdata' => 'boolean',
            'ada_ktp' => 'boolean',
            'ada_kk' => 'boolean',
            'ada_sktm' => 'boolean',
        ];
    }

    /** Penghasilan dalam ribu rupiah, satuan masukan mesin fuzzy. */
    public function getPenghasilanRibuAttribute(): float
    {
        return ((int) $this->penghasilan) / 1000;
    }
}
