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

    <header class="intro">
        <h1>Sistem Penyaluran Zakat</h1>
        <p>Membantu pengurus Masjid Al Muhajirin Cibubur menentukan siapa yang didahulukan menerima <strong>zakat fitrah</strong> dan <strong>zakat maal</strong>. Peringkat dihitung dengan metode Fuzzy Mamdani; keputusan akhir tetap pada pengurus.</p>
    </header>

    <div class="next">
        <p>
            <strong>{{ $p ? $p->nama : 'Belum ada periode penilaian' }}</strong>
            <span>
                @if(! $berikut) Seluruh penyaluran periode ini sudah selesai.
                @elseif($u->hasRole($berikut[2])) Langkah Anda berikutnya: {{ $berikut[0] }}.
                @else Menunggu {{ $peran[$berikut[2]] }}: {{ $berikut[0] }}.
                @endif
            </span>
        </p>
        <a class="btn" href="{{ url($berikut && $u->hasRole($berikut[2]) && $berikut[4] ? $berikut[4] : $halaman) }}">{{ $berikut && $u->hasRole($berikut[2]) ? 'Kerjakan' : 'Lihat periode' }}</a>
    </div>

    <div class="kpi">
        <div><span>Data mustahik</span><strong>{{ $jumlahMustahik }}</strong><small>{{ $belumLengkap ? $belumLengkap.' berkas belum lengkap' : 'Berkas lengkap semua' }}</small></div>
        <div><span>Penerima ditetapkan</span><strong>{{ $penerima->count() }}</strong><small>Kuota: {{ $p?->kuotaPenerima() ?? '-' }}</small></div>
        <div><span>Sudah disalurkan</span><strong>{{ $tersalur }}</strong><small>{{ $rp($penerima->sum('jumlah_disalurkan')) }}</small></div>
        <div><span>Dana tersedia</span><strong>{{ $rp($p?->dana_tersedia) }}</strong><small>Sisa: {{ $rp($sisa) }}</small></div>
    </div>

    <div class="info">
        <section class="card">
            <h2>Zakat yang disalurkan</h2>
            <dl>
                <dt>Zakat fitrah</dt>
                <dd>Zakat wajib setiap jiwa muslim pada bulan Ramadan, ditunaikan sebelum salat Idulfitri berupa beras atau uang.</dd>
                <dt>Zakat maal</dt>
                <dd>Zakat atas harta yang sudah mencapai batas wajib (nisab), misalnya simpanan, emas, atau hasil usaha.</dd>
            </dl>
        </section>
        <section class="card">
            <h2>Siapa yang berhak</h2>
            <dl>
                <dt>Fakir</dt>
                <dd>Tidak memiliki harta dan penghasilan yang layak untuk kebutuhan pokok.</dd>
                <dt>Miskin</dt>
                <dd>Memiliki harta atau penghasilan, tetapi tidak mencukupi kebutuhan pokok.</dd>
            </dl>
        </section>
        <section class="card">
            <h2>Syarat dan penilaian</h2>
            <dl>
                <dt>Syarat berkas</dt>
                <dd>Terdata resmi di masjid, KTP, Kartu Keluarga, dan SKTM.</dd>
                <dt>Yang dinilai</dt>
                <dd>Penghasilan, jumlah tanggungan, kondisi tempat tinggal, dan kondisi kesehatan.</dd>
            </dl>
        </section>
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
