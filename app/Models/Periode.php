<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nama', 'dikunci_at'])]
class Periode extends Model
{
    protected $table = 'periodes';

    protected function casts(): array
    {
        return ['dikunci_at' => 'datetime'];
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
