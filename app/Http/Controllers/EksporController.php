<?php

namespace App\Http\Controllers;

use App\Models\Periode;
use App\Services\PenilaianService;
use Illuminate\Support\Str;

class EksporController extends Controller
{
    public function cetak(Periode $periode, PenilaianService $layanan)
    {
        return view('periode.cetak', [
            'periode' => $periode,
            'peringkat' => $layanan->peringkat($periode),
        ]);
    }

    public function csv(Periode $periode, PenilaianService $layanan)
    {
        $nama = 'peringkat-'.Str::slug($periode->nama).'.csv';
        $peringkat = $layanan->peringkat($periode);

        return response()->streamDownload(function () use ($peringkat, $periode) {
            echo "\xEF\xBB\xBF"; // BOM agar Excel membaca UTF-8
            $baris = [['Peringkat', 'Nama', 'Alamat', 'Golongan', 'Penghasilan', 'Tanggungan', 'Skor Tempat Tinggal', 'Skor Kesehatan', 'Skor Prioritas', 'Kategori', 'Ditetapkan', 'Tersalurkan', 'Tujuan penyaluran']];
            foreach ($peringkat as $i => $p) {
                $baris[] = [
                    $i + 1,
                    $this->aman($p->nama),
                    $this->aman((string) $p->alamat),
                    $this->aman(ucfirst((string) $p->golongan)),
                    $p->penghasilan,
                    $p->tanggungan,
                    $p->skor_tempat_tinggal,
                    $p->skor_kesehatan,
                    number_format($p->z, 2, ',', ''),
                    ucfirst($p->kategori),
                    $p->ditetapkan ? 'Ya' : 'Tidak',
                    $p->tersalurkan() ? 'Sudah' : 'Belum',
                    $this->aman($p->ditetapkan ? $p->tujuan($periode) : ''),
                ];
            }
            echo implode("\r\n", array_map([$this, 'baris'], $baris))."\r\n";
        }, $nama, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function baris(array $kolom): string
    {
        $h = fopen('php://temp', 'r+');
        fputcsv($h, $kolom, ';', '"', '');
        rewind($h);
        $teks = rtrim(stream_get_contents($h), "\n");
        fclose($h);

        return $teks;
    }

    /** Netralkan sel yang berawalan karakter rumus agar tidak dijalankan Excel. */
    private function aman(string $teks): string
    {
        return $teks !== '' && str_contains("=+-@\t\r", $teks[0]) ? "'".$teks : $teks;
    }
}
