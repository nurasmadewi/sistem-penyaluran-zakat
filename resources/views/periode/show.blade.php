@extends('layouts.app')
@section('title', $periode->nama)
@section('content')
    <h1>Peringkat prioritas: {{ $periode->nama }}</h1>
    <p class="muted">Peringkat ini hanya saran; keputusan akhir ada pada pengurus.</p>
    <p class="hint">Data penerima yang sudah ditetapkan tidak berubah saat dihitung ulang.</p>
    <div class="toolbar">
        <div class="toolbar-main">
        @if($periode->terkunci())
            <span class="badge">Periode dikunci {{ $periode->dikunci_at->format('d/m/Y H:i') }}</span>
        @else
            @if(auth()->user()->hasRole('bidang_sosial'))
            <form method="POST" action="{{ url('/periode/'.$periode->id.'/hitung') }}" class="inline">
                @csrf <button class="btn" type="submit">Hitung prioritas</button>
            </form>
            @endif
            @if($peringkat->isNotEmpty() && auth()->user()->hasRole('sekretaris', 'ketua'))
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
        @if(auth()->user()->hasRole('sekretaris', 'ketua'))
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
        <h2 style="margin-top:0">Dana zakat &amp; kuota penerima</h2>
        @if(auth()->user()->hasRole('bendahara') && ! $periode->terkunci())
        <form method="POST" action="{{ url('/periode/'.$periode->id.'/anggaran') }}" class="stack">
            @csrf
            <div class="form-grid">
                <div class="field">
                    <label for="dana_tersedia">Dana zakat tersedia (Rp)</label>
                    <input type="number" id="dana_tersedia" name="dana_tersedia" min="0" value="{{ old('dana_tersedia', $periode->dana_tersedia) }}" required placeholder="Contoh: 15000000">
                </div>
                <div class="field">
                    <label for="besaran_bantuan">Besaran bantuan per penerima (Rp)</label>
                    <input type="number" id="besaran_bantuan" name="besaran_bantuan" min="1" value="{{ old('besaran_bantuan', $periode->besaran_bantuan) }}" required placeholder="Contoh: 500000">
                </div>
            </div>
            <div class="actions"><button class="btn secondary" type="submit">Simpan anggaran</button></div>
        </form>
        @endif
        @if($kuota !== null)
            <p style="margin:0.75rem 0 0">
                Dana tersedia: <strong>Rp{{ number_format($periode->dana_tersedia, 0, ',', '.') }}</strong> ·
                Besaran/penerima: <strong>Rp{{ number_format($periode->besaran_bantuan, 0, ',', '.') }}</strong> ·
                Kuota penerima: <strong>{{ $kuota }} orang</strong> ·
                Ditetapkan: <strong>{{ $jumlahDitetapkan }}</strong> ·
                Tersalurkan: <strong>{{ $jumlahTersalurkan }}</strong>
            </p>
        @else
            <p class="muted" style="margin:0.5rem 0 0">Dana zakat tersedia dan besaran bantuan belum diisi oleh Bendahara.</p>
        @endif
    </div>

    @if($peringkat->isEmpty())
        <div class="alert warn">
            {{ $adaMustahik ? 'Belum dihitung. Klik "Hitung prioritas".' : 'Belum ada mustahik untuk dinilai. Tambahkan data di menu Mustahik.' }}
        </div>
    @else
        <p class="hint">Penghasilan dalam Rupiah per bulan. Rumah &amp; Kesehatan = skor kondisi (0 sampai 100). Skor = skor prioritas (makin tinggi, makin didahulukan).</p>
        <div class="table-wrap" tabindex="0">
            <table>
                <thead><tr>
                    <th class="num">No</th><th>Nama</th>
                    <th class="num">Penghasilan</th><th class="num">Tanggungan</th><th class="num">Rumah</th><th class="num">Kesehatan</th>
                    <th class="num">Skor</th><th>Kategori</th><th>Tindakan</th>
                </tr></thead>
                <tbody>
                @foreach($peringkat as $i => $p)
                    <tr>
                        <td class="num">{{ $i + 1 }}</td>
                        <td class="nama">
                            <strong>{{ $p->nama }}</strong>
                            @if($kuota !== null && $i < $kuota)<span class="badge sedang">Masuk kuota</span>@endif
                            @if($p->alamat)<small>{{ $p->alamat }}</small>@endif
                        </td>
                        <td class="num">{{ number_format($p->penghasilan, 0, ',', '.') }}</td>
                        <td class="num">{{ $p->tanggungan }}</td>
                        <td class="num">{{ $p->skor_tempat_tinggal }}</td>
                        <td class="num">{{ $p->skor_kesehatan }}</td>
                        <td class="num">{{ number_format($p->z, 2, ',', '.') }}</td>
                        <td><span class="badge {{ $p->kategori }}">{{ ucfirst($p->kategori) }}</span></td>
                        <td class="aksi">
                            <div class="cell-actions">
                                <a class="btn secondary" href="{{ url('/penilaian/'.$p->id) }}">Rincian</a>
                                @if(auth()->user()->hasRole('ketua') && ! $periode->terkunci())
                                <form method="POST" action="{{ url('/penilaian/'.$p->id.'/tetapkan') }}" class="table-form">
                                    @csrf
                                    <button class="btn {{ $p->ditetapkan ? '' : 'secondary' }}" type="submit">{{ $p->ditetapkan ? '✔ Penerima' : 'Tetapkan' }}</button>
                                </form>
                                @elseif($p->ditetapkan)
                                    <span class="badge rendah">✔ Penerima</span>
                                @endif
                                @if($p->ditetapkan && auth()->user()->hasRole('bidang_sosial') && ! ($periode->terkunci() && $p->tersalurkan()))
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
    @endif
@endsection
