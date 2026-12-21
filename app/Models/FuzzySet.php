<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['variabel', 'himpunan', 'parameter'])]
class FuzzySet extends Model
{
    protected function casts(): array
    {
        return ['parameter' => 'array'];
    }
}
