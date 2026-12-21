<?php

namespace Tests\Feature;

use App\Models\Penilaian;
use App\Models\Periode;
use App\Models\User;
use App\Services\KesesuaianService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KesesuaianTest extends TestCase
{
    use RefreshDatabase;

    private function baris(Periode $p, string $nama, string $sistem, ?string $pengurus): Penilaian
    {
        return Penilaian::create([
            'periode_id' => $p->id, 'nama' => $nama, 'penghasilan' => 1000000, 'tanggungan' => 3,
            'skor_tempat_tinggal' => 40, 'detail' => [], 'z' => 50, 'kategori' => $sistem,
            'penilaian_pengurus' => $pengurus,
        ]);
    }

    private function masuk(): static
    {
        return $this->actingAs(User::create(['name' => 'Pengurus', 'email' => 'pengurus@masjid.local', 'password' => 'rahasia123']));
    }

    public function test_akurasi_tiga_dari_empat_adalah_75_persen(): void
    {
        $p = Periode::create(['nama' => 'P']);
        $this->baris($p, 'A', 'tinggi', 'tinggi');
        $this->baris($p, 'B', 'sedang', 'sedang');
        $this->baris($p, 'C', 'rendah', 'rendah');
        $this->baris($p, 'D', 'sedang', 'tinggi');
        $this->baris($p, 'Tanpa nilai pengurus', 'sedang', null);

        $laporan = app(KesesuaianService::class)->laporan($p);

        $this->assertSame(4, $laporan['total']);
        $this->assertSame(3, $laporan['sesuai']);
        $this->assertEqualsWithDelta(75.0, $laporan['akurasi'], 1e-9);
        $this->assertCount(4, $laporan['baris']);
    }

    public function test_skala_lima_dipadankan_ke_tiga_kategori(): void
    {
        $p = Periode::create(['nama' => 'P']);
        foreach (['1' => 'rendah', '2' => 'rendah', '3' => 'sedang', '4' => 'tinggi', '5' => 'tinggi'] as $nilai => $sistem) {
            $this->baris($p, 'N'.$nilai, $sistem, (string) $nilai);
        }

        $this->assertSame(5, app(KesesuaianService::class)->laporan($p)['sesuai']);
    }

    public function test_tanpa_data_uji_akurasi_nol(): void
    {
        $p = Periode::create(['nama' => 'P']);
        $this->baris($p, 'A', 'tinggi', null);

        $laporan = app(KesesuaianService::class)->laporan($p);
        $this->assertSame(0, $laporan['total']);
        $this->assertSame(0.0, $laporan['akurasi']);

        $this->masuk()->get("/periode/{$p->id}/kesesuaian")->assertOk()->assertSee('Belum ada data uji');
    }

    public function test_halaman_menampilkan_rumus_angka_dan_baris_tidak_cocok(): void
    {
        $p = Periode::create(['nama' => 'P']);
        $this->baris($p, 'Cocok', 'tinggi', 'tinggi');
        $this->baris($p, 'Berbeda', 'sedang', 'tinggi');

        $this->masuk()->get("/periode/{$p->id}/kesesuaian")
            ->assertOk()
            ->assertSee('50,00')
            ->assertSee('1 / 2')
            ->assertSee('Berbeda')
            ->assertSee('Tidak sesuai');
    }
}
