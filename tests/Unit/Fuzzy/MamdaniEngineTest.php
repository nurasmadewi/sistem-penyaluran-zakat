<?php

namespace Tests\Unit\Fuzzy;

use App\Fuzzy\FuzzyResult;
use App\Fuzzy\MamdaniEngine;
use PHPUnit\Framework\TestCase;

class MamdaniEngineTest extends TestCase
{
    private function engine(): MamdaniEngine
    {
        return new MamdaniEngine();
    }

    public function test_contoh_bab_3_4_4(): void
    {
        $r = $this->engine()->evaluate(1000, 4, 40, 30);

        $f = $r->fuzzifikasi;
        $this->assertEqualsWithDelta(0.5, $f['penghasilan']['rendah'], 1e-9);
        $this->assertEqualsWithDelta(0.5, $f['penghasilan']['sedang'], 1e-9);
        $this->assertEqualsWithDelta(0.0, $f['penghasilan']['tinggi'], 1e-9);
        $this->assertEqualsWithDelta(0.0, $f['tanggungan']['sedikit'], 1e-9);
        $this->assertEqualsWithDelta(0.5, $f['tanggungan']['sedang'], 1e-9);
        $this->assertEqualsWithDelta(0.5, $f['tanggungan']['banyak'], 1e-9);
        $this->assertEqualsWithDelta(0.4, $f['tempat_tinggal']['buruk'], 1e-9);
        $this->assertEqualsWithDelta(0.6, $f['tempat_tinggal']['cukup'], 1e-9);
        $this->assertEqualsWithDelta(0.0, $f['tempat_tinggal']['baik'], 1e-9);
        $this->assertEqualsWithDelta(0.8, $f['kesehatan']['buruk'], 1e-9);
        $this->assertEqualsWithDelta(0.2, $f['kesehatan']['cukup'], 1e-9);
        $this->assertEqualsWithDelta(0.0, $f['kesehatan']['baik'], 1e-9);

        $kode = array_column($r->aturanAktif, 'kode');
        $this->assertSame([
            'R10', 'R11', 'R13', 'R14', 'R19', 'R20', 'R22', 'R23',
            'R37', 'R38', 'R40', 'R41', 'R46', 'R47', 'R49', 'R50',
        ], $kode);
        $alpha = array_column($r->aturanAktif, 'alpha');
        foreach ([0.4, 0.2, 0.5, 0.2, 0.4, 0.2, 0.5, 0.2, 0.4, 0.2, 0.5, 0.2, 0.4, 0.2, 0.5, 0.2] as $i => $a) {
            $this->assertEqualsWithDelta($a, $alpha[$i], 1e-9);
        }

        $this->assertEqualsWithDelta(0.0, $r->agregasi['rendah'], 1e-9);
        $this->assertEqualsWithDelta(0.5, $r->agregasi['sedang'], 1e-9);
        $this->assertEqualsWithDelta(0.5, $r->agregasi['tinggi'], 1e-9);

        $this->assertEqualsWithDelta(63.85, $r->z, 0.01);
        $this->assertSame('sedang', $r->kategori);
    }

    public function test_nol_nol_nol_nol_tidak_error_dan_dalam_rentang(): void
    {
        $r = $this->engine()->evaluate(0, 0, 0, 0);
        $this->assertGreaterThanOrEqual(0, $r->z);
        $this->assertLessThanOrEqual(100, $r->z);
        $this->assertFalse(is_nan($r->z));
    }

    public function test_batas_atas_dan_penjepitan(): void
    {
        $batas = $this->engine()->evaluate(4000, 10, 100, 100);
        $this->assertSame($batas->z, $this->engine()->evaluate(9999, 99, 500, 500)->z);
        $this->assertSame(
            $this->engine()->evaluate(0, 0, 0, 0)->z,
            $this->engine()->evaluate(-5, -1, -9, -1)->z
        );
        $this->assertSame(['penghasilan' => 4000.0, 'tanggungan' => 10.0, 'tempat_tinggal' => 100.0, 'kesehatan' => 100.0],
            $this->engine()->evaluate(9999, 99, 500, 500)->input);
    }

    public function test_sapuan_grid_selalu_valid(): void
    {
        $e = $this->engine();
        for ($p = 0; $p <= 4000; $p += 500) {
            for ($t = 0; $t <= 10; $t += 2) {
                for ($h = 0; $h <= 100; $h += 25) {
                    for ($k = 0; $k <= 100; $k += 25) {
                        $z = $e->evaluate($p, $t, $h, $k)->z;
                        $this->assertFalse(is_nan($z), "NaN di $p,$t,$h,$k");
                        $this->assertGreaterThanOrEqual(0, $z);
                        $this->assertLessThanOrEqual(100, $z);
                    }
                }
            }
        }
    }

    public function test_deterministik_dan_bisa_diserialisasi(): void
    {
        $a = $this->engine()->evaluate(1000, 4, 40, 30);
        $b = $this->engine()->evaluate(1000, 4, 40, 30);
        $this->assertEquals($a, $b);
        $this->assertEquals($a, FuzzyResult::fromArray($a->toArray()));
        $this->assertEquals($a, FuzzyResult::fromArray(json_decode(json_encode($a->toArray()), true)));
    }

    public function test_kondisi_terburuk_lebih_tinggi_daripada_terbaik(): void
    {
        $miskin = $this->engine()->evaluate(0, 8, 0, 0);
        $mampu = $this->engine()->evaluate(4000, 0, 100, 100);
        $this->assertGreaterThan($mampu->z, $miskin->z);
        $this->assertSame('tinggi', $miskin->kategori);
        $this->assertSame('rendah', $mampu->kategori);
    }
}
