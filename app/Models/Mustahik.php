<?php

namespace App\Models;

use Database\Factories\MustahikFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['nama', 'alamat', 'golongan', 'penghasilan', 'tanggungan', 'skor_tempat_tinggal', 'penilaian_pengurus', 'catatan'])]
class Mustahik extends Model
{
    /** @use HasFactory<MustahikFactory> */
    use HasFactory;

    protected $table = 'mustahiks';

    protected function casts(): array
    {
        return [
            'penghasilan' => 'integer',
            'tanggungan' => 'integer',
            'skor_tempat_tinggal' => 'integer',
        ];
    }

    /** Penghasilan dalam ribu rupiah, satuan masukan mesin fuzzy. */
    public function getPenghasilanRibuAttribute(): float
    {
        return ((int) $this->penghasilan) / 1000;
    }
}
