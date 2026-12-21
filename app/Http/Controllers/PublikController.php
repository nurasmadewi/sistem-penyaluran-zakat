<?php

namespace App\Http\Controllers;

use App\Http\Requests\MustahikRequest;
use App\Models\Mustahik;
use App\Models\Penilaian;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

/** Halaman tanpa akun untuk calon mustahik: daftar dan cek status. */
class PublikController extends Controller
{
    public function daftar(Request $request)
    {
        $request->merge(['penghasilan' => str_replace('.', '', (string) $request->input('penghasilan'))]);
        $aturanBerkas = ['file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'];
        // hanya data diri; skor dan verifikasi tetap diisi pengurus
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'alamat' => ['required', 'string', 'max:500'],
            'penghasilan' => ['required', 'integer', 'min:0', 'max:1000000000'],
            'tanggungan' => ['required', 'integer', 'min:0', 'max:50'],
            'berkas_ktp' => ['required', ...$aturanBerkas],
            'berkas_kk' => ['required', ...$aturanBerkas],
            'berkas_sktm' => ['nullable', ...$aturanBerkas],
        ] + MustahikRequest::kontak(), [], (new MustahikRequest)->attributes()
            + ['berkas_ktp' => 'Foto KTP', 'berkas_kk' => 'Foto Kartu Keluarga', 'berkas_sktm' => 'SKTM']);

        $m = DB::transaction(function () use ($request, $data) {
            $m = Mustahik::create(Arr::except($data, ['berkas_ktp', 'berkas_kk', 'berkas_sktm'])
                + ['golongan' => (int) $data['penghasilan'] === 0 ? 'fakir' : 'miskin']);
            foreach (array_keys(Mustahik::BERKAS) as $jenis) {
                if ($file = $request->file('berkas_'.$jenis)) {
                    DB::table('berkas')->insert(['mustahik_id' => $m->id, 'jenis' => $jenis, 'mime' => $file->getMimeType(),
                        'isi' => $file->get(), 'created_at' => now(), 'updated_at' => now()]);
                }
            }

            return $m;
        });

        return redirect('/cek')->with('kode', $m->kode);
    }

    public function cek(Request $request)
    {
        $kode = strtoupper(trim((string) $request->input('kode')));
        $m = $kode === '' ? null : Mustahik::where('kode', $kode)->first();

        return view('publik.cek', [
            'kode' => $kode,
            'm' => $m,
            'penerimaan' => $m ? Penilaian::with('periode')->where('mustahik_id', $m->id)->where('ditetapkan', true)->latest('periode_id')->get() : collect(),
        ]);
    }
}
