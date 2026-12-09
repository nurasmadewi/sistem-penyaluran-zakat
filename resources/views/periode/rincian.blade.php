@extends('layouts.app')
@section('title', 'Rincian '.$p->nama)
@php
    $fmt = fn ($x) => number_format((float) $x, 2, ',', '.');
    $label = ['penghasilan' => 'Penghasilan (ribu Rp)', 'tanggungan' => 'Tanggungan (orang)', 'tempat_tinggal' => 'Tempat tinggal (skor)'];
    $titik = $p->kurvaKomposisi();
    $poly = collect($titik)->map(fn ($t) => round(10 + $t[0] * 4, 1).','.round(150 - $t[1] * 130, 1))->implode(' ');
@endphp
@section('content')
    <h1>Rincian Perhitungan: {{ $p->nama }}</h1>
    <p class="muted">Periode {{ $p->periode->nama }}. <a href="{{ url('/periode/'.$p->periode_id) }}">Kembali ke peringkat</a></p>

    <h2>1. Masukan</h2>
    <table>
        <tr><th>Penghasilan</th><td>Rp{{ number_format($p->penghasilan, 0, ',', '.') }} per bulan ({{ $fmt($d['input']['penghasilan']) }} ribu)</td></tr>
        <tr><th>Tanggungan</th><td>{{ $fmt($d['input']['tanggungan']) }} orang</td></tr>
        <tr><th>Skor tempat tinggal</th><td>{{ $fmt($d['input']['tempat_tinggal']) }}</td></tr>
    </table>

    <h2>2. Fuzzifikasi (derajat keanggotaan)</h2>
    <table>
        <thead><tr><th>Variabel</th><th>Himpunan</th><th class="num">Derajat</th></tr></thead>
        <tbody>
        @foreach($d['fuzzifikasi'] as $variabel => $himpunan)
            @foreach($himpunan as $nama => $mu)
                <tr><td>{{ $label[$variabel] }}</td><td>{{ ucfirst($nama) }}</td><td class="num">{{ $fmt($mu) }}</td></tr>
            @endforeach
        @endforeach
        </tbody>
    </table>

    <h2>3. Aturan aktif dan α-predikat (Min)</h2>
    <table>
        <thead><tr><th>Aturan</th><th>Penghasilan</th><th>Tanggungan</th><th>Tempat tinggal</th><th class="num">α</th><th>Prioritas</th></tr></thead>
        <tbody>
        @foreach($d['aturan_aktif'] as $a)
            <tr>
                <td>{{ $a['kode'] }}</td>
                <td>{{ ucfirst($a['kondisi']['penghasilan']) }}</td>
                <td>{{ ucfirst($a['kondisi']['tanggungan']) }}</td>
                <td>{{ ucfirst($a['kondisi']['tempat_tinggal']) }}</td>
                <td class="num">{{ $fmt($a['alpha']) }}</td>
                <td>{{ ucfirst($a['prioritas']) }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <h2>4. Komposisi aturan (Max)</h2>
    <table>
        <tr><th>Rendah</th><th>Sedang</th><th>Tinggi</th></tr>
        <tr><td>{{ $fmt($d['agregasi']['rendah']) }}</td><td>{{ $fmt($d['agregasi']['sedang']) }}</td><td>{{ $fmt($d['agregasi']['tinggi']) }}</td></tr>
    </table>
    <svg viewBox="0 0 420 175" width="420" height="175" role="img" aria-label="Grafik komposisi aturan" style="background:#fff;border:1px solid #d9dfdc;margin-top:.5rem">
        <polygon points="10,150 {{ $poly }} 410,150" fill="#86efac" stroke="#166534"/>
        <line x1="10" y1="150" x2="410" y2="150" stroke="#444"/>
        <line x1="{{ 10 + $d['z'] * 4 }}" y1="10" x2="{{ 10 + $d['z'] * 4 }}" y2="150" stroke="#b91c1c" stroke-dasharray="4"/>
        <text x="10" y="168" font-size="11">0</text><text x="205" y="168" font-size="11">50</text><text x="395" y="168" font-size="11">100</text>
    </svg>

    <h2>5. Defuzzifikasi (centroid)</h2>
    <p>Skor prioritas z* = <strong>{{ $fmt($p->z) }}</strong>, kategori <span class="badge {{ $p->kategori }}">{{ ucfirst($p->kategori) }}</span>.</p>
@endsection
