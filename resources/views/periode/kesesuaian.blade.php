@extends('layouts.app')
@section('title', 'Kesesuaian '.$periode->nama)
@section('content')
    <h1>Laporan kesesuaian: {{ $periode->nama }}</h1>
    <div class="actions"><a class="btn secondary" href="{{ url('/periode/'.$periode->id) }}">Kembali ke peringkat</a></div>
    @include('periode._panduan', ['judul' => 'Cara memakai laporan ini', 'butir' => [
        ['Isi penilaian pengurus', 'Di data mustahik, pilih prioritas menurut pengurus sebelum melihat hasil sistem.'],
        ['Hitung periode', 'Sistem memberi kategori rendah, sedang, atau tinggi.'],
        ['Bandingkan', 'Penilaian 1-2 dihitung rendah, 3 sedang, 4-5 tinggi, lalu dibandingkan dengan hasil sistem.'],
    ]])
    @if($laporan['total'] === 0)
        <div class="alert warn">Belum ada data uji. Isi kolom "Penilaian prioritas oleh pengurus" pada data mustahik, lalu hitung periode ini.</div>
    @else
        <div class="panel">
            <p class="muted">Akurasi = jumlah data yang sesuai / jumlah seluruh data uji × 100%</p>
            <p>Akurasi = {{ $laporan['sesuai'] }} / {{ $laporan['total'] }} × 100% =
                <strong>{{ number_format($laporan['akurasi'], 2, ',', '.') }}%</strong></p>
        </div>
        <h2>Perbandingan per mustahik</h2>
        <div class="table-wrap" tabindex="0">
            <table>
                <thead><tr><th>Nama</th><th class="num">Skor</th><th>Hasil sistem</th><th>Penilaian pengurus</th><th>Keterangan</th></tr></thead>
                <tbody>
                @foreach($laporan['baris'] as $b)
                    <tr>
                        <td><strong>{{ $b->nama }}</strong></td>
                        <td class="num">{{ number_format($b->z, 2, ',', '.') }}</td>
                        <td>{{ ucfirst($b->kategori) }}</td>
                        <td>{{ is_numeric($b->penilaian_pengurus) ? $b->penilaian_pengurus.'. '.(\App\Models\Mustahik::PRIORITAS[$b->penilaian_pengurus] ?? '') : ucfirst($b->penilaian_pengurus) }}</td>
                        <td>{{ $b->sesuai ? 'Sesuai' : 'Tidak sesuai' }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
