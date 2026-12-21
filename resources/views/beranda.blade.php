@extends('layouts.app')
@section('title', 'Beranda')
@section('content')
    <h1>Selamat datang, {{ auth()->user()->name }}</h1>
    <p>Aplikasi ini membantu pengurus menentukan prioritas penyaluran zakat menggunakan metode <strong>Fuzzy Mamdani</strong>. Hasil perhitungan berupa saran peringkat; keputusan akhir tetap pada pengurus.</p>

    @php
        $penerima = $periodeTerakhir ? $periodeTerakhir->penilaians()->where('ditetapkan', true)->get() : collect();
        $dana = $periodeTerakhir?->dana_tersedia;
    @endphp
    <div class="stats">
        <div class="stat"><div class="stat-label">Data mustahik</div><div class="stat-val">{{ $jumlahMustahik }}</div></div>
        <div class="stat"><div class="stat-label">Penerima ditetapkan</div><div class="stat-val">{{ $penerima->count() }}</div></div>
        <div class="stat"><div class="stat-label">Sudah disalurkan</div><div class="stat-val">{{ $penerima->filter->tersalurkan()->count() }}</div></div>
        <div class="stat"><div class="stat-label">Dana tersedia</div><div class="stat-val">{{ $dana === null ? '-' : 'Rp'.number_format($dana, 0, ',', '.') }}</div></div>
    </div>
    <p class="muted">{{ $periodeTerakhir ? 'Angka penerima dan dana dari periode '.$periodeTerakhir->nama.'.' : 'Belum ada periode penilaian.' }}</p>

    <div class="tiles">
        @if(auth()->user()->hasRole('bidang_sosial'))
            <a class="tile" href="{{ url('/mustahik') }}"><strong>Data mustahik</strong>Tambah, ubah, atau cari data calon penerima zakat.</a>
        @endif
        <a class="tile" href="{{ url('/periode') }}"><strong>Periode dan peringkat</strong>Hitung prioritas, atur dana, dan tetapkan penerima.</a>
        @if(auth()->user()->hasRole('sekretaris'))
            <a class="tile" href="{{ url('/aturan') }}"><strong>Aturan Fuzzy (81)</strong>Lihat atau sesuaikan basis aturan Mamdani.</a>
            <a class="tile" href="{{ url('/himpunan') }}"><strong>Himpunan fuzzy</strong>Ubah batas nilai tiap kriteria.</a>
            <a class="tile" href="{{ url('/pengguna') }}"><strong>Kelola pengguna</strong>Tambah atau atur akun pengurus per peran.</a>
            <a class="tile" href="{{ url('/cadangan') }}"><strong>Cadangan data</strong>Simpan salinan data atau pulihkan.</a>
        @endif
    </div>

    <div class="panel">
        <h2 style="margin-top:0">Alur penyaluran</h2>
        <ol class="steps">
            <li><b>Bidang Sosial mendata mustahik</b>Lengkapi syarat berkas dan empat kriteria.</li>
            <li><b>Bendahara mengisi dana</b>Di dalam periode, isi dana tersedia dan besaran bantuan.</li>
            <li><b>Bidang Sosial menghitung prioritas</b>Buat periode, lalu tekan "Hitung prioritas".</li>
            <li><b>Ketua menetapkan penerima</b>Tinjau urutan dan rincian perhitungan.</li>
            <li><b>Penyaluran dan laporan</b>Bidang Sosial mencatat penyaluran, lalu laporan dicetak.</li>
        </ol>
    </div>
@endsection
