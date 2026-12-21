<?php

namespace Tests\Feature;

use App\Exceptions\InvalidBackupException;
use App\Services\BackupService;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use PDO;
use Tests\TestCase;

class PulihkanGagalTest extends TestCase
{
    public function test_data_semula_kembali_bila_migrasi_cadangan_gagal(): void
    {
        $dir = sys_get_temp_dir().'/pulih-'.uniqid();
        mkdir($dir);
        touch($dir.'/aktif.sqlite');
        config(['database.connections.sqlite.database' => $dir.'/aktif.sqlite', 'zakat.backup_dir' => $dir]);
        DB::purge('sqlite');
        Artisan::call('migrate', ['--force' => true]);
        DB::table('periodes')->insert(['nama' => 'Semula']);

        // Tabel wajib ada, tetapi tanpa riwayat migrasi: migrasi pasti gagal.
        $pdo = new PDO('sqlite:'.$dir.'/rusak.sqlite');
        foreach (['users', 'mustahiks', 'periodes', 'penilaians'] as $tabel) {
            $pdo->exec("create table $tabel (id integer)");
        }
        $pdo = null;

        try {
            (new BackupService)->pulihkan($dir.'/rusak.sqlite');
            $this->fail('Seharusnya ditolak.');
        } catch (InvalidBackupException) {
            $this->assertSame('Semula', DB::table('periodes')->value('nama'));
        }
    }
}
