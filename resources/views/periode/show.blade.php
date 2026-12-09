@extends('layouts.app')
@section('title', $periode->nama)
@section('content')
    <h1>Peringkat Prioritas: {{ $periode->nama }}</h1>
    <p class="muted">Peringkat ini hanya saran; keputusan akhir ada pada pengurus.</p>
    <div class="actions">
        @if($periode->terkunci())
            <span class="badge">Periode dikunci {{ $periode->dikunci_at->format('d/m/Y H:i') }}</span>
        @else
            <form method="POST" action="{{ url('/periode/'.$periode->id.'/hitung') }}" class="inline">
                @csrf <button class="btn" type="submit">Hitung prioritas</button>
            </form>
            @if($peringkat->isNotEmpty())
                <form method="POST" action="{{ url('/periode/'.$periode->id.'/kunci') }}" class="inline"
                      onsubmit="return confirm('Kunci periode ini? Hasil tidak bisa dihitung ulang.')">
                    @csrf <button class="btn secondary" type="submit">Kunci periode</button>
                </form>
            @endif
        @endif
        <a class="btn secondary" href="{{ url('/periode/'.$periode->id.'/kesesuaian') }}">Laporan kesesuaian</a>
        <a class="btn secondary" href="{{ url('/periode/'.$periode->id.'/cetak') }}" target="_blank">Cetak</a>
        <a class="btn secondary" href="{{ url('/periode/'.$periode->id.'/ekspor.csv') }}">Ekspor CSV</a>
    </div>

    @if($peringkat->isEmpty())
        <p class="muted">
            {{ $adaMustahik ? 'Belum dihitung. Klik "Hitung prioritas".' : 'Belum ada mustahik untuk dinilai. Tambahkan data di menu Mustahik.' }}
        </p>
    @else
        <table>
            <thead><tr>
                <th class="num">No</th><th>Nama</th><th>Alamat</th>
                <th class="num">Penghasilan (Rp)</th><th class="num">Tanggungan</th><th class="num">Tempat tinggal</th>
                <th class="num">Skor prioritas</th><th>Kategori</th><th>Penerima</th><th class="no-print"></th>
            </tr></thead>
            <tbody>
            @foreach($peringkat as $i => $p)
                <tr>
                    <td class="num">{{ $i + 1 }}</td>
                    <td>{{ $p->nama }}</td>
                    <td>{{ $p->alamat }}</td>
                    <td class="num">{{ number_format($p->penghasilan, 0, ',', '.') }}</td>
                    <td class="num">{{ $p->tanggungan }}</td>
                    <td class="num">{{ $p->skor_tempat_tinggal }}</td>
                    <td class="num">{{ number_format($p->z, 2, ',', '.') }}</td>
                    <td><span class="badge {{ $p->kategori }}">{{ ucfirst($p->kategori) }}</span></td>
                    <td>
                        <form method="POST" action="{{ url('/penilaian/'.$p->id.'/tetapkan') }}" class="inline">
                            @csrf <button class="link" type="submit" style="background:none;border:0;cursor:pointer">{{ $p->ditetapkan ? '✔ Ditetapkan' : 'Tetapkan' }}</button>
                        </form>
                    </td>
                    <td class="no-print"><a href="{{ url('/penilaian/'.$p->id) }}">Rincian</a></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif
@endsection
