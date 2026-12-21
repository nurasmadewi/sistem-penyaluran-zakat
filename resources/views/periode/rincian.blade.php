@extends('layouts.app')
@section('title', 'Rincian '.$p->nama)
@php
    $fmt = fn ($x) => number_format((float) $x, 2, ',', '.');
    $bulat = fn ($x) => number_format((float) $x, fmod((float) $x, 1.0) == 0.0 ? 0 : 2, ',', '.');
    $label = ['penghasilan' => 'Penghasilan (ribu Rp)', 'tanggungan' => 'Tanggungan (orang)', 'tempat_tinggal' => 'Tempat tinggal (skor)', 'kesehatan' => 'Kesehatan (skor)'];
    $titik = $p->kurvaKomposisi();
    $poly = collect($titik)->map(fn ($t) => round(20 + $t[0] * 5.6, 1).','.round(190 - $t[1] * 160, 1))->implode(' ');
@endphp
@section('content')
    <h1>Rincian perhitungan: {{ $p->nama }}</h1>
    <p class="muted">Periode {{ $p->periode->nama }}. Halaman ini menunjukkan langkah perhitungan Fuzzy Mamdani dari awal sampai skor akhir.</p>
    <div class="actions"><a class="btn secondary" href="{{ url('/periode/'.$p->periode_id) }}">Kembali ke peringkat</a></div>

    @include('periode._panduan', ['judul' => 'Cara membaca perhitungan', 'butir' => [
        ['Masukan', 'Data mustahik yang dinilai.'],
        ['Fuzzifikasi', 'Tiap data diubah menjadi derajat 0 sampai 1 pada tiap himpunan.'],
        ['Aturan aktif', 'Aturan yang cocok, diambil nilai terkecilnya (Min).'],
        ['Komposisi', 'Nilai terbesar tiap prioritas digabung (Max).'],
        ['Skor akhir', 'Titik tengah daerah gabungan (centroid), 0 sampai 100.'],
    ]])

    <h2>1. Masukan</h2>
    <div class="table-wrap" tabindex="0"><table>
        <tr><th>Penghasilan</th><td>Rp{{ number_format($p->penghasilan, 0, ',', '.') }} per bulan ({{ $bulat($d['input']['penghasilan']) }} ribu)</td></tr>
        <tr><th>Tanggungan</th><td>{{ $bulat($d['input']['tanggungan']) }} orang</td></tr>
        <tr><th>Skor tempat tinggal</th><td>{{ $bulat($d['input']['tempat_tinggal']) }}</td></tr>
        @if(isset($d['input']['kesehatan']))
            <tr><th>Skor kondisi kesehatan</th><td>{{ $bulat($d['input']['kesehatan']) }}</td></tr>
        @endif
    </table></div>

    <h2>2. Fuzzifikasi (derajat keanggotaan)</h2>
    <div class="table-wrap" tabindex="0"><table>
        <thead><tr><th>Variabel</th><th>Himpunan</th><th class="num">Derajat</th></tr></thead>
        <tbody>
        @foreach($d['fuzzifikasi'] as $variabel => $himpunan)
            @foreach($himpunan as $nama => $mu)
                <tr><td>{{ $label[$variabel] }}</td><td>{{ ucfirst($nama) }}</td><td class="num">{{ $fmt($mu) }}</td></tr>
            @endforeach
        @endforeach
        </tbody>
    </table></div>

    <h2>3. Aturan aktif dan α-predikat (Min)</h2>
    <div class="table-wrap" tabindex="0"><table>
        <thead><tr><th>Aturan</th><th>Penghasilan</th><th>Tanggungan</th><th>Tempat tinggal</th><th>Kesehatan</th><th class="num">α</th><th>Prioritas</th></tr></thead>
        <tbody>
        @foreach($d['aturan_aktif'] as $a)
            <tr>
                <td><strong>{{ $a['kode'] }}</strong></td>
                <td>{{ ucfirst($a['kondisi']['penghasilan']) }}</td>
                <td>{{ ucfirst($a['kondisi']['tanggungan']) }}</td>
                <td>{{ ucfirst($a['kondisi']['tempat_tinggal']) }}</td>
                <td>{{ ucfirst($a['kondisi']['kesehatan'] ?? '-') }}</td>
                <td class="num">{{ $fmt($a['alpha']) }}</td>
                <td>{{ ucfirst($a['prioritas']) }}</td>
            </tr>
        @endforeach
        </tbody>
    </table></div>

    <h2>4. Komposisi aturan (Max)</h2>
    <div class="table-wrap" tabindex="0"><table>
        <thead><tr><th class="num">Rendah</th><th class="num">Sedang</th><th class="num">Tinggi</th></tr></thead>
        <tr><td class="num">{{ $fmt($d['agregasi']['rendah']) }}</td><td class="num">{{ $fmt($d['agregasi']['sedang']) }}</td><td class="num">{{ $fmt($d['agregasi']['tinggi']) }}</td></tr>
    </table></div>
    <p class="hint" style="margin-top:1rem">Grafik: bidang hijau adalah hasil gabungan aturan. Garis putus-putus merah menandai skor akhir.</p>
    <svg class="chart" viewBox="0 0 620 235" width="620" role="img" aria-label="Grafik komposisi aturan dan skor akhir {{ $fmt($p->z) }}" font-family="Segoe UI, Arial, sans-serif" font-size="16">
        <polygon points="20,190 {{ $poly }} 580,190" fill="#a7d9b8" stroke="#0f5132" stroke-width="2"/>
        <line x1="20" y1="190" x2="580" y2="190" stroke="#14211a" stroke-width="2"/>
        <line x1="{{ 20 + $d['z'] * 5.6 }}" y1="20" x2="{{ 20 + $d['z'] * 5.6 }}" y2="190" stroke="#a01616" stroke-width="3" stroke-dasharray="6 5"/>
        <text x="20" y="215" text-anchor="middle" fill="#14211a">0</text>
        <text x="300" y="215" text-anchor="middle" fill="#14211a">50</text>
        <text x="580" y="215" text-anchor="middle" fill="#14211a">100</text>
    </svg>

    <h2>5. Defuzzifikasi (centroid)</h2>
    <div class="panel">
        <p style="margin:0">Skor prioritas z* = <strong>{{ $fmt($p->z) }}</strong>, kategori <span class="badge {{ $p->kategori }}">{{ ucfirst($p->kategori) }}</span></p>
    </div>
@endsection
