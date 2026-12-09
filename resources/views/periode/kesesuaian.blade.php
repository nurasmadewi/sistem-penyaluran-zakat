@extends('layouts.app')
@section('title', 'Kesesuaian '.$periode->nama)
@section('content')
    <h1>Laporan Kesesuaian: {{ $periode->nama }}</h1>
    <p class="muted"><a href="{{ url('/periode/'.$periode->id) }}">Kembali ke peringkat</a></p>
    @if($laporan['total'] === 0)
        <p class="muted">Belum ada data uji. Isi kolom "Penilaian prioritas oleh pengurus" pada data mustahik, lalu hitung periode ini.</p>
    @else
        <p>Akurasi = jumlah data yang sesuai / jumlah seluruh data uji × 100%</p>
        <p>
            Akurasi = {{ $laporan['sesuai'] }} / {{ $laporan['total'] }} × 100% =
            <strong>{{ number_format($laporan['akurasi'], 2, ',', '.') }}%</strong>
        </p>
        <table>
            <thead><tr><th>Nama</th><th class="num">Skor</th><th>Hasil sistem</th><th>Penilaian pengurus</th><th>Keterangan</th></tr></thead>
            <tbody>
            @foreach($laporan['baris'] as $b)
                <tr>
                    <td>{{ $b->nama }}</td>
                    <td class="num">{{ number_format($b->z, 2, ',', '.') }}</td>
                    <td>{{ ucfirst($b->kategori) }}</td>
                    <td>{{ ucfirst($b->penilaian_pengurus) }}</td>
                    <td>{{ $b->sesuai ? 'Sesuai' : 'Tidak sesuai' }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif
@endsection
