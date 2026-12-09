@extends('layouts.app')
@section('title', $periode->nama)
@section('content')
    <h1>Peringkat prioritas: {{ $periode->nama }}</h1>
    <p class="muted">Peringkat ini hanya saran; keputusan akhir ada pada pengurus.</p>
    <div class="toolbar">
        <div class="toolbar-main">
        @if($periode->terkunci())
            <span class="badge">Periode dikunci {{ $periode->dikunci_at->format('d/m/Y H:i') }}</span>
        @else
            <form method="POST" action="{{ url('/periode/'.$periode->id.'/hitung') }}" class="inline">
                @csrf <button class="btn" type="submit">Hitung prioritas</button>
            </form>
            @if($peringkat->isNotEmpty())
                <form method="POST" action="{{ url('/periode/'.$periode->id.'/kunci') }}" class="inline"
                      data-confirm="Kunci periode ini? Hasil tidak bisa dihitung ulang.">
                    @csrf <button class="btn secondary" type="submit">Kunci periode</button>
                </form>
            @endif
        @endif
        </div>
        <div class="toolbar-tools">
        <a class="btn secondary" href="{{ url('/periode/'.$periode->id.'/kesesuaian') }}">Laporan kesesuaian</a>
        <a class="btn secondary" href="{{ url('/periode/'.$periode->id.'/cetak') }}" target="_blank" rel="noopener">Cetak</a>
        <a class="btn secondary" href="{{ url('/periode/'.$periode->id.'/ekspor.csv') }}">Ekspor CSV</a>
        </div>
    </div>

    @if($peringkat->isEmpty())
        <div class="alert warn">
            {{ $adaMustahik ? 'Belum dihitung. Klik "Hitung prioritas".' : 'Belum ada mustahik untuk dinilai. Tambahkan data di menu Mustahik.' }}
        </div>
    @else
        <p class="hint">Penghasilan dalam Rupiah per bulan. Rumah = skor kondisi tempat tinggal (0 sampai 100). Skor = skor prioritas (makin tinggi, makin didahulukan).</p>
        <div class="table-wrap" tabindex="0">
            <table>
                <thead><tr>
                    <th class="num">No</th><th>Nama</th>
                    <th class="num">Penghasilan</th><th class="num">Tanggungan</th><th class="num">Rumah</th>
                    <th class="num">Skor</th><th>Kategori</th><th>Tindakan</th>
                </tr></thead>
                <tbody>
                @foreach($peringkat as $i => $p)
                    <tr>
                        <td class="num">{{ $i + 1 }}</td>
                        <td class="nama"><strong>{{ $p->nama }}</strong>@if($p->alamat)<small>{{ $p->alamat }}</small>@endif</td>
                        <td class="num">{{ number_format($p->penghasilan, 0, ',', '.') }}</td>
                        <td class="num">{{ $p->tanggungan }}</td>
                        <td class="num">{{ $p->skor_tempat_tinggal }}</td>
                        <td class="num">{{ number_format($p->z, 2, ',', '.') }}</td>
                        <td><span class="badge {{ $p->kategori }}">{{ ucfirst($p->kategori) }}</span></td>
                        <td class="aksi">
                            <div class="cell-actions">
                                <a class="btn secondary" href="{{ url('/penilaian/'.$p->id) }}">Rincian</a>
                                <form method="POST" action="{{ url('/penilaian/'.$p->id.'/tetapkan') }}" class="table-form">
                                    @csrf
                                    <button class="btn {{ $p->ditetapkan ? '' : 'secondary' }}" type="submit">{{ $p->ditetapkan ? '✔ Penerima' : 'Tetapkan' }}</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
