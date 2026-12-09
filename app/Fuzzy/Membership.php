<?php

namespace App\Fuzzy;

/** Fungsi keanggotaan: persamaan (2.1) segitiga dan (2.2) trapesium. */
final class Membership
{
    public static function triangle(float $x, float $a, float $b, float $c): float
    {
        if ($x <= $a || $x >= $c) {
            return 0.0;
        }

        return $x <= $b ? ($x - $a) / ($b - $a) : ($c - $x) / ($c - $b);
    }

    public static function trapezoid(float $x, float $a, float $b, float $c, float $d): float
    {
        if ($x < $a || $x > $d) {
            return 0.0;
        }
        if ($x >= $b && $x <= $c) {
            return 1.0;
        }

        return $x < $b ? ($x - $a) / ($b - $a) : ($d - $x) / ($d - $c);
    }
}
