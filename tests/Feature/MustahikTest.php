<?php

namespace Tests\Feature;

use App\Models\Mustahik;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class MustahikTest extends TestCase
{
    use RefreshDatabase;

    private function masuk(): static
    {
        $user = User::create(['name' => 'Pengurus', 'email' => 'pengurus@masjid.local', 'password' => 'rahasia123', 'role' => 'sekretaris']);

        return $this->actingAs($user);
    }

    private function data(array $override = []): array
    {
        return array_merge([
            'nama' => 'Budi Santoso',
            'alamat' => 'Blok A1 No 3',
            'golongan' => 'miskin',
            'penghasilan' => 1000000,
            'tanggungan' => 4,
            'skor_tempat_tinggal' => 40,
            'skor_kesehatan' => 30,
            'penilaian_pengurus' => '',
            'catatan' => '',
        ], $override);
    }

    public function test_saat_verifikasi_data_pendaftar_tidak_bisa_diubah(): void
    {
        $m = Mustahik::factory()->create(['nama' => 'Asli', 'penghasilan' => 500000, 'tanggungan' => 3, 'terdata' => false]);
        $this->masuk()->get("/mustahik/{$m->id}/edit")->assertSee('Data pendaftar')->assertDontSee('name="nama"', false);
        $this->put("/mustahik/{$m->id}", ['nama' => 'Palsu', 'penghasilan' => 0, 'tanggungan' => 9, 'golongan' => 'fakir',
            'status_rumah' => 'kontrak', 'skor_tempat_tinggal' => 25, 'skor_kesehatan' => 50, 'ada_ktp' => 1, 'ada_kk' => 1, 'terdata' => 1])
            ->assertSessionHasNoErrors();

        $m->refresh();
        $this->assertSame(['Asli', 500000, 3], [$m->nama, $m->penghasilan, $m->tanggungan]);
        $this->assertSame(['fakir', 'kontrak', 25], [$m->golongan, $m->status_rumah, $m->skor_tempat_tinggal]);
        $this->assertSame([], $m->kurang());
    }

    public function test_tabel_dibagi_halaman_dan_bisa_difilter(): void
    {
        Mustahik::factory()->count(12)->create(['golongan' => 'miskin', 'terdata' => true, 'ada_ktp' => true, 'ada_kk' => true]);
        Mustahik::factory()->create(['nama' => 'Menunggu Satu', 'golongan' => 'fakir', 'terdata' => false]);
        $this->masuk()->get('/mustahik')->assertSee('1-10 dari 13 data');
        $this->get('/mustahik?page=2')->assertSee('11-13 dari 13 data');
        $this->get('/mustahik?status=menunggu')->assertSee('1-1 dari 1 data')->assertSee('Menunggu Satu');
        $this->get('/mustahik?status=terverifikasi&golongan=miskin')->assertSee('1-10 dari 12 data')->assertDontSee('Menunggu Satu');
    }

    public function test_tamu_tidak_bisa_membuka_daftar(): void
    {
        User::create(['name' => 'Pengurus', 'email' => 'pengurus@masjid.local', 'password' => 'rahasia123', 'role' => 'sekretaris']);
        $this->get('/mustahik')->assertRedirect('/login');
    }

    public function test_data_terverifikasi_dibaca_saja_tanpa_tombol_ubah(): void
    {
        $m = Mustahik::factory()->create(['nama' => 'Sudah', 'terdata' => true]);
        $this->masuk()->get('/mustahik')->assertDontSee('aria-label="Ubah', false)->assertSee('/mustahik/'.$m->id, false);
        $this->get("/mustahik/{$m->id}")->assertOk()->assertDontSee('name="nama"', false)->assertSee('Perbaiki data');
    }

    public function test_tujuan_uang_bisa_tunai_bank_atau_ewallet(): void
    {
        $m = Mustahik::factory()->create(['nama' => 'Ani', 'nama_bank' => 'DANA', 'no_rekening' => '081234567']);
        $this->assertSame('DANA 081234567 a.n. Ani', $m->rekening());
        $this->masuk()->put("/mustahik/{$m->id}", $this->data(['nama_bank' => 'BSI', 'no_rekening' => '']))->assertSessionHasErrors('no_rekening');
        $this->put("/mustahik/{$m->id}", $this->data(['nama_bank' => '', 'no_rekening' => '081234567']))->assertSessionHasNoErrors();
        $this->assertSame('Tunai', $m->fresh()->rekening());
    }

    public function test_admin_tidak_bisa_menambah_mustahik(): void
    {
        $this->masuk()->post('/mustahik', $this->data())->assertStatus(405);
        $this->assertSame(0, Mustahik::count());
    }

    public function test_nilai_nol_adalah_data_sah(): void
    {
        $m = Mustahik::factory()->create();
        $this->masuk()->put("/mustahik/{$m->id}", $this->data(['penghasilan' => 0, 'tanggungan' => 0, 'skor_tempat_tinggal' => 0]))
            ->assertSessionHasNoErrors();
        $this->assertSame(0, $m->fresh()->penghasilan);
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('dataTidakValid')]
    public function test_validasi_menolak(array $override, string $kolom): void
    {
        $m = Mustahik::factory()->create(['nama' => 'Tetap']);
        $this->masuk()->put("/mustahik/{$m->id}", $this->data($override))->assertSessionHasErrors($kolom);
        $this->assertSame('Tetap', $m->fresh()->nama);
    }

    public static function dataTidakValid(): array
    {
        return [
            'nama kosong' => [['nama' => ''], 'nama'],
            'penghasilan negatif' => [['penghasilan' => -1], 'penghasilan'],
            'penghasilan bukan angka' => [['penghasilan' => 'abc'], 'penghasilan'],
            'tanggungan terlalu besar' => [['tanggungan' => 51], 'tanggungan'],
            'tanggungan negatif' => [['tanggungan' => -1], 'tanggungan'],
            'skor di atas 100' => [['skor_tempat_tinggal' => 101], 'skor_tempat_tinggal'],
            'skor negatif' => [['skor_tempat_tinggal' => -1], 'skor_tempat_tinggal'],
            'kesehatan di atas 100' => [['skor_kesehatan' => 101], 'skor_kesehatan'],
            'kesehatan negatif' => [['skor_kesehatan' => -1], 'skor_kesehatan'],
            'golongan salah' => [['golongan' => 'kaya'], 'golongan'],
            'penilaian pengurus salah' => [['penilaian_pengurus' => 'x'], 'penilaian_pengurus'],
        ];
    }

    public function test_ubah_dan_hapus(): void
    {
        $m = Mustahik::factory()->create(['nama' => 'Lama']);
        $this->masuk()->put("/mustahik/{$m->id}", $this->data(['nama' => 'Baru']))->assertRedirect('/mustahik');
        $this->assertSame('Baru', $m->fresh()->nama);

        $this->delete("/mustahik/{$m->id}")->assertRedirect('/mustahik');
        $this->assertSame(0, Mustahik::count());
    }

    public function test_pencarian_menyaring_nama_dan_alamat(): void
    {
        Mustahik::factory()->create(['nama' => 'Siti Aminah', 'alamat' => 'Blok B']);
        Mustahik::factory()->create(['nama' => 'Joko', 'alamat' => 'Blok Z9']);
        $this->masuk()->get('/mustahik?q=siti')->assertSee('Siti Aminah')->assertDontSee('Joko');
        $this->get('/mustahik?q=Z9')->assertSee('Joko')->assertDontSee('Siti Aminah');
    }

    public function test_daftar_kosong_menampilkan_pesan(): void
    {
        $this->masuk()->get('/mustahik')->assertOk()->assertSee('Belum ada data mustahik');
    }

    public function test_tidak_ada_kolom_nik_atau_kk(): void
    {
        foreach (['nik', 'kk', 'no_kk', 'no_ktp'] as $kolom) {
            $this->assertFalse(Schema::hasColumn('mustahiks', $kolom));
        }
    }

    public function test_penghasilan_ribu_adalah_rupiah_dibagi_seribu(): void
    {
        $this->assertSame(1500.0, (new Mustahik(['penghasilan' => 1500000]))->penghasilan_ribu);
        $this->assertSame(0.0, (new Mustahik(['penghasilan' => 0]))->penghasilan_ribu);
    }
}
