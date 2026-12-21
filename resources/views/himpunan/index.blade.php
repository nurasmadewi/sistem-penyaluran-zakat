@extends('layouts.app')
@section('title', 'Himpunan Fuzzy')
@section('content')
    @php
        $label = ['penghasilan' => 'Penghasilan (ribu rupiah)', 'tanggungan' => 'Jumlah tanggungan (orang)', 'tempat_tinggal' => 'Kondisi tempat tinggal (skor)', 'kesehatan' => 'Kondisi kesehatan (skor)', 'prioritas' => 'Prioritas penyaluran (keluaran)'];
    @endphp
    <h1>Kriteria dan himpunan fuzzy</h1>
    <p class="muted">Ubah batas tiap himpunan sesuai kesepakatan pengurus. Segitiga memakai batas a, b, c. Trapesium memakai a, b, c, d. Periode yang sudah dihitung tidak berubah sebelum dihitung ulang.</p>

    <form method="POST" action="{{ url('/himpunan') }}" class="stack">
        @csrf
        @foreach($sets as $variabel => $himpunan)
            <h2>{{ $label[$variabel] }}</h2>
            @isset(\App\Fuzzy\Variables::SEMESTA[$variabel])
                <p class="hint">Rentang {{ (float) \App\Fuzzy\Variables::SEMESTA[$variabel][0] }} sampai {{ (float) \App\Fuzzy\Variables::SEMESTA[$variabel][1] }}</p>
            @endisset
            <div class="table-wrap" tabindex="0"><table class="sets">
                <thead><tr><th>Himpunan</th><th>Kurva</th><th>a</th><th>b</th><th>c</th><th>d</th></tr></thead>
                <tbody>
                @foreach($himpunan as $nama => [$jenis, $p])
                    <tr>
                        <td><strong>{{ ucfirst($nama) }}</strong></td>
                        <td>{{ $jenis === 'tri' ? 'Segitiga' : 'Trapesium' }}</td>
                        @foreach(['a', 'b', 'c', 'd'] as $i => $huruf)
                            <td>
                                @isset($p[$i])
                                    <input type="number" step="any" required name="p[{{ $variabel }}][{{ $nama }}][{{ $i }}]"
                                           value="{{ old("p.$variabel.$nama.$i", (float) $p[$i]) }}" aria-label="{{ $label[$variabel] }} {{ $nama }} {{ $huruf }}">
                                @endisset
                            </td>
                        @endforeach
                    </tr>
                @endforeach
                </tbody>
            </table></div>
        @endforeach
        <div class="actions"><button class="btn" type="submit">Simpan himpunan</button></div>
    </form>
    <form method="POST" action="{{ url('/himpunan/reset') }}" data-confirm="Kembalikan semua himpunan ke nilai proposal?">
        @csrf <button class="btn secondary" type="submit">Kembalikan ke nilai proposal</button>
    </form>
@endsection
