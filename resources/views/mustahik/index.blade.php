@extends('layouts.app')
@section('title', 'Mustahik')
@section('content')
    <h1>Data Mustahik</h1>
    <form method="GET" action="{{ url('/mustahik') }}" class="actions">
        <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama atau alamat" style="max-width:300px">
        <button class="btn secondary" type="submit">Cari</button>
        <a class="btn" href="{{ url('/mustahik/create') }}">Tambah mustahik</a>
    </form>
    @if($daftar->isEmpty())
        <p class="muted">{{ $q !== '' ? 'Tidak ada data yang cocok dengan pencarian.' : 'Belum ada data mustahik. Klik "Tambah mustahik" untuk mulai.' }}</p>
    @else
        <table>
            <thead><tr>
                <th>Nama</th><th>Alamat</th><th>Golongan</th>
                <th class="num">Penghasilan (Rp/bln)</th><th class="num">Tanggungan</th><th class="num">Skor tempat tinggal</th><th></th>
            </tr></thead>
            <tbody>
            @foreach($daftar as $m)
                <tr>
                    <td>{{ $m->nama }}</td>
                    <td>{{ $m->alamat }}</td>
                    <td>{{ ucfirst($m->golongan) }}</td>
                    <td class="num">{{ number_format($m->penghasilan, 0, ',', '.') }}</td>
                    <td class="num">{{ $m->tanggungan }}</td>
                    <td class="num">{{ $m->skor_tempat_tinggal }}</td>
                    <td class="no-print">
                        <a href="{{ url('/mustahik/'.$m->id.'/edit') }}">Ubah</a>
                        <form method="POST" action="{{ url('/mustahik/'.$m->id) }}" class="inline"
                              onsubmit="return confirm('Hapus data {{ addslashes($m->nama) }}?')">
                            @csrf @method('DELETE')
                            <button class="link" type="submit" style="color:#b91c1c;background:none;border:0;cursor:pointer">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
        <p class="muted">{{ $daftar->count() }} mustahik.</p>
    @endif
@endsection
