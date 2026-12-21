<?php

namespace App\Http\Controllers;

use App\Fuzzy\RuleBase;
use App\Models\FuzzyRule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AturanController extends Controller
{
    public function index()
    {
        return view('aturan.index', [
            'aturan' => RuleBase::all(),
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'prioritas' => ['required', 'array'],
            'prioritas.*' => ['required', 'in:rendah,sedang,tinggi'],
        ]);

        $defaults = RuleBase::defaults();
        DB::transaction(function () use ($defaults, $data) {
            foreach ($defaults as $kode => $r) {
                $prioritas = $data['prioritas'][$kode] ?? $r['prioritas'];
                FuzzyRule::updateOrCreate(
                    ['kode' => $kode],
                    [
                        'penghasilan' => $r['penghasilan'],
                        'tanggungan' => $r['tanggungan'],
                        'tempat_tinggal' => $r['tempat_tinggal'],
                        'kesehatan' => $r['kesehatan'],
                        'prioritas' => $prioritas,
                    ]
                );
            }
        });

        return redirect('/aturan')->with('status', 'Basis aturan fuzzy disimpan.');
    }

    public function reset()
    {
        FuzzyRule::query()->delete();

        return redirect('/aturan')->with('status', 'Basis aturan dikembalikan ke pengaturan awal proposal.');
    }
}
