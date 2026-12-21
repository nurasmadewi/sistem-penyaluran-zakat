<?php

namespace App\Fuzzy;

use LogicException;

/**
 * Fuzzy Mamdani: implikasi Min, komposisi Max, defuzzifikasi centroid diskrit z = 0..100
 * (persamaan 3.2, 3.3, 3.4 proposal).
 */
final class MamdaniEngine
{
    private const URUTAN_KATEGORI = ['tinggi', 'sedang', 'rendah']; // seri: prioritas lebih tinggi menang

    public function evaluate(float $penghasilanRibu, float $tanggungan, float $tempatTinggal, float $kesehatan = 100.0): FuzzyResult
    {
        $input = [
            'penghasilan' => Variables::jepit('penghasilan', $penghasilanRibu),
            'tanggungan' => Variables::jepit('tanggungan', $tanggungan),
            'tempat_tinggal' => Variables::jepit('tempat_tinggal', $tempatTinggal),
            'kesehatan' => Variables::jepit('kesehatan', $kesehatan),
        ];

        $sets = Variables::semua();
        $fuzzifikasi = [];
        foreach ($input as $variabel => $nilai) {
            $fuzzifikasi[$variabel] = Variables::fuzzify($variabel, $nilai, $sets);
        }

        $aktif = [];
        $agregasi = ['rendah' => 0.0, 'sedang' => 0.0, 'tinggi' => 0.0];
        foreach (RuleBase::all() as $kode => $aturan) {
            $alpha = min(
                $fuzzifikasi['penghasilan'][$aturan['penghasilan']],
                $fuzzifikasi['tanggungan'][$aturan['tanggungan']],
                $fuzzifikasi['tempat_tinggal'][$aturan['tempat_tinggal']],
                $fuzzifikasi['kesehatan'][$aturan['kesehatan']],
            );
            if ($alpha <= 0.0) {
                continue;
            }
            $aktif[] = [
                'kode' => $kode,
                'kondisi' => [
                    'penghasilan' => $aturan['penghasilan'],
                    'tanggungan' => $aturan['tanggungan'],
                    'tempat_tinggal' => $aturan['tempat_tinggal'],
                    'kesehatan' => $aturan['kesehatan'],
                ],
                'alpha' => $alpha,
                'prioritas' => $aturan['prioritas'],
            ];
            $agregasi[$aturan['prioritas']] = max($agregasi[$aturan['prioritas']], $alpha);
        }

        $z = $this->centroid($agregasi, $sets['prioritas']);

        return new FuzzyResult($input, $fuzzifikasi, $aktif, $agregasi, $z, $this->kategori($z, $sets['prioritas']), $sets['prioritas']);
    }

    /** Centroid diskrit atas himpunan keluaran yang dipotong pada agregasi (Min) lalu digabung (Max). */
    private function centroid(array $agregasi, array $keluaran): float
    {
        $pembilang = 0.0;
        $penyebut = 0.0;
        for ($z = 0; $z <= 100; $z++) {
            $mu = 0.0;
            foreach ($agregasi as $himpunan => $alpha) {
                $mu = max($mu, min($alpha, Variables::keluaran($himpunan, $z, $keluaran)));
            }
            $pembilang += $z * $mu;
            $penyebut += $mu;
        }

        if ($penyebut <= 0.0) {
            throw new LogicException('Himpunan atau aturan fuzzy tidak menghasilkan nilai. Periksa menu Himpunan Fuzzy.');
        }

        return $pembilang / $penyebut;
    }

    private function kategori(float $z, array $keluaran): string
    {
        $terbaik = 'rendah';
        $mu = -1.0;
        foreach (self::URUTAN_KATEGORI as $himpunan) {
            $nilai = Variables::keluaran($himpunan, $z, $keluaran);
            if ($nilai > $mu + 1e-9) {
                $mu = $nilai;
                $terbaik = $himpunan;
            }
        }

        return $terbaik;
    }
}
