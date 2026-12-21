<?php

namespace Tests\Feature;

use App\Models\Mustahik;
use App\Models\Penilaian;
use App\Models\Periode;
use App\Models\User;
use App\Services\PenilaianService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use LogicException;
use Tests\TestCase;

class PenilaianTest extends TestCase
{
    use RefreshDatabase;

    private function masuk(string $role = 'sekretaris'): static
    {
        $user = User::factory()->create(['role' => $role]);

        return $this->actingAs($user);
    }

    private function layanan(): PenilaianService
    {
        return app(PenilaianService::class);
    }

    private function contoh(array $o = []): Mustahik
    {
        return Mustahik::factory()->create(array_merge(
            ['nama' => 'Contoh', 'penghasilan' => 1000000, 'tanggungan' => 4, 'skor_tempat_tinggal' => 40, 'skor_kesehatan' => 30], $o));
    }

    public function test_peringkat_dibagi_halaman_dan_nomor_tetap(): void
    {
        foreach (range(1, 12) as $i) {
            $this->contoh(['nama' => "Orang $i"]);
        }
        $periode = Periode::create(['nama' => 'P']);
        app(\App\Services\PenilaianService::class)->hitung($periode);
        $periode->penilaians()->first()->update(['ditetapkan' => true]);

        $this->masuk()->get("/periode/{$periode->id}?page=2")->assertOk()->assertSee('11-12 dari 12 data');
        $this->get("/periode/{$periode->id}?lihat=penerima")->assertSee('1-1 dari 1 data');
    }

    public function test_hitung_membuat_penilaian_sesuai_mesin_dan_contoh_proposal(): void
    {
        $this->contoh();
        $periode = Periode::create(['nama' => 'Ramadan 1447 H']);

        $this->assertSame(1, $this->layanan()->hitung($periode));

        $p = $periode->penilaians()->first();
        $this->assertEqualsWithDelta(63.85, (float) $p->z, 0.011);
        $this->assertSame('sedang', $p->kategori);
        $this->assertSame(1000000, $p->penghasilan);
        $this->assertSame('R10', $p->detail['aturan_aktif'][0]['kode']);
    }

    public function test_peringkat_urut_dari_prioritas_tertinggi(): void
    {
        $this->contoh(['nama' => 'Tengah']);
        $this->contoh(['nama' => 'Paling Butuh', 'penghasilan' => 0, 'tanggungan' => 8, 'skor_tempat_tinggal' => 0]);
        $this->contoh(['nama' => 'Mampu', 'penghasilan' => 4000000, 'tanggungan' => 0, 'skor_tempat_tinggal' => 100]);
        $periode = Periode::create(['nama' => 'P1']);
        $this->layanan()->hitung($periode);

        $this->assertSame(['Paling Butuh', 'Tengah', 'Mampu'], $this->layanan()->peringkat($periode)->pluck('nama')->all());
    }

    public function test_pemecah_seri_tanggungan_lalu_penghasilan_lalu_nama(): void
    {
        $periode = Periode::create(['nama' => 'Seri']);
        $dasar = ['periode_id' => $periode->id, 'skor_tempat_tinggal' => 40, 'detail' => [], 'z' => 50, 'kategori' => 'sedang', 'golongan' => 'miskin'];
        Penilaian::create($dasar + ['nama' => 'D', 'penghasilan' => 1000000, 'tanggungan' => 2]);
        Penilaian::create($dasar + ['nama' => 'C', 'penghasilan' => 2000000, 'tanggungan' => 5]);
        Penilaian::create($dasar + ['nama' => 'B', 'penghasilan' => 500000, 'tanggungan' => 5]);
        Penilaian::create($dasar + ['nama' => 'A', 'penghasilan' => 500000, 'tanggungan' => 5]);

        $this->assertSame(['A', 'B', 'C', 'D'], $this->layanan()->peringkat($periode)->pluck('nama')->all());
    }

    public function test_riwayat_tidak_berubah_saat_mustahik_diedit_atau_dihapus(): void
    {
        $m = $this->contoh(['nama' => 'Siti']);
        $periode = Periode::create(['nama' => 'P1']);
        $this->layanan()->hitung($periode);
        $zAwal = $periode->penilaians()->first()->z;

        $m->update(['penghasilan' => 9000000, 'tanggungan' => 0, 'nama' => 'Siti Baru']);
        $p = $periode->penilaians()->first();
        $this->assertSame(1000000, $p->penghasilan);
        $this->assertSame('Siti', $p->nama);
        $this->assertEquals($zAwal, $p->z);

        $m->delete();
        $this->assertSame(1, $periode->penilaians()->count());
        $this->assertNull($periode->penilaians()->first()->mustahik_id);

        $this->layanan()->hitung($periode); // hitung ulang tidak menghapus riwayat mustahik yang sudah dihapus
        $this->assertSame(1, $periode->penilaians()->count());
    }

    public function test_periode_tanpa_mustahik_tetap_tampil_dengan_pesan(): void
    {
        $periode = Periode::create(['nama' => 'Kosong']);
        $this->masuk()->get("/periode/{$periode->id}")
            ->assertOk()->assertSee('Belum ada mustahik untuk dinilai');
        $this->masuk('bendahara')->post("/periode/{$periode->id}/hitung")->assertRedirect("/periode/{$periode->id}");
        $this->assertSame(0, $periode->penilaians()->count());
        $this->get('/periode')->assertOk()->assertSee('Kosong');
    }

    public function test_input_identik_menghasilkan_urutan_stabil(): void
    {
        $this->contoh(['nama' => 'Zaki']);
        $this->contoh(['nama' => 'Adi']);
        $periode = Periode::create(['nama' => 'P']);
        $this->layanan()->hitung($periode);
        $a = $this->layanan()->peringkat($periode)->pluck('nama')->all();
        $this->layanan()->hitung($periode);
        $this->assertSame(['Adi', 'Zaki'], $a);
        $this->assertSame($a, $this->layanan()->peringkat($periode)->pluck('nama')->all());
    }

    public function test_hitung_ulang_mempertahankan_ditetapkan_dan_menyalin_penilaian_pengurus(): void
    {
        $this->contoh(['penilaian_pengurus' => 'tinggi']);
        $periode = Periode::create(['nama' => 'P']);
        $this->layanan()->hitung($periode);
        $p = $periode->penilaians()->first();
        $this->assertSame('tinggi', $p->penilaian_pengurus);

        $this->masuk('bendahara')->post("/penilaian/{$p->id}/tetapkan")->assertRedirect();
        $this->assertTrue($p->fresh()->ditetapkan);

        $this->layanan()->hitung($periode);
        $this->assertTrue($periode->penilaians()->first()->ditetapkan);
        $this->assertSame(1, $periode->penilaians()->count());

        $this->post("/penilaian/{$p->id}/tetapkan")->assertRedirect();
        $this->assertFalse($p->fresh()->ditetapkan);
    }

    public function test_periode_terkunci_menolak_hitung_tetapi_bisa_dibaca(): void
    {
        $this->contoh();
        $periode = Periode::create(['nama' => 'P']);
        $this->layanan()->hitung($periode);
        $this->masuk('bendahara')->post("/periode/{$periode->id}/kunci")->assertSessionHasErrors('periode');
        $periode->update(['dana_tersedia' => 1000000, 'besaran_bantuan' => 500000]);

        $this->masuk('bendahara')->post("/periode/{$periode->id}/kunci")->assertRedirect("/periode/{$periode->id}");
        $this->assertNotNull($periode->fresh()->dikunci_at);

        $this->masuk('bendahara')->post("/periode/{$periode->id}/hitung")->assertSessionHasErrors();
        $this->expectException(LogicException::class);
        try {
            $this->layanan()->hitung($periode->fresh());
        } finally {
            $this->get("/periode/{$periode->id}")->assertOk();
        }
    }

    public function test_halaman_rincian_menampilkan_langkah_perhitungan(): void
    {
        $this->contoh(['nama' => 'Budi']);
        $periode = Periode::create(['nama' => 'P']);
        $this->layanan()->hitung($periode);
        $p = $periode->penilaians()->first();

        $this->masuk()->get("/penilaian/{$p->id}")
            ->assertOk()
            ->assertSee('Budi')
            ->assertSee('R10')->assertSee('R50')
            ->assertSee('63,85')
            ->assertSee('Sedang');
    }

    public function test_halaman_peringkat_memuat_catatan_saran(): void
    {
        $this->contoh();
        $periode = Periode::create(['nama' => 'P']);
        $this->layanan()->hitung($periode);
        $this->masuk()->get("/periode/{$periode->id}")
            ->assertSee('Peringkat ini hanya saran; keputusan akhir ada pada pengurus.');
    }

    public function test_buat_periode_lewat_formulir_dan_validasi_nama(): void
    {
        $this->masuk('bendahara')->post('/periode', ['nama' => ''])->assertSessionHasErrors('nama');
        $this->post('/periode', ['nama' => 'Ramadan 1447 H'])->assertSessionHasErrors('jenis');
        $this->post('/periode', ['nama' => 'Ramadan 1447 H', 'jenis' => 'fitrah', 'dana_tersedia' => 150])->assertSessionHasErrors('besaran_bantuan');
        $this->post('/periode', ['nama' => 'Ramadan 1447 H', 'jenis' => 'fitrah', 'dana_tersedia' => 150, 'besaran_bantuan' => 2.5])->assertRedirect();
        $this->assertSame(60, Periode::latest('id')->first()->kuotaPenerima());
        $this->masuk()->post('/periode', ['nama' => 'X', 'jenis' => 'maal'])->assertForbidden();
        $this->assertSame('Zakat fitrah', Periode::latest('id')->first()->jenisLabel());
        $this->get('/periode')->assertOk()->assertSee('Zakat fitrah');
        $this->assertSame(1, Periode::count());
    }

    public function test_zakat_fitrah_boleh_berbentuk_uang(): void
    {
        $this->masuk('bendahara')->post('/periode', ['nama' => 'F', 'jenis' => 'fitrah', 'bentuk' => 'uang', 'dana_tersedia' => 1000000, 'besaran_bantuan' => 50000])->assertRedirect();
        $p = Periode::latest('id')->first();

        $this->assertFalse($p->beras());
        $this->assertSame('Rp50.000', $p->format($p->besaran_bantuan));
    }
}
