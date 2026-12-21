<?php

namespace Tests\Feature;

use App\Fuzzy\Variables;
use App\Models\FuzzySet;
use App\Models\Mustahik;
use App\Models\Periode;
use App\Models\User;
use App\Services\PenilaianService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FiturProposalTest extends TestCase
{
    use RefreshDatabase;

    private function sebagai(string $role): static
    {
        return $this->actingAs(User::factory()->create(['role' => $role]));
    }

    private function contoh(array $o = []): Mustahik
    {
        return Mustahik::factory()->create($o + ['nama' => 'Contoh', 'penghasilan' => 1000000, 'tanggungan' => 4, 'skor_tempat_tinggal' => 40, 'skor_kesehatan' => 30]);
    }

    private function formulir(): array
    {
        return array_map(fn ($h) => array_map(fn ($k) => $k[1], $h), Variables::DEFAULT);
    }

    public function test_mustahik_tanpa_berkas_tidak_dihitung(): void
    {
        $this->contoh(['nama' => 'Lengkap']);
        $m = $this->contoh(['nama' => 'Kurang']);
        $periode = Periode::create(['nama' => 'P']);
        $layanan = app(PenilaianService::class);
        $this->assertSame(2, $layanan->hitung($periode));

        $m->update(['ada_sktm' => false]);
        $this->assertSame(['SKTM'], $m->kurang());
        $this->assertSame(1, $layanan->hitung($periode));
        $this->assertSame(['Lengkap'], $periode->penilaians()->pluck('nama')->all());
    }

    public function test_himpunan_bisa_diubah_dan_hasil_lama_tetap(): void
    {
        $this->contoh();
        $periode = Periode::create(['nama' => 'P']);
        app(PenilaianService::class)->hitung($periode);
        $lama = $periode->penilaians()->first();
        $this->assertEqualsWithDelta(63.85, $lama->z, 0.011);
        $kurva = $lama->kurvaKomposisi();

        $p = $this->formulir();
        $p['prioritas']['tinggi'] = [70, 90, 100, 100];
        $this->sebagai('sekretaris')->get('/himpunan')->assertOk();
        $this->post('/himpunan', ['p' => $p])->assertSessionHasNoErrors();
        $this->assertSame([70.0, 90.0, 100.0, 100.0], array_map('floatval', Variables::semua()['prioritas']['tinggi'][1]));
        $this->assertSame($kurva, $lama->fresh()->kurvaKomposisi());

        app(PenilaianService::class)->hitung($periode);
        $this->assertEqualsWithDelta(63.27, $periode->penilaians()->first()->z, 0.011);

        $this->post('/himpunan/reset');
        $this->assertSame(0, FuzzySet::count());
    }

    public function test_himpunan_yang_berlubang_atau_tidak_urut_ditolak(): void
    {
        $this->assertSame([], Variables::periksa(Variables::DEFAULT));

        $p = $this->formulir();
        $p['tanggungan']['sedang'] = [5, 3, 1];
        $this->sebagai('sekretaris')->post('/himpunan', ['p' => $p])->assertSessionHasErrors();

        $p = $this->formulir();
        $p['tanggungan'] = ['sedikit' => [0, 0, 1, 2], 'sedang' => [4, 5, 6], 'banyak' => [6, 7, 10, 10]];
        $this->post('/himpunan', ['p' => $p])->assertSessionHasErrors();
        $this->assertSame(0, FuzzySet::count());
    }

    public function test_daftar_penerima_dan_laporan_penyaluran(): void
    {
        $this->contoh();
        $periode = Periode::create(['nama' => 'P', 'dana_tersedia' => 1000000, 'besaran_bantuan' => 400000]);
        app(PenilaianService::class)->hitung($periode);
        $periode->penilaians()->first()->update(['ditetapkan' => true, 'tersalurkan_at' => now(), 'jumlah_disalurkan' => 400000]);

        $this->sebagai('bendahara')->get("/periode/{$periode->id}/penerima")->assertOk()->assertSee('Contoh');
        $this->sebagai('ketua')->get("/periode/{$periode->id}/laporan")->assertOk()
            ->assertSee('Rp400.000')->assertSee('Rp600.000');
    }

    public function test_hak_akses_mengikuti_tabel_proposal(): void
    {
        $this->contoh();
        $periode = Periode::create(['nama' => 'P']);
        app(PenilaianService::class)->hitung($periode);
        $id = $periode->penilaians()->first()->id;

        $this->sebagai('sekretaris')->post("/penilaian/$id/tetapkan")->assertForbidden();
        $this->post("/periode/{$periode->id}/anggaran")->assertForbidden();
        $this->get('/mustahik')->assertForbidden();
        $this->post("/periode/{$periode->id}/hitung")->assertForbidden();
        $this->get("/periode/{$periode->id}")->assertOk()->assertDontSee('Simpan anggaran');
        $this->sebagai('bidang_sosial')->get('/mustahik')->assertOk();
        $this->get('/himpunan')->assertForbidden();
    }

    public function test_periode_terkunci_dan_kuota(): void
    {
        $this->contoh();
        $periode = Periode::create(['nama' => 'P', 'dana_tersedia' => 100, 'besaran_bantuan' => 500]);
        app(PenilaianService::class)->hitung($periode);
        $p = $periode->penilaians()->first();

        $this->sebagai('ketua')->post("/penilaian/{$p->id}/tetapkan");
        $this->assertStringContainsString('melebihi kuota', session('status'));
        $p->update(['tersalurkan_at' => now()]);
        $this->post("/penilaian/{$p->id}/tetapkan")->assertSessionHasErrors();
        $this->assertTrue($p->fresh()->ditetapkan);

        $periode->update(['dikunci_at' => now()]);
        $this->sebagai('bendahara')->post("/periode/{$periode->id}/anggaran", ['dana_tersedia' => 1, 'besaran_bantuan' => 1])
            ->assertSessionHasErrors();
        $this->sebagai('bidang_sosial')->post("/penilaian/{$p->id}/salurkan")->assertSessionHasErrors();
        $this->assertTrue($p->fresh()->tersalurkan());
    }

    public function test_syarat_diperiksa_ulang_dan_nominal_dicatat_saat_salur(): void
    {
        $m = $this->contoh();
        $periode = Periode::create(['nama' => 'P', 'dana_tersedia' => 1000000, 'besaran_bantuan' => 400000]);
        app(PenilaianService::class)->hitung($periode);
        $p = $periode->penilaians()->first();

        $m->update(['ada_kk' => false]);
        $this->sebagai('ketua')->post("/penilaian/{$p->id}/tetapkan")->assertSessionHasErrors();
        $m->update(['ada_kk' => true]);
        $this->post("/penilaian/{$p->id}/tetapkan");
        $this->sebagai('bidang_sosial')->post("/penilaian/{$p->id}/salurkan");
        $this->assertSame(400000, (int) $p->fresh()->jumlah_disalurkan);

        $this->sebagai('bendahara')->post("/periode/{$periode->id}/anggaran", ['dana_tersedia' => 1000000, 'besaran_bantuan' => 999])
            ->assertSessionHasErrors('besaran_bantuan');
    }

    public function test_penerima_tidak_ditimpa_hitung_ulang_dan_sandi_tidak_disimpan(): void
    {
        $m = $this->contoh();
        $periode = Periode::create(['nama' => 'P']);
        app(PenilaianService::class)->hitung($periode);
        $periode->penilaians()->first()->update(['ditetapkan' => true]);
        $m->update(['nama' => 'Orang Lain', 'penghasilan' => 0]);
        app(PenilaianService::class)->hitung($periode);
        $this->assertSame('Contoh', $periode->penilaians()->first()->nama);

        $this->post('/login', ['email' => User::factory()->create()->email, 'password' => 'salah-sekali']);
        $this->assertNull(session()->getOldInput('password'));
    }
}
