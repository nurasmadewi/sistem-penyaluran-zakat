@extends('layouts.app')
@section('title', 'Beranda')
@section('content')
    <h1>Selamat datang</h1>
    <p>Aplikasi ini membantu pengurus menentukan siapa yang didahulukan menerima zakat. Hasilnya berupa saran urutan. Keputusan akhir tetap ada pada pengurus.</p>

    <div class="alert ok" role="status">
        <p>Data mustahik tersimpan: <strong>{{ $jumlahMustahik }} orang</strong>.
        @if($periodeTerakhir)
            Periode terakhir: <strong>{{ $periodeTerakhir->nama }}</strong>.
        @endif
        </p>
    </div>

    <div class="tiles">
        <a class="tile" href="{{ url('/mustahik') }}"><strong>Data mustahik</strong>Tambah, ubah, atau cari data penerima zakat.</a>
        <a class="tile" href="{{ url('/periode') }}"><strong>Periode dan peringkat</strong>Hitung prioritas dan lihat urutan penerima.</a>
        <a class="tile" href="{{ url('/cadangan') }}"><strong>Cadangan data</strong>Simpan salinan data atau pulihkan.</a>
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
