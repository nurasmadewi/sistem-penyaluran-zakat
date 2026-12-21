<?php

namespace App\Models;

use Database\Factories\MustahikFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

#[Fillable(['nama', 'alamat', 'golongan', 'penghasilan', 'tanggungan', 'skor_tempat_tinggal', 'skor_kesehatan', 'penilaian_pengurus', 'catatan', 'terdata', 'ada_ktp', 'ada_kk', 'ada_sktm', 'hp', 'nama_bank', 'no_rekening', 'atas_nama', 'tanggal_lahir', 'status_rumah'])]
class Mustahik extends Model
{
    /** @use HasFactory<MustahikFactory> */
    use HasFactory;

    protected $table = 'mustahiks';

    /** Syarat dasar sebelum dinilai. SKTM hanya pelengkap. */
    public const SYARAT = ['terdata' => 'Diverifikasi pengurus', 'ada_ktp' => 'KTP', 'ada_kk' => 'Kartu Keluarga'];

    /** Berkas yang bisa diunggah saat mendaftar. */
    public const BERKAS = ['ktp' => 'KTP', 'kk' => 'Kartu Keluarga', 'sktm' => 'SKTM'];

    /** @return list<string> jenis berkas yang sudah diunggah */
    public function berkasAda(): array
    {
        return DB::table('berkas')->where('mustahik_id', $this->id)->pluck('jenis')->all();
    }

    /** Pilihan penerimaan zakat uang; kosong berarti tunai. */
    public const TUJUAN_UANG = [
        'Rekening bank' => ['BSI', 'BCA', 'BRI', 'BNI', 'Mandiri', 'BTN', 'Muamalat', 'CIMB Niaga', 'Bank BJB'],
        'E-wallet' => ['DANA', 'GoPay', 'OVO', 'ShopeePay', 'LinkAja'],
    ];

    /** Skala Likert 1-5 untuk pembanding dari pengurus; 5 paling didahulukan. */
    public const PRIORITAS = [1 => 'Sangat rendah', 2 => 'Rendah', 3 => 'Sedang', 4 => 'Tinggi', 5 => 'Sangat tinggi'];

    /** Catatan kepemilikan; tidak masuk hitungan. */
    public const STATUS_RUMAH = ['menumpang' => 'Menumpang', 'kontrak' => 'Mengontrak', 'milik' => 'Milik sendiri'];

    /** Skala Likert 1-5. Disimpan sebagai 0, 25, 50, 75, 100 agar himpunan fuzzy tidak berubah. */
    public const SKALA = [
        'skor_tempat_tinggal' => [
            1 => ['Sangat buruk', 'Tidak layak huni, atap atau dinding rusak parah'],
            2 => ['Buruk', 'Banyak kerusakan'],
            3 => ['Cukup', 'Sederhana, rusak ringan'],
            4 => ['Baik', 'Layak, sedikit kekurangan'],
            5 => ['Sangat baik', 'Layak dan terawat'],
        ],
        'skor_kesehatan' => [
            1 => ['Sakit berat', 'Tidak dapat bekerja'],
            2 => ['Sakit menahun', 'Kerja sangat terbatas'],
            3 => ['Sakit menahun ringan', 'Masih dapat bekerja'],
            4 => ['Sakit sesekali', 'Sakit ringan'],
            5 => ['Sehat', 'Tidak ada keluhan'],
        ],
    ];

    public static function level(int $skor): int
    {
        return (int) round($skor / 25) + 1;
    }

    protected static function booted(): void
    {
        // tunai: nomor yang terlanjur diketik tidak disimpan
        static::saving(function (self $m) {
            if (! $m->nama_bank) {
                $m->no_rekening = $m->atas_nama = null;
            }
        });
        static::deleted(fn (self $m) => DB::table('berkas')->where('mustahik_id', $m->id)->delete());
    }

    /** Tujuan penyaluran uang. */
    public function rekening(): string
    {
        return $this->no_rekening ? trim($this->nama_bank.' '.$this->no_rekening).' a.n. '.($this->atas_nama ?: $this->nama) : 'Tunai';
    }

    /** @return list<string> syarat yang belum dipenuhi */
    public function kurang(): array
    {
        return array_values(array_filter(self::SYARAT, fn ($k) => ! $this->$k, ARRAY_FILTER_USE_KEY));
    }

    protected function casts(): array
    {
        return [
            'penghasilan' => 'integer',
            'tanggungan' => 'integer',
            'skor_tempat_tinggal' => 'integer',
            'skor_kesehatan' => 'integer',
            'tanggal_lahir' => 'date',
            'terdata' => 'boolean',
            'ada_ktp' => 'boolean',
            'ada_kk' => 'boolean',
            'ada_sktm' => 'boolean',
        ];
    }

    /** Penghasilan dalam ribu rupiah, satuan masukan mesin fuzzy. */
    public function getPenghasilanRibuAttribute(): float
    {
        return ((int) $this->penghasilan) / 1000;
    }
}
