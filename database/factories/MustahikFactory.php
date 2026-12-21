<?php

namespace Database\Factories;

use App\Models\Mustahik;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Mustahik> */
class MustahikFactory extends Factory
{
    protected $model = Mustahik::class;

    public function definition(): array
    {
        return [
            'nama' => fake()->name(),
            'alamat' => fake()->streetAddress(),
            'golongan' => fake()->randomElement(['fakir', 'miskin']),
            'penghasilan' => fake()->numberBetween(0, 4000) * 1000,
            'tanggungan' => fake()->numberBetween(0, 10),
            'skor_tempat_tinggal' => fake()->numberBetween(0, 100),
            'skor_kesehatan' => fake()->numberBetween(0, 100),
            'penilaian_pengurus' => null,
            'catatan' => null,
            'terdata' => true,
            'ada_ktp' => true,
            'ada_kk' => true,
            'ada_sktm' => true,
        ];
    }
}
