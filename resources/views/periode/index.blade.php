@extends('layouts.app')
@section('title', 'Periode')
@section('content')
    <h1>Periode penilaian</h1>
    <p class="muted">Satu periode adalah satu kali penilaian, misalnya satu bulan Ramadan.</p>
    <div class="panel">
        <form method="POST" action="{{ url('/periode') }}" class="stack">
            @csrf
            <label for="nama" style="margin-top:0">Nama periode baru</label>
            <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required maxlength="100" placeholder="Contoh: Ramadan 1447 H">
            <div class="actions"><button class="btn" type="submit">Buat periode</button></div>
        </form>
    </div>

    <h2>Daftar periode</h2>
    @if($daftar->isEmpty())
        <div class="alert warn">Belum ada periode. Buat periode pertama di atas.</div>
    @else
        <div class="table-wrap" tabindex="0">
            <table>
                <thead><tr><th>Periode</th><th class="num">Mustahik dinilai</th><th>Status</th><th>Tindakan</th></tr></thead>
                <tbody>
                @foreach($daftar as $p)
                    <tr>
                        <td><strong>{{ $p->nama }}</strong></td>
                        <td class="num">{{ $p->penilaians_count }}</td>
                        <td>{{ $p->terkunci() ? 'Dikunci' : 'Terbuka' }}</td>
                        <td><a class="btn" href="{{ url('/periode/'.$p->id) }}">Buka</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
