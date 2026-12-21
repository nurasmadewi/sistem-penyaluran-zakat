<?php

namespace App\Http\Controllers;

use App\Http\Requests\MustahikRequest;
use App\Models\Mustahik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MustahikController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');
        $golongan = (string) $request->query('golongan', '');
        $lengkap = fn ($w) => $w->where('ada_ktp', true)->where('ada_kk', true);

        $daftar = Mustahik::query()
            ->when($q !== '', function ($query) use ($q) {
                $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $q).'%';
                $query->where(fn ($w) => $w->where('nama', 'like', $like)->orWhere('alamat', 'like', $like));
            })
            ->when($status === 'menunggu', fn ($query) => $query->where('terdata', false))
            ->when($status === 'kurang', fn ($query) => $query->where('terdata', true)->whereNot($lengkap))
            ->when($status === 'terverifikasi', fn ($query) => $query->where('terdata', true)->where($lengkap))
            ->when(in_array($golongan, ['fakir', 'miskin'], true), fn ($query) => $query->where('golongan', $golongan))
            ->orderBy('terdata')
            ->orderBy('nama')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('mustahik.index', [
            'daftar' => $daftar,
            'q' => $q,
            'status' => $status,
            'golongan' => $golongan,
            'menunggu' => Mustahik::where('terdata', false)->count(),
        ]);
    }

    public function create()
    {
        return view('mustahik.form', ['mustahik' => new Mustahik(['golongan' => 'miskin'])]);
    }

    public function store(MustahikRequest $request)
    {
        Mustahik::create($request->validated());

        return redirect('/mustahik')->with('status', 'Data mustahik ditambahkan.');
    }

    public function edit(Mustahik $mustahik)
    {
        return view('mustahik.form', ['mustahik' => $mustahik]);
    }

    public function update(MustahikRequest $request, Mustahik $mustahik)
    {
        $mustahik->update($request->validated());

        return redirect('/mustahik')->with('status', 'Data mustahik diperbarui.');
    }

    public function berkas(Mustahik $mustahik, string $jenis)
    {
        $b = DB::table('berkas')->where('mustahik_id', $mustahik->id)->where('jenis', $jenis)->first();
        abort_if($b === null, 404);
        $akhiran = ['application/pdf' => 'pdf', 'image/png' => 'png'][$b->mime] ?? 'jpg';

        return response($b->isi, 200, [
            'Content-Type' => $b->mime,
            'Content-Disposition' => 'inline; filename="'.$jenis.'.'.$akhiran.'"',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    public function destroy(Mustahik $mustahik)
    {
        $mustahik->delete();

        return redirect('/mustahik')->with('status', 'Data mustahik dihapus.');
    }
}
