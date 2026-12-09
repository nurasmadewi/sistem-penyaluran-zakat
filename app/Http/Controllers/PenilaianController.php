<?php

namespace App\Http\Controllers;

use App\Models\Penilaian;

class PenilaianController extends Controller
{
    public function show(Penilaian $penilaian)
    {
        return view('periode.rincian', ['p' => $penilaian->load('periode'), 'd' => $penilaian->detail]);
    }

    public function tetapkan(Penilaian $penilaian)
    {
        $penilaian->update(['ditetapkan' => ! $penilaian->ditetapkan]);

        return back()->with('status', $penilaian->ditetapkan
            ? $penilaian->nama.' ditandai sebagai penerima.'
            : 'Tanda penerima untuk '.$penilaian->nama.' dicabut.');
    }
}
