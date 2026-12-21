@extends('layouts.app')
@section('title', 'Daftar penerima '.$periode->nama)
@section('content')
    <h1>Daftar penerima: {{ $periode->nama }}</h1>
    <p class="muted">{{ config('zakat.cakupan') }}.</p>
    <div class="actions"><a class="btn secondary" href="{{ url('/periode/'.$periode->id) }}">Kembali ke peringkat</a></div>
    @include('periode._panduan', ['judul' => 'Isi halaman ini', 'butir' => [
        ['Daftar penerima', 'Mustahik yang sudah ditetapkan Ketua pada periode ini.'],
        ['Siapkan zakat', 'Bendahara menyiapkan dana atau paket sesuai jumlah penerima.'],
        ['Pantau penyaluran', 'Kolom "Penyaluran" menunjukkan siapa yang sudah menerima.'],
    ]])
    @if($penerima->isEmpty())
        <div class="alert warn">Belum ada penerima. Ketua menetapkan penerima di halaman peringkat.</div>
    @else
        <p class="muted">{{ $penerima->count() }} penerima.
            @if($periode->besaran_bantuan) Besaran per penerima Rp{{ number_format($periode->besaran_bantuan, 0, ',', '.') }}. @endif</p>
        <div class="table-wrap" tabindex="0"><table>
            <thead><tr><th class="num">No</th><th>Nama</th><th>Alamat</th><th>Golongan</th><th>Penyaluran</th></tr></thead>
            <tbody>
            @foreach($penerima as $i => $p)
                <tr>
                    <td class="num">{{ $i + 1 }}</td>
                    <td><strong>{{ $p->nama }}</strong></td>
                    <td>{{ $p->alamat }}</td>
                    <td>{{ ucfirst((string) $p->golongan) }}</td>
                    <td>{{ $p->tersalurkan() ? 'Disalurkan '.$p->tersalurkan_at->format('d/m/Y') : 'Belum' }}</td>
                </tr>
            @endforeach
            </tbody>
        </table></div>
    @endif
@endsection
