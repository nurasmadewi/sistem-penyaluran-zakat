@extends('layouts.app')
@section('title', 'Cek Status')
@section('content')
    <div class="publik">
    <h1>Cek status penerima zakat</h1>
    @if(session('kode'))
        <div class="alert ok" role="status">
            <strong>Pendaftaran terkirim.</strong> Catat atau foto kode ini:
            <span class="kode">{{ session('kode') }}</span>
        </div>
    @endif
    <form method="POST" action="{{ url('/cek') }}" class="stack isian">
        @csrf
        <label for="kode">Kode pendaftaran</label>
        <div class="inline-form">
            <input type="text" id="kode" name="kode" value="{{ $kode ?: session('kode') }}" required maxlength="8" autocomplete="off">
            <button class="btn" type="submit">Cek</button>
        </div>
    </form>
    @if($kode !== '' && ! $m)
        <div class="alert warn">Kode tidak ditemukan. Periksa lagi, atau tanyakan ke pengurus masjid.</div>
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
                        ditetapkan sebagai penerima, menunggu {{ $p->periode->beras() ? 'beras diantar ke alamat Anda' : ($m->no_rekening ? 'transfer ke rekening Anda' : 'pengambilan tunai') }}.
                    @endif
                </p>
            @endforeach
        </section>
    @endif
    <p class="actions"><a class="btn secondary" href="{{ url('/daftar') }}">Daftar baru</a> <a class="btn secondary" href="{{ url('/login') }}">Halaman masuk</a></p>
    </div>
@endsection
