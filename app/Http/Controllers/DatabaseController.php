<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** Melihat isi basis data, hanya baca. */
class DatabaseController extends Controller
{
    private const RAHASIA = ['password', 'remember_token', 'token', 'payload'];

    public function index(Request $request)
    {
        // nama tabel hanya boleh dari daftar yang benar-benar ada
        $tabel = collect(Schema::getTables())->pluck('name')->reject(fn ($n) => str_starts_with($n, 'sqlite_'))->sort()->values();
        $pilih = $tabel->contains($request->query('tabel')) ? $request->query('tabel') : 'mustahiks';
        $kolom = Schema::getColumnListing($pilih);

        return view('database', [
            'tabel' => $tabel->mapWithKeys(fn ($n) => [$n => DB::table($n)->count()]),
            'pilih' => $pilih,
            'kolom' => $kolom,
            'rahasia' => self::RAHASIA,
            'daftar' => DB::table($pilih)->paginate(20)->withQueryString(),
        ]);
    }
}
