<?php

namespace App\Services;

use App\Exceptions\InvalidBackupException;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use PDO;
use PDOException;
use Throwable;

class BackupService
{
    private const TABEL_WAJIB = ['users', 'mustahiks', 'periodes', 'penilaians'];

    /** Membuat salinan konsisten basis data aktif; mengembalikan path file. */
    public function buat(): string
    {
        $dir = config('zakat.backup_dir');
        if (! is_dir($dir) && ! mkdir($dir, 0775, true) && ! is_dir($dir)) {
            throw new InvalidBackupException('Folder cadangan tidak bisa dibuat.');
        }
        $path = $dir.DIRECTORY_SEPARATOR.'zakat-'.now()->format('Ymd-His').'-'.Str::lower(Str::random(4)).'.sqlite';
        $koneksi = DB::connection();
        $koneksi->statement('VACUUM INTO '.$koneksi->getPdo()->quote($path));

        return $path;
    }

    /** Mengganti basis data aktif dengan file cadangan; data aktif tidak berubah bila file ditolak. */
    public function pulihkan(string $sumber): void
    {
        $this->periksa($sumber);
        $aktif = $this->pathAktif();
        $otomatis = $this->buat(); // jaring pengaman: data sebelum dipulihkan

        DB::disconnect();
        try {
            foreach (['-wal', '-shm', '-journal'] as $akhiran) {
                if (is_file($aktif.$akhiran)) {
                    unlink($aktif.$akhiran);
                }
            }
            if (! copy($sumber, $aktif)) {
                throw new InvalidBackupException('Berkas cadangan tidak bisa disalin.');
            }
            DB::reconnect();
            // Cadangan lama belum punya kolom atau tabel yang ditambahkan sesudahnya.
            Artisan::call('migrate', ['--force' => true]);
        } catch (Throwable $e) {
            DB::disconnect();
            copy($otomatis, $aktif);
            DB::reconnect();
            throw $e instanceof InvalidBackupException
                ? $e
                : new InvalidBackupException('Pemulihan gagal; data semula dikembalikan.', 0, $e);
        }
    }

    private function pathAktif(): string
    {
        $path = config('database.connections.'.config('database.default').'.database');
        if (! is_string($path) || $path === ':memory:' || $path === '') {
            throw new InvalidBackupException('Basis data aktif bukan file SQLite.');
        }

        return $path;
    }

    private function periksa(string $path): void
    {
        if (! is_file($path) || filesize($path) < 100) {
            throw new InvalidBackupException('Berkas cadangan kosong atau tidak ditemukan.');
        }
        $kepala = file_get_contents($path, false, null, 0, 16);
        if ($kepala !== "SQLite format 3\0") {
            throw new InvalidBackupException('Berkas ini bukan cadangan database yang valid.');
        }
        try {
            $pdo = new PDO('sqlite:'.$path, null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
            $hasil = $pdo->query('PRAGMA integrity_check')->fetchColumn();
            if ($hasil !== 'ok') {
                throw new InvalidBackupException('Berkas cadangan rusak.');
            }
            $ada = $pdo->query("select name from sqlite_master where type = 'table'")->fetchAll(PDO::FETCH_COLUMN);
        } catch (PDOException) {
            throw new InvalidBackupException('Berkas cadangan rusak atau tidak bisa dibaca.');
        } finally {
            $pdo = null;
        }
        $kurang = array_diff(self::TABEL_WAJIB, $ada);
        if ($kurang !== []) {
            throw new InvalidBackupException('Berkas ini bukan cadangan aplikasi ini (tabel '.implode(', ', $kurang).' tidak ada).');
        }
    }
}
