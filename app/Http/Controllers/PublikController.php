<?php

namespace App\Http\Controllers;

use App\Http\Requests\MustahikRequest;
use App\Models\Mustahik;
use App\Models\Penilaian;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/** Halaman tanpa akun untuk calon mustahik: daftar dan cek status. */
class PublikController extends Controller
{
    public function daftar(Request $request)
    {
        $request->merge(['nama' => Str::squish((string) $request->input('nama')), 'penghasilan' => str_replace('.', '', (string) $request->input('penghasilan'))]);
        $aturanBerkas = ['file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'];
        // hanya data diri; skor dan verifikasi tetap diisi pengurus
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'alamat' => ['required', 'string', 'max:500'],
            'tanggal_lahir' => ['required', 'date_format:Y-m-d', 'before:today', 'after:1900-01-01'],
            'penghasilan' => ['required', 'integer', 'min:0', 'max:1000000000'],
            'tanggungan' => ['required', 'integer', 'min:0', 'max:50'],
            'berkas_ktp' => ['required', ...$aturanBerkas],
            'berkas_kk' => ['required', ...$aturanBerkas],
            'berkas_sktm' => ['nullable', ...$aturanBerkas],
        ] + MustahikRequest::kontak(), [], (new MustahikRequest)->attributes()
            + ['berkas_ktp' => 'Foto KTP', 'berkas_kk' => 'Foto Kartu Keluarga', 'berkas_sktm' => 'SKTM']);

        if ($this->cari($data['nama'], $data['tanggal_lahir'])) {
            return back()->withInput()->withErrors(['nama' => 'Nama dan tanggal lahir ini sudah terdaftar. Gunakan Cek status.']);
        }

        DB::transaction(function () use ($request, $data) {
            $m = Mustahik::create(Arr::except($data, ['berkas_ktp', 'berkas_kk', 'berkas_sktm'])
                + ['golongan' => (int) $data['penghasilan'] === 0 ? 'fakir' : 'miskin']);
            foreach (array_keys(Mustahik::BERKAS) as $jenis) {
                if ($file = $request->file('berkas_'.$jenis)) {
                    DB::table('berkas')->insert(['mustahik_id' => $m->id, 'jenis' => $jenis, 'mime' => $file->getMimeType(),
                        'isi' => $file->get(), 'created_at' => now(), 'updated_at' => now()]);
                }
            }
        });

        return redirect('/cek')->with('terkirim', ['nama' => $data['nama'], 'tanggal_lahir' => $data['tanggal_lahir']]);
    }

    public function cek(Request $request)
    {
        $isian = $request->isMethod('post')
            ? $request->validate(['nama' => ['required', 'string', 'max:150'], 'tanggal_lahir' => ['required', 'date_format:Y-m-d']], [], ['nama' => 'Nama', 'tanggal_lahir' => 'Tanggal lahir'])
            : null;
        $m = $isian ? $this->cari($isian['nama'], $isian['tanggal_lahir']) : null;

        return view('publik.cek', [
            'isian' => $isian,
            'm' => $m,
            'penerimaan' => $m ? Penilaian::with('periode')->where('mustahik_id', $m->id)->where('ditetapkan', true)->latest('periode_id')->get() : collect(),
        ]);
    }

    private function cari(string $nama, string $tanggalLahir): ?Mustahik
    {
        return Mustahik::whereRaw('lower(trim(nama)) = ?', [mb_strtolower(trim($nama))])
            ->whereDate('tanggal_lahir', $tanggalLahir)->first();
    }
}
