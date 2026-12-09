<?php

namespace Tests\Unit\Fuzzy;

use App\Fuzzy\RuleBase;
use PHPUnit\Framework\TestCase;

class RuleBaseTest extends TestCase
{
    public function test_ada_27_aturan_dan_semua_kombinasi_muncul_sekali(): void
    {
        $rules = RuleBase::all();
        $this->assertCount(27, $rules);
        $kombinasi = [];
        foreach ($rules as $r) {
            $kombinasi[] = $r['penghasilan'].'|'.$r['tanggungan'].'|'.$r['tempat_tinggal'];
        }
        $this->assertCount(27, array_unique($kombinasi));
    }

    public function test_aturan_sesuai_tabel_3_6(): void
    {
        $diharapkan = [
            'R1' => ['rendah', 'sedikit', 'buruk', 'sedang'],
            'R4' => ['rendah', 'sedang', 'buruk', 'tinggi'],
            'R5' => ['rendah', 'sedang', 'cukup', 'sedang'],
            'R7' => ['rendah', 'banyak', 'buruk', 'tinggi'],
            'R8' => ['rendah', 'banyak', 'cukup', 'tinggi'],
            'R9' => ['rendah', 'banyak', 'baik', 'sedang'],
            'R12' => ['sedang', 'sedikit', 'baik', 'rendah'],
            'R16' => ['sedang', 'banyak', 'buruk', 'tinggi'],
            'R19' => ['tinggi', 'sedikit', 'buruk', 'sedang'],
            'R20' => ['tinggi', 'sedikit', 'cukup', 'rendah'],
            'R21' => ['tinggi', 'sedikit', 'baik', 'rendah'],
            'R24' => ['tinggi', 'sedang', 'baik', 'rendah'],
            'R27' => ['tinggi', 'banyak', 'baik', 'sedang'],
        ];
        $rules = RuleBase::all();
        foreach ($diharapkan as $kode => [$p, $t, $h, $out]) {
            $this->assertSame(
                ['penghasilan' => $p, 'tanggungan' => $t, 'tempat_tinggal' => $h, 'prioritas' => $out],
                $rules[$kode],
                "Aturan $kode tidak sesuai Tabel 3.6"
            );
        }
    }

    public function test_hanya_r12_r20_r21_r24_berhasil_rendah(): void
    {
        $rendah = array_keys(array_filter(RuleBase::all(), fn ($r) => $r['prioritas'] === 'rendah'));
        $this->assertSame(['R12', 'R20', 'R21', 'R24'], $rendah);
        $tinggi = array_keys(array_filter(RuleBase::all(), fn ($r) => $r['prioritas'] === 'tinggi'));
        $this->assertSame(['R4', 'R7', 'R8', 'R16'], $tinggi);
    }
}
