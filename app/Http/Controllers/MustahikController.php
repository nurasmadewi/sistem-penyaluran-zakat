<?php

namespace App\Http\Controllers;

use App\Http\Requests\MustahikRequest;
use App\Models\Mustahik;
use Illuminate\Http\Request;

class MustahikController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $daftar = Mustahik::query()
            ->when($q !== '', function ($query) use ($q) {
                $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $q).'%';
                $query->where(fn ($w) => $w->where('nama', 'like', $like)->orWhere('alamat', 'like', $like));
            })
            ->orderBy('nama')
            ->get();

        return view('mustahik.index', ['daftar' => $daftar, 'q' => $q]);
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

    public function destroy(Mustahik $mustahik)
    {
        $mustahik->delete();

        return redirect('/mustahik')->with('status', 'Data mustahik dihapus.');
    }
}
