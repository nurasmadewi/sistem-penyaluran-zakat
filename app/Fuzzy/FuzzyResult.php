<?php

namespace App\Fuzzy;

/** Hasil lengkap satu perhitungan Fuzzy Mamdani (bisa disimpan sebagai JSON). */
final readonly class FuzzyResult
{
    /**
     * @param  array{penghasilan:float,tanggungan:float,tempat_tinggal:float,kesehatan:float}  $input  setelah dijepit
     * @param  array<string,array<string,float>>  $fuzzifikasi
     * @param  list<array{kode:string,kondisi:array<string,string>,alpha:float,prioritas:string}>  $aturanAktif
     * @param  array{rendah:float,sedang:float,tinggi:float}  $agregasi
     */
    public function __construct(
        public array $input,
        public array $fuzzifikasi,
        public array $aturanAktif,
        public array $agregasi,
        public float $z,
        public string $kategori,
        public ?array $keluaran = null, // himpunan keluaran saat dihitung, agar riwayat tidak berubah
    ) {}

    public function toArray(): array
    {
        return [
            'input' => $this->input,
            'fuzzifikasi' => $this->fuzzifikasi,
            'aturan_aktif' => $this->aturanAktif,
            'agregasi' => $this->agregasi,
            'z' => $this->z,
            'kategori' => $this->kategori,
            'himpunan_keluaran' => $this->keluaran,
        ];
    }

    public static function fromArray(array $d): self
    {
        return new self(
            array_map('floatval', $d['input']),
            array_map(fn ($v) => array_map('floatval', $v), $d['fuzzifikasi']),
            array_map(fn ($a) => [
                'kode' => $a['kode'],
                'kondisi' => $a['kondisi'],
                'alpha' => (float) $a['alpha'],
                'prioritas' => $a['prioritas'],
            ], $d['aturan_aktif']),
            array_map('floatval', $d['agregasi']),
            (float) $d['z'],
            $d['kategori'],
            $d['himpunan_keluaran'] ?? null,
        );
    }
}
