@extends('layouts.app')
@section('title', 'Himpunan Fuzzy')
@section('content')
    @php
        $label = ['penghasilan' => 'Penghasilan (ribu rupiah)', 'tanggungan' => 'Jumlah tanggungan (orang)', 'tempat_tinggal' => 'Kondisi tempat tinggal (skor 0-100)', 'kesehatan' => 'Kondisi kesehatan (skor 0-100)', 'prioritas' => 'Prioritas penyaluran (hasil)'];
        $n = fn ($x) => (float) $x;
    @endphp
    <h1>Himpunan fuzzy</h1>
    <p class="muted">Batas angka untuk tiap tingkat, misalnya berapa rupiah yang disebut penghasilan rendah.</p>

    <section class="card">
        <p style="margin:0">Huruf <strong>a, b, c, d</strong> adalah titik batas. Kolom <strong>Artinya</strong> membacakan batas itu.
        "Penuh" berarti nilai tersebut pasti masuk tingkat itu; di luar rentang penuh hanya masuk sebagian.</p>
    </section>

    <form method="POST" action="{{ url('/himpunan') }}">
        @csrf
        @foreach($sets as $variabel => $himpunan)
            <h2>{{ $label[$variabel] }}</h2>
            <div class="table-wrap" tabindex="0"><table class="sets">
                <thead><tr><th>Tingkat</th><th>a</th><th>b</th><th>c</th><th>d</th><th>Artinya</th></tr></thead>
                <tbody>
                @foreach($himpunan as $nama => [$jenis, $p])
                    <tr>
                        <td><strong>{{ ucfirst($nama) }}</strong></td>
                        @foreach(['a', 'b', 'c', 'd'] as $i => $huruf)
                            <td>
                                @isset($p[$i])
                                    <input type="number" step="any" required name="p[{{ $variabel }}][{{ $nama }}][{{ $i }}]"
                                           value="{{ old("p.$variabel.$nama.$i", $n($p[$i])) }}" aria-label="{{ $label[$variabel] }} {{ $nama }} {{ $huruf }}">
                                @endisset
                            </td>
                        @endforeach
                        <td>
                            @if($jenis === 'tri')
                                Penuh di {{ $n($p[1]) }}, berlaku {{ $n($p[0]) }} sampai {{ $n($p[2]) }}
                            @else
                                Penuh {{ $n($p[1]) }}-{{ $n($p[2]) }}, berlaku {{ $n($p[0]) }} sampai {{ $n($p[3]) }}
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table></div>
        @endforeach
        <p class="hint">Periode yang sudah dihitung baru berubah setelah dihitung ulang.</p>
        <div class="actions ujung"><button class="btn" type="submit">Simpan himpunan</button><button class="btn secondary" type="submit" form="ulang">Kembalikan ke nilai proposal</button></div>
    </form>
    <form id="ulang" method="POST" action="{{ url('/himpunan/reset') }}" data-confirm="Kembalikan semua himpunan ke nilai proposal?">
        @csrf
    </form>
@endsection
