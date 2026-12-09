<?php

namespace App\Fuzzy;

/** Basis aturan 27 aturan: Tabel 3.6 proposal. */
final class RuleBase
{
    private const PENGHASILAN = ['rendah', 'sedang', 'tinggi'];

    private const TANGGUNGAN = ['sedikit', 'sedang', 'banyak'];

    private const TEMPAT = ['buruk', 'cukup', 'baik'];

    /** Prioritas R1..R27 (S = sedang, T = tinggi, R = rendah), urut sesuai Tabel 3.6. */
    private const PRIORITAS = 'SSSTSSTTS'.'SSRSSSTSS'.'SRRSSRSSS';

    private const NAMA = ['R' => 'rendah', 'S' => 'sedang', 'T' => 'tinggi'];

    /** @return array<string,array{penghasilan:string,tanggungan:string,tempat_tinggal:string,prioritas:string}> */
    public static function all(): array
    {
        $aturan = [];
        $i = 0;
        foreach (self::PENGHASILAN as $p) {
            foreach (self::TANGGUNGAN as $t) {
                foreach (self::TEMPAT as $h) {
                    $aturan['R'.($i + 1)] = [
                        'penghasilan' => $p,
                        'tanggungan' => $t,
                        'tempat_tinggal' => $h,
                        'prioritas' => self::NAMA[self::PRIORITAS[$i]],
                    ];
                    $i++;
                }
            }
        }

        return $aturan;
    }
}
