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
        $admin = $u->hasRole('sekretaris');
        $menunggu = \App\Models\Mustahik::where('terdata', false)->latest('id')->get();
        $sisa = $p?->dana_tersedia === null ? null : $p->dana_tersedia - $penerima->sum('jumlah_disalurkan');
        $ikon = [
            'orang' => '<circle cx="9" cy="8" r="3.5"/><path d="M3 20c0-3.5 2.7-6 6-6s6 2.5 6 6M16 5a3 3 0 0 1 0 6M17 14c2.4.6 4 2.8 4 6"/>',
            'cek' => '<circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/>',
            'kirim' => '<path d="M21 3 10 14M21 3l-7 18-4-7-7-4 18-7Z"/>',
            'dompet' => '<rect x="3" y="6" width="18" height="13" rx="2"/><path d="M3 10h18M16 14h2"/>',
        ];
        $svg = fn ($n) => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.$ikon[$n].'</svg>';
        $rp = fn ($x) => $p ? $p->format($x) : '-';
        // [judul, keterangan, peran, sudah selesai, tujuan]
        $langkah = [
            ['Verifikasi mustahik', $jumlahMustahik.' orang terdaftar', 'sekretaris', $jumlahMustahik > 0 && $menunggu->isEmpty(), $admin ? '/mustahik' : null],
            ['Zakat tersedia', $p?->dana_tersedia === null ? 'Belum diisi' : $p->format($p->dana_tersedia), 'bendahara', $p?->dana_tersedia !== null, $halaman],
            ['Hitung prioritas', $penilaian->count().' mustahik dinilai', 'sekretaris', $penilaian->isNotEmpty(), $halaman],
            ['Tetapkan penerima', $penerima->count().' penerima', 'sekretaris', $penerima->isNotEmpty(), $halaman],
            ['Penyaluran', $tersalur.' dari '.$penerima->count().' tersalurkan', 'sekretaris', $penerima->isNotEmpty() && $tersalur === $penerima->count(), $halaman],
        ];
        $berikut = collect($langkah)->first(fn ($l) => ! $l[3]);
        $peran = ['sekretaris' => 'Sekretaris', 'bendahara' => 'Bendahara'];
    @endphp

    <section class="banner">
        <div>
            <h1>Sistem Penyaluran Zakat</h1>
            <ul class="chips"><li>Zakat fitrah</li><li>Zakat maal</li></ul>
        </div>
        <div class="banner-aksi">
            <strong>{{ $p ? $p->nama : 'Belum ada periode' }}</strong>
            @if($p)<span>{{ $p->jenisLabel() }}</span>@endif
            <span>
                @if(! $berikut) Penyaluran sudah selesai
                @elseif($u->hasRole($berikut[2])) Giliran Anda: {{ $berikut[0] }}
                @else Menunggu {{ $peran[$berikut[2]] }}
                @endif
            </span>
            <a class="btn" href="{{ url($berikut && $u->hasRole($berikut[2]) && $berikut[4] ? $berikut[4] : $halaman) }}">{{ $berikut && $u->hasRole($berikut[2]) ? 'Kerjakan' : 'Lihat periode' }}</a>
        </div>
    </section>

    <div class="kpi">
        @foreach([
            ['orang', 'hijau', 'Menunggu verifikasi', $menunggu->count(), 'dari '.$jumlahMustahik.' mustahik'],
            ['cek', 'biru', 'Penerima ditetapkan', $penerima->count(), 'Kuota: '.($p?->kuotaPenerima() ?? '-')],
            ['kirim', 'emas', 'Sudah disalurkan', $tersalur, $rp($penerima->sum('jumlah_disalurkan'))],
            ['dompet', 'ungu', 'Zakat tersedia', $rp($p?->dana_tersedia), 'Sisa: '.$rp($sisa)],
        ] as [$i, $warna, $label, $nilai, $ket])
            <div>
                <i class="ikon {{ $warna }}">{!! $svg($i) !!}</i>
                <p><span>{{ $label }}</span><strong>{{ $nilai }}</strong><small>{{ $ket }}</small></p>
            </div>
        @endforeach
    </div>

    @if($admin)
    <section class="card">
        <div class="card-head">
            <h2>Pendaftar yang perlu diperiksa</h2>
            <a href="{{ url('/daftar') }}" target="_blank" rel="noopener">Buka formulir pendaftaran</a>
        </div>
        @forelse($menunggu->take(5) as $m)
            @php $unggah = $m->berkasAda(); @endphp
            <div class="antre">
                <p><strong>{{ $m->nama }}</strong><small>{{ $m->alamat ?: 'Alamat belum diisi' }}</small></p>
                <span>{{ $unggah ? count($unggah).' berkas diunggah' : 'Tanpa unggahan' }}</span>
                <a class="btn" href="{{ url('/mustahik/'.$m->id.'/edit') }}">Periksa</a>
            </div>
        @empty
            <p class="muted">Tidak ada pendaftar yang menunggu.</p>
        @endforelse
        @if($menunggu->count() > 5)<p class="muted"><a href="{{ url('/mustahik') }}">{{ $menunggu->count() - 5 }} pendaftar lainnya</a></p>@endif
    </section>
    @endif

    <section class="card">
        <div class="card-head"><h2>Alur penyaluran</h2><span class="muted">{{ collect($langkah)->where(3, true)->count() }} dari {{ count($langkah) }} selesai</span></div>
        <ol class="alur">
            @foreach($langkah as $i => [$judul, $ket, $oleh, $selesai, $tujuan])
                <li class="{{ $selesai ? 'selesai' : ($berikut && $berikut[0] === $judul ? 'kini' : '') }}">
                    <span class="titik" aria-hidden="true">{{ $selesai ? '✓' : $i + 1 }}</span>
                    <strong>{{ $judul }}</strong>
                    <small>{{ $peran[$oleh] }}</small>
                </li>
            @endforeach
        </ol>
    </section>

@endsection
