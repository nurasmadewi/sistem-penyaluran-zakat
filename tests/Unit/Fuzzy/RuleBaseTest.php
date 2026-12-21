<?php

namespace Tests\Unit\Fuzzy;

use App\Fuzzy\RuleBase;
use PHPUnit\Framework\TestCase;

class RuleBaseTest extends TestCase
{
    public function test_ada_81_aturan_dan_semua_kombinasi_muncul_sekali(): void
    {
        $rules = RuleBase::all();
        $this->assertCount(81, $rules);
        $kombinasi = [];
        foreach ($rules as $r) {
            $kombinasi[] = $r['penghasilan'].'|'.$r['tanggungan'].'|'.$r['tempat_tinggal'].'|'.$r['kesehatan'];
        }
        $this->assertCount(81, array_unique($kombinasi));
    }

    public function test_aturan_sesuai_tabel_3_7(): void
    {
        $diharapkan = [
            'R1' => ['rendah', 'sedikit', 'buruk', 'buruk', 'tinggi'],
            'R9' => ['rendah', 'sedikit', 'baik', 'baik', 'rendah'],
            'R10' => ['rendah', 'sedang', 'buruk', 'buruk', 'tinggi'],
            'R13' => ['rendah', 'sedang', 'cukup', 'buruk', 'tinggi'],
            'R14' => ['rendah', 'sedang', 'cukup', 'cukup', 'sedang'],
            'R33' => ['sedang', 'sedikit', 'cukup', 'baik', 'rendah'],
            'R46' => ['sedang', 'banyak', 'buruk', 'buruk', 'tinggi'],
            'R63' => ['tinggi', 'sedikit', 'baik', 'baik', 'rendah'],
            'R73' => ['tinggi', 'banyak', 'buruk', 'buruk', 'tinggi'],
            'R81' => ['tinggi', 'banyak', 'baik', 'baik', 'rendah'],
        ];
        $rules = RuleBase::all();
        foreach ($diharapkan as $kode => [$p, $t, $h, $k, $out]) {
            $this->assertSame(
                ['penghasilan' => $p, 'tanggungan' => $t, 'tempat_tinggal' => $h, 'kesehatan' => $k, 'prioritas' => $out],
                $rules[$kode],
                "Aturan $kode tidak sesuai Tabel 3.7"
            );
        }
    }
}
