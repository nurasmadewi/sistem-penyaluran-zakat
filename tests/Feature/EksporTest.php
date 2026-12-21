<?php

namespace Tests\Feature;

use App\Models\Mustahik;
use App\Models\Periode;
use App\Models\User;
use App\Services\PenilaianService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EksporTest extends TestCase
{
    use RefreshDatabase;

    private const HEADER = ['Peringkat', 'Nama', 'Alamat', 'Golongan', 'Penghasilan', 'Tanggungan', 'Skor Tempat Tinggal', 'Skor Kesehatan', 'Skor Prioritas', 'Kategori', 'Ditetapkan', 'Tersalurkan', 'Tujuan penyaluran'];

    private function masuk(): static
    {
        return $this->actingAs(User::create(['name' => 'Pengurus', 'email' => 'pengurus@masjid.local', 'password' => 'rahasia123']));
    }

    private function csv(Periode $p): array
    {
        $isi = $this->masuk()->get("/periode/{$p->id}/ekspor.csv")->streamedContent();
        $this->assertStringStartsWith("\xEF\xBB\xBF", $isi);
        $baris = array_filter(explode("\r\n", substr($isi, 3)), fn ($b) => $b !== '');

        return array_map(fn ($b) => str_getcsv($b, ';', '"', ''), array_values($baris));
    }

    public function test_csv_punya_bom_header_dan_urutan_peringkat(): void
    {
        Mustahik::factory()->create(['nama' => 'Tengah', 'penghasilan' => 1000000, 'tanggungan' => 4, 'skor_tempat_tinggal' => 40, 'skor_kesehatan' => 30]);
        Mustahik::factory()->create(['nama' => 'Paling Butuh', 'penghasilan' => 0, 'tanggungan' => 8, 'skor_tempat_tinggal' => 0, 'skor_kesehatan' => 0]);
        $p = Periode::create(['nama' => 'Ramadan 1447 H']);
        app(PenilaianService::class)->hitung($p);

        $rows = $this->csv($p);

        $this->assertSame(self::HEADER, $rows[0]);
        $this->assertCount(3, $rows);
        $this->assertSame('1', $rows[1][0]);
        $this->assertSame('Paling Butuh', $rows[1][1]);
        $this->assertSame('Tengah', $rows[2][1]);
        $this->assertSame('63,85', $rows[2][8]);
        $this->assertSame('1000000', $rows[2][4]);
    }

    public function test_nama_dengan_pemisah_dan_kutip_tetap_valid(): void
    {
        Mustahik::factory()->create(['nama' => 'Budi; "Si, Gagah" Jr', 'alamat' => 'Jl. A, No 1']);
        $p = Periode::create(['nama' => 'P']);
        app(PenilaianService::class)->hitung($p);

        $rows = $this->csv($p);
        $this->assertSame('Budi; "Si, Gagah" Jr', $rows[1][1]);
        $this->assertSame('Jl. A, No 1', $rows[1][2]);
        $this->assertCount(count(self::HEADER), $rows[1]);
    }

    public function test_sel_berawalan_rumus_dinetralkan(): void
    {
        Mustahik::factory()->create(['nama' => '=HYPERLINK("http://x")']);
        $p = Periode::create(['nama' => 'P']);
        app(PenilaianService::class)->hitung($p);

        $this->assertSame('\'=HYPERLINK("http://x")', $this->csv($p)[1][1]);
    }

    public function test_periode_kosong_hanya_header(): void
    {
        $p = Periode::create(['nama' => 'Kosong']);
        $rows = $this->csv($p);
        $this->assertSame([self::HEADER], $rows);
    }

    public function test_halaman_cetak(): void
    {
        Mustahik::factory()->create(['nama' => 'Siti']);
        $p = Periode::create(['nama' => 'Ramadan 1447 H']);
        app(PenilaianService::class)->hitung($p);

        $this->masuk()->get("/periode/{$p->id}/cetak")
            ->assertOk()
            ->assertSee('Ramadan 1447 H')
            ->assertSee('Siti')
            ->assertSee('Peringkat ini hanya saran; keputusan akhir ada pada pengurus.');
    }

    public function test_tamu_tidak_bisa_mengekspor(): void
    {
        User::create(['name' => 'Pengurus', 'email' => 'pengurus@masjid.local', 'password' => 'rahasia123']);
        $p = Periode::create(['nama' => 'P']);
        $this->get("/periode/{$p->id}/ekspor.csv")->assertRedirect('/login');
        $this->get("/periode/{$p->id}/cetak")->assertRedirect('/login');
    }
}
