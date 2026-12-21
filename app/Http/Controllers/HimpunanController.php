<?php

namespace App\Http\Controllers;

use App\Fuzzy\Variables;
use App\Models\FuzzySet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HimpunanController extends Controller
{
    public function index()
    {
        return view('himpunan.index', ['sets' => Variables::semua()]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'p' => ['required', 'array'],
            'p.*.*.*' => ['required', 'numeric'],
        ], [], ['p.*.*.*' => 'Batas himpunan']);

        $baru = Variables::DEFAULT;
        foreach ($baru as $variabel => $himpunan) {
            foreach ($himpunan as $nama => [$jenis, $lama]) {
                $angka = $data['p'][$variabel][$nama] ?? [];
                $baru[$variabel][$nama][1] = count($angka) === count($lama)
                    ? array_map('floatval', array_values($angka))
                    : [];
            }
        }
        if ($salah = Variables::periksa($baru)) {
            return back()->withErrors($salah)->withInput();
        }

        DB::transaction(function () use ($baru) {
            foreach ($baru as $variabel => $himpunan) {
                foreach ($himpunan as $nama => [, $parameter]) {
                    FuzzySet::updateOrCreate(compact('variabel') + ['himpunan' => $nama], compact('parameter'));
                }
            }
        });

        return redirect('/himpunan')->with('status', 'Himpunan fuzzy disimpan. Berlaku untuk perhitungan berikutnya.');
    }

    public function reset()
    {
        FuzzySet::query()->delete();

        return redirect('/himpunan')->with('status', 'Himpunan fuzzy dikembalikan ke nilai proposal.');
    }
}
