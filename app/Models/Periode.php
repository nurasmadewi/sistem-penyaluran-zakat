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
            'dana_tersedia' => 'integer',
            'besaran_bantuan' => 'integer',
            'dikunci_at' => 'datetime',
        ];
    }

    public function kuotaPenerima(): ?int
    {
        if (! $this->dana_tersedia || ! $this->besaran_bantuan || $this->besaran_bantuan <= 0) {
            return null;
        }

        return intdiv($this->dana_tersedia, $this->besaran_bantuan);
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
