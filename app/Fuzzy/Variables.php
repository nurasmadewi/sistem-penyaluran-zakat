<?php

namespace App\Fuzzy;

use InvalidArgumentException;

/** Variabel dan himpunan fuzzy: Tabel 3.5 dan Tabel 3.6 proposal. */
final class Variables
{
    /** Semesta pembicaraan [min, max] tiap variabel masukan. */
    public const SEMESTA = [
        'penghasilan' => [0.0, 4000.0],
        'tanggungan' => [0.0, 10.0],
        'tempat_tinggal' => [0.0, 100.0],
        'kesehatan' => [0.0, 100.0],
    ];

    /** kurva: 'trap' [a,b,c,d] atau 'tri' [a,b,c] */
    private const HIMPUNAN = [
        'penghasilan' => [
            'rendah' => ['trap', [0, 0, 500, 1500]],
            'sedang' => ['tri', [500, 1500, 2500]],
            'tinggi' => ['trap', [1500, 2500, 4000, 4000]],
        ],
        'tanggungan' => [
            'sedikit' => ['trap', [0, 0, 1, 3]],
            'sedang' => ['tri', [1, 3, 5]],
            'banyak' => ['trap', [3, 5, 10, 10]],
        ],
        'tempat_tinggal' => [
            'buruk' => ['trap', [0, 0, 25, 50]],
            'cukup' => ['tri', [25, 50, 75]],
            'baik' => ['trap', [50, 75, 100, 100]],
        ],
        'kesehatan' => [
            'buruk' => ['trap', [0, 0, 25, 50]],
            'cukup' => ['tri', [25, 50, 75]],
            'baik' => ['trap', [50, 75, 100, 100]],
        ],
        'prioritas' => [
            'rendah' => ['trap', [0, 0, 20, 40]],
            'sedang' => ['tri', [20, 50, 80]],
            'tinggi' => ['trap', [60, 80, 100, 100]],
        ],
    ];

    /** Nilai di luar semesta dijepit ke batasnya. */
    public static function jepit(string $variabel, float $x): float
    {
        if (! isset(self::SEMESTA[$variabel])) {
            throw new InvalidArgumentException("Variabel tidak dikenal: $variabel");
        }
        [$min, $max] = self::SEMESTA[$variabel];

        return max($min, min($max, $x));
    }

    /** @return array<string,float> derajat keanggotaan tiap himpunan */
    public static function fuzzify(string $variabel, float $x): array
    {
        if (! isset(self::HIMPUNAN[$variabel]) || $variabel === 'prioritas') {
            throw new InvalidArgumentException("Variabel masukan tidak dikenal: $variabel");
        }
        $hasil = [];
        foreach (self::HIMPUNAN[$variabel] as $nama => $kurva) {
            $hasil[$nama] = self::mu($kurva, $x);
        }

        return $hasil;
    }

    /** Derajat keanggotaan himpunan keluaran (prioritas) pada nilai z. */
    public static function keluaran(string $himpunan, float $z): float
    {
        if (! isset(self::HIMPUNAN['prioritas'][$himpunan])) {
            throw new InvalidArgumentException("Himpunan keluaran tidak dikenal: $himpunan");
        }

        return self::mu(self::HIMPUNAN['prioritas'][$himpunan], $z);
    }

    private static function mu(array $kurva, float $x): float
    {
        [$jenis, $p] = $kurva;

        return $jenis === 'tri'
            ? Membership::triangle($x, ...$p)
            : Membership::trapezoid($x, ...$p);
    }
}
