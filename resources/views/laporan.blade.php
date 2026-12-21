@extends('layouts.app')
@section('title', 'Laporan')
@section('content')
    @php
        $daftar = \App\Models\Periode::latest('id')->get();
        $p = $daftar->firstWhere('id', (int) request('periode')) ?? $daftar->first();
    @endphp
    <div class="judul-tabel">
        <div>
            <h1>Laporan</h1>
            <p>Pilih periode, lalu buka laporan yang dibutuhkan.</p>
        </div>
        @if($p)
            <form method="GET" action="{{ url('/laporan') }}">
                <select name="periode" aria-label="Periode" data-kirim>
                    @foreach($daftar as $d)
                        <option value="{{ $d->id }}" @selected($d->id === $p->id)>{{ $d->nama }}</option>
                    @endforeach
                </select>
            </form>
        @endif
    </div>

    @if(! $p)
        <div class="alert warn">Belum ada periode.</div>
    @else
        @php $url = url('/periode/'.$p->id); @endphp
        <div class="dua daftar-laporan">
            @foreach([
                ['Daftar penerima', 'Nama penerima, tujuan penyaluran, dan jumlah yang diterima.', '/penerima', 'Buka'],
                ['Laporan penyaluran', 'Rekap zakat yang sudah disalurkan, siap dicetak.', '/laporan', 'Buka dan cetak'],
                ['Peringkat mustahik', 'Urutan seluruh mustahik beserta skornya, siap dicetak.', '/cetak', 'Buka dan cetak'],
                ['Kesesuaian', 'Perbandingan hasil sistem dengan penilaian pengurus.', '/kesesuaian', 'Buka'],
                ['Data CSV', 'Unduh data periode ini untuk dibuka di Excel.', '/ekspor.csv', 'Unduh'],
            ] as [$judul, $ket, $tujuan, $tombol])
                <section class="card">
                    <h2>{{ $judul }}</h2>
                    <p>{{ $ket }}</p>
                    <a class="btn secondary" href="{{ $url.$tujuan }}">{{ $tombol }}</a>
                </section>
            @endforeach
        </div>
    @endif
@endsection
