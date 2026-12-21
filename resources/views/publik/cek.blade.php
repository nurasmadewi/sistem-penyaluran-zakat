@extends('layouts.app')
@section('title', 'Cek Status')
@section('content')
    <div class="publik">
    <h1>Cek status penerima zakat</h1>
    @if($kirim = session('terkirim'))
        <div class="alert ok" role="status"><strong>Pendaftaran terkirim.</strong> Tekan "Cek" kapan saja untuk melihat status.</div>
    @endif
    <form method="POST" action="{{ url('/cek') }}" class="stack isian">
        @csrf
        <div class="form-grid">
            <div class="field">
                <label for="nama">Nama lengkap</label>
                <input type="text" id="nama" name="nama" value="{{ $isian['nama'] ?? $kirim['nama'] ?? '' }}" required maxlength="150">
            </div>
            <div class="field">
                <label for="tanggal_lahir">Tanggal lahir</label>
                <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="{{ $isian['tanggal_lahir'] ?? $kirim['tanggal_lahir'] ?? '' }}" required>
            </div>
        </div>
        <div class="actions"><button class="btn" type="submit">Cek</button></div>
    </form>
    @if($isian && ! $m)
        <div class="alert warn">Data tidak ditemukan. Periksa ejaan nama dan tanggal lahir, atau tanyakan ke pengurus masjid.</div>
    @elseif($m)
        <section class="bagian">
            <h2>{{ $m->nama }}</h2>
            @if(! $m->terdata)
                <p>Status: <strong>Menunggu verifikasi pengurus.</strong> Pengurus sedang memeriksa data dan berkas Anda.</p>
            @elseif($m->kurang())
                <p>Status: <strong>Berkas belum lengkap.</strong> Kurang: {{ implode(', ', $m->kurang()) }}.</p>
            @elseif($penerimaan->isEmpty())
                <p>Status: <strong>Terverifikasi.</strong> Belum ditetapkan sebagai penerima pada periode berjalan.</p>
            @endif
            @foreach($penerimaan as $p)
                <p><strong>{{ $p->periode->nama }}</strong> ({{ $p->periode->jenisLabel() }}):
                    @if($p->tersalurkan())
                        sudah disalurkan {{ $p->periode->format($p->jumlah_disalurkan) }} pada {{ $p->tersalurkan_at->format('d/m/Y') }}.
                    @else
                        ditetapkan sebagai penerima, menunggu {{ $p->periode->beras() ? 'beras diantar ke alamat Anda' : ($m->nama_bank ? 'transfer ke '.$m->nama_bank.' Anda' : 'uang tunai diserahkan') }}.
                    @endif
                </p>
            @endforeach
        </section>
    @endif
    <p class="actions"><a class="btn secondary" href="{{ url('/daftar') }}">Daftar baru</a> <a class="btn secondary" href="{{ url('/login') }}">Halaman masuk</a></p>
    </div>
@endsection
