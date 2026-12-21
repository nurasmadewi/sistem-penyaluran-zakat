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
        $ditetapkan = ! $penilaian->ditetapkan;
        $penilaian->update([
            'ditetapkan' => $ditetapkan,
            'tersalurkan_at' => $ditetapkan ? $penilaian->tersalurkan_at : null,
        ]);

        return back()->with('status', $penilaian->ditetapkan
            ? $penilaian->nama.' ditandai sebagai penerima.'
            : 'Tanda penerima untuk '.$penilaian->nama.' dicabut.');
    }

    public function salurkan(Penilaian $penilaian)
    {
        if (! $penilaian->ditetapkan) {
            return back()->withErrors(['penilaian' => 'Mustahik harus ditetapkan sebagai penerima terlebih dahulu sebelum dicatat penyalurannya.']);
        }

        $penilaian->update([
            'tersalurkan_at' => $penilaian->tersalurkan() ? null : now(),
        ]);

        return back()->with('status', $penilaian->tersalurkan()
            ? 'Penyaluran untuk '.$penilaian->nama.' dicatat.'
            : 'Status penyaluran untuk '.$penilaian->nama.' dibatalkan.');
    }
}
