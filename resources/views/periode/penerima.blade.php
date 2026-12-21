@extends('layouts.app')
@section('title', 'Daftar penerima '.$periode->nama)
@section('content')
    <h1>Daftar penerima: {{ $periode->nama }}</h1>
    <p class="muted">{{ $periode->jenisLabel() }}.</p>
    <div class="actions"><a class="btn secondary" href="{{ url('/periode/'.$periode->id) }}">Kembali ke peringkat</a></div>
    @include('periode._panduan', ['judul' => 'Isi halaman ini', 'butir' => [
        ['Daftar penerima', 'Mustahik yang sudah ditetapkan pada periode ini.'],
        ['Siapkan zakat', 'Fitrah berupa beras diantar ke alamat. Maal berupa uang lewat rekening atau tunai.'],
        ['Pantau penyaluran', 'Kolom "Penyaluran" menunjukkan siapa yang sudah menerima.'],
    ]])
    @if($penerima->isEmpty())
        <div class="alert warn">Belum ada penerima. Sekretaris menetapkan penerima di halaman peringkat.</div>
    @else
        <p class="muted">{{ $penerima->count() }} penerima.
            @if($periode->besaran_bantuan) Besaran per orang {{ $periode->format($periode->besaran_bantuan) }}. @endif</p>
        <div class="table-wrap" tabindex="0"><table>
            <thead><tr><th class="num">No</th><th>Nama</th><th>Tujuan penyaluran</th><th>Golongan</th><th>Penyaluran</th></tr></thead>
            <tbody>
            @foreach($penerima as $i => $p)
                <tr>
                    <td class="num">{{ $i + 1 }}</td>
                    <td><strong>{{ $p->nama }}</strong></td>
                    <td>{{ $p->tujuan($periode) }}</td>
                    <td>{{ ucfirst((string) $p->golongan) }}</td>
                    <td>{{ $p->tersalurkan() ? 'Disalurkan '.$p->tersalurkan_at->format('d/m/Y') : 'Belum' }}</td>
                </tr>
            @endforeach
            </tbody>
        </table></div>
    @endif
@endsection
