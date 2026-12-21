@extends('layouts.app')
@section('title', 'Beranda')
@section('content')
    @php
        $u = auth()->user();
        $p = $periodeTerakhir;
        $penilaian = $p ? $p->penilaians()->orderByDesc('z')->get() : collect();
        $penerima = $penilaian->where('ditetapkan', true);
        $tersalur = $penerima->filter->tersalurkan()->count();
        $halaman = $p ? '/periode/'.$p->id : '/periode';
        // [judul, keterangan, peran, sudah selesai, tujuan]
        $langkah = [
            ['Data mustahik', $jumlahMustahik.' orang terdata', 'bidang_sosial', $jumlahMustahik > 0, $u->hasRole('bidang_sosial') ? '/mustahik' : null],
            ['Dana zakat', $p?->dana_tersedia === null ? 'Belum diisi' : 'Rp'.number_format($p->dana_tersedia, 0, ',', '.'), 'bendahara', $p?->dana_tersedia !== null, $halaman],
            ['Hitung prioritas', $penilaian->count().' mustahik dinilai', 'bidang_sosial', $penilaian->isNotEmpty(), $halaman],
            ['Tetapkan penerima', $penerima->count().' penerima', 'ketua', $penerima->isNotEmpty(), $halaman],
            ['Penyaluran', $tersalur.' dari '.$penerima->count().' tersalurkan', 'bidang_sosial', $penerima->isNotEmpty() && $tersalur === $penerima->count(), $halaman],
        ];
        $berikut = collect($langkah)->first(fn ($l) => ! $l[3]);
        $peran = ['bidang_sosial' => 'Bidang Sosial', 'bendahara' => 'Bendahara', 'ketua' => 'Ketua'];
    @endphp

    <section class="hero">
        <div>
            <h1>Selamat datang, {{ $u->name }}</h1>
            <p>{{ config('zakat.cakupan') }}.</p>
            <p>{{ $p ? 'Periode berjalan: '.$p->nama : 'Belum ada periode penilaian.' }}</p>
            <p class="hero-next">
                @if(! $berikut) Seluruh penyaluran periode ini sudah selesai.
                @elseif($u->hasRole($berikut[2])) Langkah Anda berikutnya: {{ $berikut[0] }}.
                @else Menunggu {{ $peran[$berikut[2]] }}: {{ $berikut[0] }}.
                @endif
            </p>
        </div>
        <a class="hero-btn" href="{{ url($berikut && $u->hasRole($berikut[2]) && $berikut[4] ? $berikut[4] : $halaman) }}">{{ $berikut && $u->hasRole($berikut[2]) ? 'Kerjakan sekarang' : 'Lihat periode' }}</a>
    </section>

    <div class="kpi">
        <div><span>Data mustahik</span><strong>{{ $jumlahMustahik }}</strong></div>
        <div><span>Penerima ditetapkan</span><strong>{{ $penerima->count() }}</strong></div>
        <div><span>Sudah disalurkan</span><strong>{{ $tersalur }}</strong></div>
        <div><span>Dana tersedia</span><strong>{{ $p?->dana_tersedia === null ? '-' : 'Rp'.number_format($p->dana_tersedia, 0, ',', '.') }}</strong></div>
    </div>

    <div class="dash">
        <section class="card">
            <div class="card-head">
                <h2>Prioritas teratas</h2>
                @if($penilaian->isNotEmpty())<a href="{{ url($halaman) }}">Lihat semua</a>@endif
            </div>
            @forelse($penilaian->take(5) as $i => $x)
                <a class="rank" href="{{ url('/penilaian/'.$x->id) }}">
                    <span class="rank-no">{{ $i + 1 }}</span>
                    <span class="rank-nama"><strong>{{ $x->nama }}</strong><small>Skor {{ number_format($x->z, 2, ',', '.') }}</small></span>
                    <span class="badge {{ $x->kategori }}">{{ ucfirst($x->kategori) }}</span>
                </a>
            @empty
                <p class="muted">Peringkat muncul setelah prioritas dihitung.</p>
            @endforelse
        </section>

        <section class="card">
            <div class="card-head"><h2>Alur penyaluran</h2></div>
            <ol class="alur">
                @foreach($langkah as $i => [$judul, $ket, $oleh, $selesai, $tujuan])
                    <li class="{{ $selesai ? 'selesai' : ($berikut && $berikut[0] === $judul ? 'kini' : '') }}">
                        <span class="titik" aria-hidden="true">{{ $selesai ? '✓' : $i + 1 }}</span>
                        <div><strong>{{ $judul }}</strong><small>{{ $ket }}, oleh {{ $peran[$oleh] }}</small></div>
                    </li>
                @endforeach
            </ol>
        </section>
    </div>
@endsection
