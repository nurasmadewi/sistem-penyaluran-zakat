<?php

namespace Tests\Feature;

use App\Exceptions\InvalidBackupException;
use App\Models\Mustahik;
use App\Models\User;
use App\Services\BackupService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use PDO;
use Tests\TestCase;

class CadanganTest extends TestCase
{
    private string $dbFile;

    private string $dir;

    protected function setUp(): void
    {
        parent::setUp();
        $this->dir = sys_get_temp_dir().DIRECTORY_SEPARATOR.'zakat-test-'.uniqid();
        mkdir($this->dir);
        $this->dbFile = $this->dir.DIRECTORY_SEPARATOR.'aktif.sqlite';
        touch($this->dbFile);
        config([
            'database.connections.sqlite.database' => $this->dbFile,
            'zakat.backup_dir' => $this->dir.DIRECTORY_SEPARATOR.'backup',
        ]);
        DB::purge('sqlite');
        Artisan::call('migrate', ['--force' => true]);
    }

    protected function tearDown(): void
    {
        DB::disconnect('sqlite');
        foreach (glob($this->dir.'/{,backup/}*', GLOB_BRACE) ?: [] as $f) {
            is_file($f) && @unlink($f);
        }
        @rmdir($this->dir.'/backup');
        @rmdir($this->dir);
        parent::tearDown();
    }

    private function layanan(): BackupService
    {
        return app(BackupService::class);
    }

    private function jumlahMustahik(string $berkas): int
    {
        $pdo = new PDO('sqlite:'.$berkas);

        return (int) $pdo->query('select count(*) from mustahiks')->fetchColumn();
    }

    private function masuk(): static
    {
        return $this->actingAs(User::create(['name' => 'Pengurus', 'email' => 'pengurus@masjid.local', 'password' => 'rahasia123']));
    }

    public function test_buat_menghasilkan_file_sqlite_valid_berisi_data(): void
    {
        Mustahik::factory()->count(3)->create();
        $path = $this->layanan()->buat();

        $this->assertFileExists($path);
        $this->assertSame("SQLite format 3\0", file_get_contents($path, false, null, 0, 16));
        $this->assertSame(3, $this->jumlahMustahik($path));
    }

    public function test_unduh_mengirim_file_cadangan(): void
    {
        Mustahik::factory()->create();
        $response = $this->masuk()->get('/cadangan/unduh');
        $response->assertOk();
        $this->assertStringContainsString('zakat-', $response->headers->get('content-disposition'));
        $this->assertStringContainsString('.sqlite', $response->headers->get('content-disposition'));
    }

    public function test_pulihkan_dari_cadangan_valid_mengembalikan_data_lama(): void
    {
        Mustahik::factory()->create(['nama' => 'Lama']);
        $cadangan = $this->layanan()->buat();
        Mustahik::factory()->create(['nama' => 'Baru']);
        $this->assertSame(2, Mustahik::count());
        $sebelum = count(glob(config('zakat.backup_dir').'/*.sqlite'));

        $this->layanan()->pulihkan($cadangan);

        $this->assertSame(['Lama'], Mustahik::pluck('nama')->all());
        $sesudah = glob(config('zakat.backup_dir').'/*.sqlite');
        $this->assertCount($sebelum + 1, $sesudah, 'harus ada cadangan otomatis dari data sebelum dipulihkan');
        $this->assertTrue(
            collect($sesudah)->contains(fn ($f) => $this->jumlahMustahik($f) === 2),
            'cadangan otomatis memuat data sebelum dipulihkan'
        );
    }

    public function test_berkas_tidak_valid_ditolak_dan_data_aktif_utuh(): void
    {
        Mustahik::factory()->count(2)->create();

        $teks = $this->dir.'/teks.sqlite';
        file_put_contents($teks, 'ini bukan database');
        $kosong = $this->dir.'/kosong.sqlite';
        file_put_contents($kosong, '');
        $tanpaTabel = $this->dir.'/tanpa-tabel.sqlite';
        $pdo = new PDO('sqlite:'.$tanpaTabel);
        $pdo->exec('create table lain (id integer)');
        $pdo = null;
        $rusak = $this->dir.'/rusak.sqlite';
        file_put_contents($rusak, "SQLite format 3\0".random_bytes(2000));

        foreach ([$teks, $kosong, $tanpaTabel, $rusak, $this->dir.'/tidak-ada.sqlite'] as $berkas) {
            try {
                $this->layanan()->pulihkan($berkas);
                $this->fail("Seharusnya ditolak: $berkas");
            } catch (InvalidBackupException) {
                $this->assertSame(2, Mustahik::count(), "Data aktif berubah setelah menolak $berkas");
            }
        }
    }

    public function test_unggah_berkas_rusak_lewat_formulir_menampilkan_galat(): void
    {
        Mustahik::factory()->create();
        $file = UploadedFile::fake()->createWithContent('cadangan.sqlite', 'bukan sqlite');

        $this->masuk()->post('/cadangan/pulihkan', ['berkas' => $file])->assertSessionHasErrors('berkas');
        $this->assertSame(1, Mustahik::count());
    }

    public function test_unggah_berkas_valid_lewat_formulir_memulihkan_dan_mengarahkan_ke_login(): void
    {
        Mustahik::factory()->create(['nama' => 'Lama']);
        $cadangan = $this->layanan()->buat();
        Mustahik::factory()->create(['nama' => 'Baru']);

        $file = new UploadedFile($cadangan, 'cadangan.sqlite', null, null, true);
        $this->masuk()->post('/cadangan/pulihkan', ['berkas' => $file])->assertRedirect('/login');
        $this->assertSame(['Lama'], Mustahik::pluck('nama')->all());
    }

    public function test_halaman_cadangan_memuat_peringatan_data_pribadi(): void
    {
        $this->masuk()->get('/cadangan')->assertOk()->assertSee('berisi data pribadi');
    }

    public function test_tamu_tidak_bisa_mengakses_cadangan(): void
    {
        User::create(['name' => 'Pengurus', 'email' => 'pengurus@masjid.local', 'password' => 'rahasia123']);
        $this->get('/cadangan')->assertRedirect('/login');
        $this->get('/cadangan/unduh')->assertRedirect('/login');
    }
}
