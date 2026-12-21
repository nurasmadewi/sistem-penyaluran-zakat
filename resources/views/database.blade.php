@extends('layouts.app')
@section('title', 'Database')
@section('content')
    <div class="judul-tabel">
        <div>
            <h1>Database</h1>
            <p>Isi tabel apa adanya, hanya untuk dilihat. Kata sandi dan isi berkas disembunyikan.</p>
        </div>
        <form method="GET" action="{{ url('/database') }}">
            <select name="tabel" aria-label="Tabel" data-kirim>
                @foreach($tabel as $nama => $jumlah)
                    <option value="{{ $nama }}" @selected($nama === $pilih)>{{ $nama }} ({{ $jumlah }})</option>
                @endforeach
            </select>
        </form>
    </div>
    <div class="table-wrap" tabindex="0">
        <table class="mentah">
            <thead><tr>@foreach($kolom as $k)<th>{{ $k }}</th>@endforeach</tr></thead>
            <tbody>
            @forelse($daftar as $baris)
                <tr>
                    @foreach($kolom as $k)
                        @php $v = $baris->$k; @endphp
                        <td>
                            @if($v === null) <span class="muted">null</span>
                            @elseif(in_array($k, $rahasia, true) || ($pilih === 'berkas' && $k === 'isi')) <span class="muted">disembunyikan</span>
                            @else {{ \Illuminate\Support\Str::limit((string) $v, 80) }}
                            @endif
                        </td>
                    @endforeach
                </tr>
            @empty
                <tr><td colspan="{{ count($kolom) }}">Tabel masih kosong.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($daftar->total())
        @include('_halaman')
    @endif
@endsection
