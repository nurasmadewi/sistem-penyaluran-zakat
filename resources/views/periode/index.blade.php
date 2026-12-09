@extends('layouts.app')
@section('title', 'Periode')
@section('content')
    <h1>Periode Penilaian</h1>
    <form method="POST" action="{{ url('/periode') }}" class="stack">
        @csrf
        <label for="nama">Buat periode baru (contoh: Ramadan 1447 H)</label>
        <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required maxlength="100">
        <p><button class="btn" type="submit">Buat periode</button></p>
    </form>
    @if($daftar->isEmpty())
        <p class="muted">Belum ada periode.</p>
    @else
        <table>
            <thead><tr><th>Periode</th><th class="num">Jumlah mustahik dinilai</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @foreach($daftar as $p)
                <tr>
                    <td>{{ $p->nama }}</td>
                    <td class="num">{{ $p->penilaians_count }}</td>
                    <td>{{ $p->terkunci() ? 'Dikunci' : 'Terbuka' }}</td>
                    <td><a href="{{ url('/periode/'.$p->id) }}">Buka</a></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif
@endsection
