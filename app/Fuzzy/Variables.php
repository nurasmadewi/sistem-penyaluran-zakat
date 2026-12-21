<?php

namespace App\Fuzzy;

use App\Models\FuzzySet;
use Illuminate\Support\Facades\Schema;
use InvalidArgumentException;
use Throwable;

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
    public const DEFAULT = [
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

    /** Himpunan yang berlaku: default proposal (Tabel 3.6) ditimpa perubahan Sekretaris. */
    public static function semua(): array
    {
        $sets = self::DEFAULT;
        try {
            if (function_exists('app') && app()->bound('db') && Schema::hasTable('fuzzy_sets')) {
                foreach (FuzzySet::all() as $s) {
                    if (isset($sets[$s->variabel][$s->himpunan])) {
                        $sets[$s->variabel][$s->himpunan][1] = $s->parameter;
                    }
                }
            }
        } catch (Throwable) {
            // unit test tanpa database: pakai default
        }

        return $sets;
    }

    /** @return array<string,float> derajat keanggotaan tiap himpunan */
    public static function fuzzify(string $variabel, float $x, ?array $sets = null): array
    {
        if (! isset(self::DEFAULT[$variabel]) || $variabel === 'prioritas') {
            throw new InvalidArgumentException("Variabel masukan tidak dikenal: $variabel");
        }

        return array_map(fn ($kurva) => self::mu($kurva, $x), ($sets ?? self::DEFAULT)[$variabel]);
    }

    /** Derajat keanggotaan himpunan keluaran (prioritas) pada nilai z. */
    public static function keluaran(string $himpunan, float $z, ?array $keluaran = null): float
    {
        $keluaran ??= self::DEFAULT['prioritas'];
        if (! isset($keluaran[$himpunan])) {
            throw new InvalidArgumentException("Himpunan keluaran tidak dikenal: $himpunan");
        }

        return self::mu($keluaran[$himpunan], $z);
    }

    /**
     * Menolak batas yang membuat perhitungan tidak mungkin: tidak urut, di luar rentang,
     * ada nilai yang tidak masuk himpunan mana pun, atau himpunan keluaran tanpa luas.
     *
     * @return list<string>
     */
    public static function periksa(array $sets): array
    {
        $salah = [];
        foreach ($sets as $variabel => $himpunan) {
            [$min, $max] = self::SEMESTA[$variabel] ?? [0.0, 100.0];
            $titik = [$min, $max];
            foreach ($himpunan as $nama => [, $p]) {
                $urut = $p;
                sort($urut);
                if ($p === [] || $p != $urut || $urut[0] < $min || end($urut) > $max) {
                    $salah[] = "Batas $variabel $nama harus urut dari kecil ke besar, antara $min dan $max.";
                }
                array_push($titik, ...$p);
            }
            if ($salah) {
                continue;
            }
            if ($variabel === 'prioritas') {
                foreach ($himpunan as $nama => $kurva) {
                    if (max(array_map(fn ($z) => self::mu($kurva, $z), range(0, 100))) <= 0) {
                        $salah[] = "Himpunan prioritas $nama terlalu sempit.";
                    }
                }

                continue;
            }
            // fungsi keanggotaan linear sepotong-sepotong: cukup periksa titik batas dan titik tengahnya
            sort($titik);
            for ($i = 0; $i < count($titik); $i++) {
                foreach ([$titik[$i], ($titik[$i] + ($titik[$i + 1] ?? $titik[$i])) / 2] as $x) {
                    if (max(array_map(fn ($kurva) => self::mu($kurva, $x), $himpunan)) <= 0) {
                        $salah[] = "Nilai $x pada $variabel tidak masuk himpunan mana pun.";

                        break 2;
                    }
                }
            }
        }

        return $salah;
    }

    private static function mu(array $kurva, float $x): float
    {
        [$jenis, $p] = $kurva;

        return $jenis === 'tri'
            ? Membership::triangle($x, ...$p)
            : Membership::trapezoid($x, ...$p);
    }
}
