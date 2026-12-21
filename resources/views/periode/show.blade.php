@extends('layouts.app')
@section('title', $periode->nama)
@section('content')
    <h1>{{ $periode->nama }}</h1>
    <p><span class="badge rendah">{{ $periode->jenisLabel() }}</span>@if($periode->terkunci()) <span class="badge">Dikunci {{ $periode->dikunci_at->format('d/m/Y') }}</span>@endif</p>
    @php
        $penerimaSaja = $peringkat->where('ditetapkan', true);
        $langkah = [
            ['Isi zakat', 'Bendahara', $periode->dana_tersedia !== null],
            ['Hitung prioritas', 'Sekretaris', $peringkat->isNotEmpty()],
            ['Tetapkan penerima', 'Sekretaris', $penerimaSaja->isNotEmpty()],
            ['Salurkan', 'Sekretaris', $penerimaSaja->isNotEmpty() && $penerimaSaja->every(fn ($x) => $x->tersalurkan())],
        ];
        $berikut = collect($langkah)->search(fn ($l) => ! $l[2]);
    @endphp
    <section class="card">
        <ol class="alur empat">
            @foreach($langkah as $i => [$judul, $oleh, $selesai])
                <li class="{{ $selesai ? 'selesai' : ($i === $berikut ? 'kini' : '') }}">
                    <span class="titik" aria-hidden="true">{{ $selesai ? '✓' : $i + 1 }}</span>
                    <strong>{{ $judul }}</strong><small>{{ $oleh }}</small>
                </li>
            @endforeach
        </ol>
    </section>
    <div class="toolbar">
        <div class="toolbar-main">
        @if(! $periode->terkunci())
            @if(auth()->user()->hasRole('sekretaris'))
            <form method="POST" action="{{ url('/periode/'.$periode->id.'/hitung') }}" class="inline">
                @csrf <button class="btn" type="submit">Hitung prioritas</button>
            </form>
            @endif
            @if($peringkat->isNotEmpty() && $periode->kuotaPenerima() !== null && auth()->user()->hasRole('sekretaris'))
                <form method="POST" action="{{ url('/periode/'.$periode->id.'/tetapkan-otomatis') }}" class="inline">
                    @csrf <button class="btn" type="submit">Tetapkan otomatis</button>
                </form>
            @endif
            @if($peringkat->isNotEmpty() && auth()->user()->hasRole('sekretaris'))
                <form method="POST" action="{{ url('/periode/'.$periode->id.'/kunci') }}" class="inline"
                      data-confirm="Kunci periode ini? Penerima dan anggaran tidak bisa diubah lagi.">
                    @csrf <button class="btn secondary" type="submit">Kunci periode</button>
                </form>
            @endif
        @endif
        </div>
        <div class="toolbar-tools">
        <a class="btn secondary" href="{{ url('/periode/'.$periode->id.'/penerima') }}">Daftar penerima</a>
        <a class="btn secondary" href="{{ url('/periode/'.$periode->id.'/kesesuaian') }}">Laporan kesesuaian</a>
        @if(auth()->user()->hasRole('sekretaris', 'bendahara'))
        <a class="btn secondary" href="{{ url('/periode/'.$periode->id.'/cetak') }}" target="_blank" rel="noopener">Cetak peringkat</a>
        <a class="btn secondary" href="{{ url('/periode/'.$periode->id.'/laporan') }}" target="_blank" rel="noopener">Laporan penyaluran</a>
        <a class="btn secondary" href="{{ url('/periode/'.$periode->id.'/ekspor.csv') }}">Ekspor CSV</a>
        @endif
        </div>
    </div>

    @php
        $kuota = $periode->kuotaPenerima();
        $jumlahDitetapkan = $peringkat->where('ditetapkan', true)->count();
        $jumlahTersalurkan = $peringkat->filter(fn ($x) => $x->tersalurkan())->count();
    @endphp
    <div class="panel" style="margin-bottom:1rem">
        <h2 style="margin-top:0">Zakat dan kuota</h2>
        @if(auth()->user()->hasRole('bendahara') && ! $periode->terkunci())
        <form method="POST" action="{{ url('/periode/'.$periode->id.'/anggaran') }}" class="stack">
            @csrf
            <div class="form-grid">
                <div class="field wide" @if($periode->jenis) hidden @endif>
                    <label for="jenis">Jenis zakat</label>
                    <select id="jenis" name="jenis" required>
                        <option value="">Pilih jenis</option>
                        @foreach(\App\Models\Periode::JENIS as $k => $l)
                            <option value="{{ $k }}" @selected(old('jenis', $periode->jenis) === $k)>{{ $l }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="dana_tersedia">Zakat tersedia ({{ $periode->satuan() }})</label>
                    <input type="number" id="dana_tersedia" name="dana_tersedia" min="0" step="any" value="{{ old('dana_tersedia', $periode->dana_tersedia) }}" required placeholder="Contoh: {{ $periode->beras() ? 150 : 15000000 }}">
                </div>
                <div class="field">
                    <label for="besaran_bantuan">Besaran per orang ({{ $periode->satuan() }})</label>
                    <input type="number" id="besaran_bantuan" name="besaran_bantuan" min="0.1" step="any" value="{{ old('besaran_bantuan', $periode->besaran_bantuan) }}" required placeholder="Contoh: {{ $periode->beras() ? 5 : 500000 }}">
                </div>
            </div>
            <div class="actions"><button class="btn secondary" type="submit">Simpan</button></div>
        </form>
        @endif
        @if($kuota !== null)
            <dl class="angka">
                <div><dt>Zakat tersedia</dt><dd>{{ $periode->format($periode->dana_tersedia) }}</dd></div>
                <div><dt>Per orang</dt><dd>{{ $periode->format($periode->besaran_bantuan) }}</dd></div>
                <div><dt>Kuota</dt><dd>{{ $kuota }} orang</dd></div>
                <div><dt>Ditetapkan</dt><dd>{{ $jumlahDitetapkan }}</dd></div>
                <div><dt>Tersalurkan</dt><dd>{{ $jumlahTersalurkan }}</dd></div>
            </dl>
        @else
            <p class="muted" style="margin:0.5rem 0 0">Zakat tersedia dan besaran per orang belum diisi oleh Bendahara.</p>
        @endif
    </div>

    @if($peringkat->isEmpty())
        <div class="alert warn">
            {{ $adaMustahik ? 'Belum dihitung. Klik "Hitung prioritas".' : 'Belum ada mustahik untuk dinilai. Mustahik mendaftar lewat formulir pendaftaran.' }}
        </div>
    @else
        <h2>Urutan penerima</h2>
        <p class="hint">Skor tertinggi didahulukan. Rumah dan kesehatan memakai skala 1 sampai 5.</p>
        <p class="hint">Peringkat ini hanya saran; keputusan akhir ada pada pengurus.</p>
        <form method="GET" action="{{ url('/periode/'.$periode->id) }}" class="filter">
            <div>
                <label for="lihat">Tampilkan</label>
                <select id="lihat" name="lihat">
                    @foreach(['' => 'Semua', 'penerima' => 'Sudah ditetapkan', 'belum' => 'Belum ditetapkan'] as $v => $l)
                        <option value="{{ $v }}" @selected($lihat === $v)>{{ $l }}</option>
                    @endforeach
                </select>
            </div>
            <button class="btn secondary" type="submit">Terapkan</button>
        </form>
        <div class="table-wrap" tabindex="0">
            <table class="mustahik">
                <thead><tr>
                    <th class="num">No</th><th>Nama</th>
                    <th class="num">Penghasilan</th><th class="num">Tanggungan</th><th class="num">Rumah</th><th class="num">Kesehatan</th>
                    <th class="num">Skor</th><th>Prioritas</th><th>Tindakan</th>
                </tr></thead>
                <tbody>
                @foreach($daftar as $i => $p)
                    <tr>
                        <td class="num">{{ $i + 1 }}</td>
                        <td class="nama">
                            <strong>{{ $p->nama }}</strong>
                                                        @if($kuota !== null && $i < $kuota)<span class="badge sedang">Masuk kuota</span>@endif
                        </td>
                        <td class="num">{{ number_format($p->penghasilan, 0, ',', '.') }}</td>
                        <td class="num">{{ $p->tanggungan }}</td>
                        <td class="num">{{ \App\Models\Mustahik::level($p->skor_tempat_tinggal) }}</td>
                        <td class="num">{{ \App\Models\Mustahik::level($p->skor_kesehatan) }}</td>
                        <td class="num">{{ number_format($p->z, 2, ',', '.') }}</td>
                        <td><span class="badge {{ $p->kategori }}">{{ ucfirst($p->kategori) }}</span></td>
                        <td class="aksi">
                            <div class="cell-actions">
                                <a class="btn secondary" href="{{ url('/penilaian/'.$p->id) }}">Rincian</a>
                                @if(auth()->user()->hasRole('sekretaris') && ! $periode->terkunci())
                                <form method="POST" action="{{ url('/penilaian/'.$p->id.'/tetapkan') }}" class="table-form">
                                    @csrf
                                    <button class="btn {{ $p->ditetapkan ? '' : 'secondary' }}" type="submit">{{ $p->ditetapkan ? '✔ Penerima' : 'Tetapkan' }}</button>
                                </form>
                                @elseif($p->ditetapkan)
                                    <span class="badge rendah">✔ Penerima</span>
                                @endif
                                @if($p->ditetapkan && auth()->user()->hasRole('sekretaris', 'bendahara') && ! ($periode->terkunci() && $p->tersalurkan()))
                                <form method="POST" action="{{ url('/penilaian/'.$p->id.'/salurkan') }}" class="table-form">
                                    @csrf
                                    <button class="btn {{ $p->tersalurkan() ? '' : 'secondary' }}" type="submit">{{ $p->tersalurkan() ? '✔ Tersalurkan' : 'Catat salurkan' }}</button>
                                </form>
                                @elseif($p->tersalurkan())
                                    <span class="badge rendah">✔ Tersalurkan</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        @if($daftar->total())
            @include('_halaman')
        @else
            <p class="muted">Tidak ada data pada pilihan ini.</p>
        @endif
    @endif
@endsection
