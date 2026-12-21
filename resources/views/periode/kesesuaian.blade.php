@extends('layouts.app')
@section('title', 'Kesesuaian '.$periode->nama)
@section('content')
    <p class="kembali"><a class="btn secondary" href="{{ url('/laporan?periode='.$periode->id) }}">&larr; Kembali</a></p>
    <h1>Laporan kesesuaian</h1>
    <p class="muted">{{ $periode->nama }}. Membandingkan hasil sistem dengan penilaian pengurus (1-2 rendah, 3 sedang, 4-5 tinggi).</p>
    @if($laporan['total'] === 0)
        <div class="alert warn">Belum ada data uji. Isi "Tingkat prioritas menurut pengurus" saat verifikasi, lalu hitung periode ini.</div>
    @else
        <dl class="angka">
            <div><dt>Sesuai / data uji</dt><dd>{{ $laporan['sesuai'] }} / {{ $laporan['total'] }}</dd></div>
            <div><dt>Akurasi</dt><dd>{{ number_format($laporan['akurasi'], 2, ',', '.') }}%</dd></div>
        </dl>
        <div class="table-wrap" tabindex="0">
            <table>
                <thead><tr><th class="num">No</th><th>Nama</th><th class="num">Skor</th><th>Hasil sistem</th><th>Penilaian pengurus</th><th>Keterangan</th></tr></thead>
                <tbody>
                @foreach($laporan['baris'] as $b)
                    <tr>
                        <td class="num">{{ $loop->iteration }}</td>
                        <td><strong>{{ $b->nama }}</strong></td>
                        <td class="num">{{ number_format($b->z, 2, ',', '.') }}</td>
                        <td>{{ ucfirst($b->kategori) }}</td>
                        <td>{{ is_numeric($b->penilaian_pengurus) ? $b->penilaian_pengurus.'. '.(\App\Models\Mustahik::PRIORITAS[$b->penilaian_pengurus] ?? '') : ucfirst($b->penilaian_pengurus) }}</td>
                        <td><span class="badge {{ $b->sesuai ? 'rendah' : 'tinggi' }}">{{ $b->sesuai ? 'Sesuai' : 'Tidak sesuai' }}</span></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
