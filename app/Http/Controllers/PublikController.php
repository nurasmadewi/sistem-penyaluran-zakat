<?php

namespace App\Http\Controllers;

use App\Http\Requests\MustahikRequest;
use App\Models\Mustahik;
use App\Models\Penilaian;
use Illuminate\Http\Request;

/** Halaman tanpa akun untuk calon mustahik: daftar dan cek status. */
class PublikController extends Controller
{
    public function daftar(Request $request)
    {
        $request->merge(['penghasilan' => str_replace('.', '', (string) $request->input('penghasilan'))]);
        // hanya data diri; skor dan verifikasi tetap diisi pengurus
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'alamat' => ['required', 'string', 'max:500'],
            'penghasilan' => ['required', 'integer', 'min:0', 'max:1000000000'],
            'tanggungan' => ['required', 'integer', 'min:0', 'max:50'],
        ] + MustahikRequest::kontak(), [], (new MustahikRequest)->attributes());

        $m = Mustahik::create($data + ['golongan' => (int) $data['penghasilan'] === 0 ? 'fakir' : 'miskin']);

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
