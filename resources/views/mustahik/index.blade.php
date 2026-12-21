@extends('layouts.app')
@section('title', 'Mustahik')
@section('content')
    <h1>Data mustahik</h1>
    <p class="muted">Mustahik adalah orang yang berhak menerima zakat.</p>
    <form method="GET" action="{{ url('/mustahik') }}" class="actions">
        <label for="q" class="muted" style="margin:0">Cari:</label>
        <input type="text" id="q" name="q" value="{{ $q }}" placeholder="Nama atau alamat" style="max-width:20rem">
        <button class="btn secondary" type="submit">Cari</button>
        <a class="btn" href="{{ url('/mustahik/create') }}">Tambah mustahik</a>
    </form>
    @if($daftar->isEmpty())
        <div class="alert warn">{{ $q !== '' ? 'Tidak ada data yang cocok dengan pencarian.' : 'Belum ada data mustahik. Klik "Tambah mustahik" untuk mulai.' }}</div>
    @else
        <div class="table-wrap" tabindex="0">
            <table>
                <thead><tr>
                    <th class="num">No</th><th>Nama</th><th>Golongan</th>
                    <th class="num">Penghasilan (Rp/bulan)</th><th class="num">Tanggungan</th><th class="num">Skor rumah</th><th class="num">Kesehatan</th><th>Tindakan</th>
                </tr></thead>
                <tbody>
                @foreach($daftar as $m)
                    <tr>
                        <td class="num">{{ $loop->iteration }}</td>
                        <td class="nama"><strong>{{ $m->nama }}</strong>@if($m->alamat)<small>{{ $m->alamat }}</small>@endif
                            @if($m->kurang())<span class="badge sedang">Belum lengkap: {{ implode(', ', $m->kurang()) }}</span>@endif</td>
                        <td>{{ ucfirst($m->golongan) }}</td>
                        <td class="num">{{ number_format($m->penghasilan, 0, ',', '.') }}</td>
                        <td class="num">{{ $m->tanggungan }}</td>
                        <td class="num">{{ $m->skor_tempat_tinggal }}</td>
                        <td class="num">{{ $m->skor_kesehatan }}</td>
                        <td class="aksi">
                            <div class="cell-actions">
                                <a class="btn secondary" href="{{ url('/mustahik/'.$m->id.'/edit') }}">Ubah</a>
                                <form method="POST" action="{{ url('/mustahik/'.$m->id) }}" class="table-form" data-confirm="Hapus data {{ $m->nama }}?">
                                    @csrf @method('DELETE')
                                    <button class="btn danger" type="submit">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <p class="muted" style="margin-top:1rem">Jumlah: {{ $daftar->count() }} mustahik.</p>
    @endif
@endsection
