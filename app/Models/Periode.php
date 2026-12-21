<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nama', 'jenis', 'dana_tersedia', 'besaran_bantuan', 'dikunci_at'])]
class Periode extends Model
{
    protected $table = 'periodes';

    public const JENIS = ['fitrah' => 'Zakat fitrah', 'maal' => 'Zakat maal'];

    public function jenisLabel(): string
    {
        return self::JENIS[$this->jenis] ?? 'Jenis belum diisi';
    }

    protected function casts(): array
    {
        return [
            'dana_tersedia' => 'float',
            'besaran_bantuan' => 'float',
            'dikunci_at' => 'datetime',
        ];
    }

    public function kuotaPenerima(): ?int
    {
        if (! $this->dana_tersedia || ! $this->besaran_bantuan || $this->besaran_bantuan <= 0) {
            return null;
        }

        return (int) floor($this->dana_tersedia / $this->besaran_bantuan + 1e-9);
    }

    /** Zakat fitrah disalurkan sebagai beras (kg), zakat maal sebagai uang. */
    public function beras(): bool
    {
        return $this->jenis === 'fitrah';
    }

    public function satuan(): string
    {
        return $this->beras() ? 'kg beras' : 'Rp';
    }

    public function format(int|float|string|null $x): string
    {
        if ($x === null) {
            return '-';
        }

        return $this->beras()
            ? rtrim(rtrim(number_format((float) $x, 2, ',', '.'), '0'), ',').' kg'
            : 'Rp'.number_format((float) $x, 0, ',', '.');
    }

    public function penilaians(): HasMany
    {
        return $this->hasMany(Penilaian::class);
    }

    public function terkunci(): bool
    {
        return $this->dikunci_at !== null;
    }
}
