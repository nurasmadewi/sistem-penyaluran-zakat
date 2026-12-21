@extends('layouts.app')
@section('title', 'Beranda')
@section('content')
    <h1>Selamat datang, {{ auth()->user()->name }}</h1>
    <p>Aplikasi ini membantu pengurus menentukan prioritas penyaluran zakat menggunakan metode <strong>Fuzzy Mamdani</strong>. Hasil perhitungan berupa saran peringkat; keputusan akhir tetap pada pengurus.</p>

    <div class="stats">
        <div class="stat">
            <div class="stat-label">Peran aktif</div>
            <div class="stat-val" style="font-size:1.15rem">{{ auth()->user()->roleLabel() }}</div>
        </div>
        <div class="stat">
            <div class="stat-label">Data mustahik</div>
            <div class="stat-val">{{ $jumlahMustahik }} orang</div>
        </div>
        <div class="stat">
            <div class="stat-label">Periode terakhir</div>
            <div class="stat-val" style="font-size:1.15rem">{{ $periodeTerakhir ? $periodeTerakhir->nama : 'Belum ada' }}</div>
        </div>
    </div>

    <div class="tiles">
        @if(auth()->user()->hasRole('sekretaris', 'bidang_sosial'))
            <a class="tile" href="{{ url('/mustahik') }}"><strong>Data mustahik</strong>Tambah, ubah, atau cari data calon penerima zakat.</a>
        @endif
        <a class="tile" href="{{ url('/periode') }}"><strong>Periode dan peringkat</strong>Hitung prioritas, atur dana, dan tetapkan penerima.</a>
        @if(auth()->user()->hasRole('sekretaris'))
            <a class="tile" href="{{ url('/aturan') }}"><strong>Aturan Fuzzy (81)</strong>Lihat atau sesuaikan basis aturan Mamdani.</a>
            <a class="tile" href="{{ url('/pengguna') }}"><strong>Kelola pengguna</strong>Tambah atau atur akun pengurus per peran.</a>
            <a class="tile" href="{{ url('/cadangan') }}"><strong>Cadangan data</strong>Simpan salinan data atau pulihkan.</a>
        @endif
    </div>

    <div class="panel">
        <h2 style="margin-top:0">Cara memakai</h2>
        <ol class="steps">
            <li><b>Isi data mustahik</b>Buka menu Mustahik, lalu tambah satu per satu.</li>
            <li><b>Buat periode</b>Buka menu Periode, beri nama, misalnya "Ramadan 1447 H".</li>
            <li><b>Hitung prioritas</b>Di dalam periode, tekan tombol "Hitung prioritas".</li>
            <li><b>Tinjau dan tetapkan</b>Lihat urutan dan rincian, tetapkan penerima, lalu cetak bila perlu.</li>
        </ol>
    </div>
@endsection
