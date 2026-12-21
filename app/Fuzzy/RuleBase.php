<?php

namespace App\Fuzzy;

use App\Models\FuzzyRule;
use Illuminate\Support\Facades\Schema;
use Throwable;

/** Basis aturan 81 aturan: Tabel 3.7 proposal. */
final class RuleBase
{
    private const PENGHASILAN = ['rendah', 'sedang', 'tinggi'];

    private const TANGGUNGAN = ['sedikit', 'sedang', 'banyak'];

    private const TEMPAT = ['buruk', 'cukup', 'baik'];

    private const KESEHATAN = ['buruk', 'cukup', 'baik'];

    /** Prioritas R1..R81 (S = sedang, T = tinggi, R = rendah), urut sesuai Tabel 3.7. */
    private const PRIORITAS =
        'TSSSSSSSR'.'TTSTSSSSS'.'TTTTTSTSS'.
        'SSSSSRSRR'.'TSSSSSSSR'.'TTSTSSSSS'.
        'SSRSRRRRR'.'SSSSSRSRR'.'TSSSSSSSR';

    private const NAMA = ['R' => 'rendah', 'S' => 'sedang', 'T' => 'tinggi'];

    /** @return array<string,array{penghasilan:string,tanggungan:string,tempat_tinggal:string,kesehatan:string,prioritas:string}> */
    public static function all(): array
    {
        $aturan = self::defaults();

        try {
            if (function_exists('app') && app()->bound('db') && Schema::hasTable('fuzzy_rules')) {
                $overrides = FuzzyRule::query()->pluck('prioritas', 'kode');
                foreach ($overrides as $kode => $prioritas) {
                    if (isset($aturan[$kode]) && in_array($prioritas, ['rendah', 'sedang', 'tinggi'], true)) {
                        $aturan[$kode]['prioritas'] = $prioritas;
                    }
                }
            }
        } catch (Throwable) {
            // Gunakan aturan default saat unit test tanpa database atau sebelum migrasi.
        }

        return $aturan;
    }

    /** @return array<string,array{penghasilan:string,tanggungan:string,tempat_tinggal:string,kesehatan:string,prioritas:string}> */
    public static function defaults(): array
    {
        $aturan = [];
        $i = 0;
        foreach (self::PENGHASILAN as $p) {
            foreach (self::TANGGUNGAN as $t) {
                foreach (self::TEMPAT as $h) {
                    foreach (self::KESEHATAN as $k) {
                        $aturan['R'.($i + 1)] = [
                            'penghasilan' => $p,
                            'tanggungan' => $t,
                            'tempat_tinggal' => $h,
                            'kesehatan' => $k,
                            'prioritas' => self::NAMA[self::PRIORITAS[$i]],
                        ];
                        $i++;
                    }
                }
            }
        }

        return $aturan;
    }
}
