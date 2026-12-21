<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['kode', 'penghasilan', 'tanggungan', 'tempat_tinggal', 'kesehatan', 'prioritas'])]
class FuzzyRule extends Model
{
    protected $table = 'fuzzy_rules';
}
