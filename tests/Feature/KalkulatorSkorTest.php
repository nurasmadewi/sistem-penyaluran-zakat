<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KalkulatorSkorTest extends TestCase
{
    use RefreshDatabase;

    private function masuk(): void
    {
        $this->actingAs(User::create(['name' => 'P', 'email' => 'pengurus@masjid.local', 'password' => 'rahasia123', 'role' => 'bidang_sosial']));
    }

    public function test_bobot_default_berjumlah_seratus_persen(): void
    {
        $bobot = array_column(config('zakat.skor_rumah'), 'bobot');
        $this->assertSame([50, 25, 25], $bobot);
        $this->assertSame(100, array_sum($bobot));
    }

    public function test_formulir_menampilkan_kalkulator_dengan_bobot_dari_konfigurasi(): void
    {
        $this->masuk();
        config(['zakat.skor_rumah.bangunan.bobot' => 40, 'zakat.skor_rumah.kepemilikan.bobot' => 30, 'zakat.skor_rumah.kelayakan.bobot' => 30]);

        $html = $this->get('/mustahik/create')->assertOk()->getContent();

        $this->assertStringContainsString('Kondisi bangunan', $html);
        $this->assertStringContainsString('Status kepemilikan', $html);
        $this->assertStringContainsString('Kelayakan', $html);
        $this->assertStringContainsString('data-bobot="40"', $html);
        $this->assertStringContainsString('data-bobot="30"', $html);
        $this->assertStringContainsString('data-skor-otomatis', $html);
    }

    public function test_skor_hasil_kalkulator_dibulatkan_ke_bilangan_bulat_dan_tersimpan(): void
    {
        $this->masuk();
        // bangunan Cukup (50), mengontrak (50), kelayakan Buruk (0) = 37,5 -> 38 (kolom skor bilangan bulat)
        $this->post('/mustahik', [
            'nama' => 'Contoh', 'golongan' => 'miskin', 'penghasilan' => '1000000',
            'tanggungan' => 4, 'skor_tempat_tinggal' => 38, 'skor_kesehatan' => 80,
        ])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('mustahiks', ['nama' => 'Contoh', 'skor_tempat_tinggal' => 38]);
    }
}
