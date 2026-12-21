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
        $belumLengkap = \App\Models\Mustahik::all()->filter(fn ($m) => $m->kurang())->count();
        $sisa = $p?->dana_tersedia === null ? null : $p->dana_tersedia - $penerima->sum('jumlah_disalurkan');
        $persen = $p?->dana_tersedia ? min(100, round($penerima->sum('jumlah_disalurkan') / $p->dana_tersedia * 100)) : 0;
        $ikon = [
            'orang' => '<circle cx="9" cy="8" r="3.5"/><path d="M3 20c0-3.5 2.7-6 6-6s6 2.5 6 6M16 5a3 3 0 0 1 0 6M17 14c2.4.6 4 2.8 4 6"/>',
            'cek' => '<circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/>',
            'kirim' => '<path d="M21 3 10 14M21 3l-7 18-4-7-7-4 18-7Z"/>',
            'dompet' => '<rect x="3" y="6" width="18" height="13" rx="2"/><path d="M3 10h18M16 14h2"/>',
            'beras' => '<path d="M5 11h14c0 5-3 9-7 9s-7-4-7-9ZM9 7c0-2 1-3 3-3s3 1 3 3"/>',
            'harta' => '<ellipse cx="12" cy="7" rx="7" ry="3"/><path d="M5 7v10c0 1.7 3.1 3 7 3s7-1.3 7-3V7M5 12c0 1.7 3.1 3 7 3s7-1.3 7-3"/>',
            'rumah' => '<path d="M3 11 12 4l9 7M5 10v10h14V10"/>',
            'hati' => '<path d="M12 20s-8-4.8-8-11a4.5 4.5 0 0 1 8-2.8A4.5 4.5 0 0 1 20 9c0 6.200-8 11-8 11Z"/>',
        ];
        $svg = fn ($n) => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.$ikon[$n].'</svg>';
        $rp = fn ($x) => $x === null ? '-' : 'Rp'.number_format($x, 0, ',', '.');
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

    <section class="banner">
        <div>
            <h1>Sistem Penyaluran Zakat</h1>
            <p>Menentukan siapa yang didahulukan menerima zakat di Masjid Al Muhajirin Cibubur.</p>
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
            ['orang', 'hijau', 'Data mustahik', $jumlahMustahik, $belumLengkap ? $belumLengkap.' berkas belum lengkap' : 'Berkas lengkap semua'],
            ['cek', 'biru', 'Penerima ditetapkan', $penerima->count(), 'Kuota: '.($p?->kuotaPenerima() ?? '-')],
            ['kirim', 'emas', 'Sudah disalurkan', $tersalur, $rp($penerima->sum('jumlah_disalurkan'))],
            ['dompet', 'ungu', 'Dana tersedia', $rp($p?->dana_tersedia), 'Sisa: '.$rp($sisa)],
        ] as [$i, $warna, $label, $nilai, $ket])
            <div>
                <i class="ikon {{ $warna }}">{!! $svg($i) !!}</i>
                <p><span>{{ $label }}</span><strong>{{ $nilai }}</strong><small>{{ $ket }}</small></p>
            </div>
        @endforeach
    </div>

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

    <div class="dash">
        <section class="card">
            <div class="card-head">
                <h2>Prioritas teratas</h2>
                @if($penilaian->isNotEmpty())<a href="{{ url($halaman) }}">Lihat semua</a>@endif
            </div>
            @forelse($penilaian->take(5) as $i => $x)
                <a class="rank" href="{{ url('/penilaian/'.$x->id) }}">
                    <span class="rank-no">{{ $i + 1 }}</span>
                    <span class="rank-nama">
                        <strong>{{ $x->nama }}</strong>
                        <span class="bar {{ $x->kategori }}"><b style="width:{{ round($x->z) }}%"></b></span>
                    </span>
                    <span class="rank-skor">{{ number_format($x->z, 2, ',', '.') }}</span>
                    <span class="badge {{ $x->kategori }}">{{ ucfirst($x->kategori) }}</span>
                </a>
            @empty
                <p class="muted">Peringkat muncul setelah prioritas dihitung.</p>
            @endforelse
        </section>

        <section class="card dana">
            <div class="card-head"><h2>Penggunaan dana</h2></div>
            <div class="donat" style="--persen:{{ $persen }}" role="img" aria-label="{{ $persen }} persen dana sudah disalurkan"><span><strong>{{ $persen }}%</strong>tersalurkan</span></div>
            <dl>
                <div><dt class="d-salur">Disalurkan</dt><dd>{{ $rp($penerima->sum('jumlah_disalurkan')) }}</dd></div>
                <div><dt class="d-sisa">Sisa</dt><dd>{{ $rp($sisa) }}</dd></div>
            </dl>
        </section>
    </div>

    <h2 class="sub-judul">Panduan singkat</h2>
    <div class="panduan">
        @foreach([
            ['beras', 'hijau', 'Zakat fitrah', 'Wajib tiap jiwa di bulan Ramadan, berupa beras atau uang.'],
            ['harta', 'emas', 'Zakat maal', 'Zakat harta yang sudah mencapai batas wajib (nisab).'],
            ['hati', 'biru', 'Fakir', 'Tidak punya harta dan penghasilan yang layak.'],
            ['rumah', 'ungu', 'Miskin', 'Punya penghasilan, tetapi belum mencukupi kebutuhan.'],
        ] as [$i, $warna, $judul, $ket])
            <section>
                <i class="ikon {{ $warna }}">{!! $svg($i) !!}</i>
                <h3>{{ $judul }}</h3>
                <p>{{ $ket }}</p>
            </section>
        @endforeach
    </div>
    <div class="dua">
        <section class="card">
            <h2>Syarat berkas</h2>
            <ul class="chips gelap">@foreach(\App\Models\Mustahik::SYARAT as $nama)<li>{{ $nama }}</li>@endforeach</ul>
        </section>
        <section class="card">
            <h2>Yang dinilai</h2>
            <ul class="chips gelap"><li>Penghasilan</li><li>Tanggungan</li><li>Tempat tinggal</li><li>Kesehatan</li></ul>
        </section>
    </div>
@endsection
