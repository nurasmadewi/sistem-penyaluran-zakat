@extends('layouts.app')
@section('title', 'Daftar penerima '.$periode->nama)
@section('content')
    <p class="kembali"><a class="btn secondary" href="{{ url('/laporan?periode='.$periode->id) }}">&larr; Kembali</a></p>
    <h1>Daftar penerima</h1>
    <p class="muted">{{ $periode->nama }}, {{ $periode->jenisLabel() }}. {{ $periode->beras() ? 'Beras diantar ke alamat.' : 'Uang lewat rekening, e-wallet, atau tunai.' }}</p>
    @if($penerima->isEmpty())
        <div class="alert warn">Belum ada penerima yang ditetapkan.</div>
    @else
        <dl class="angka">
            <div><dt>Penerima</dt><dd>{{ $penerima->count() }} orang</dd></div>
            <div><dt>Per orang</dt><dd>{{ $periode->format($periode->besaran_bantuan) }}</dd></div>
            <div><dt>Sudah disalurkan</dt><dd>{{ $penerima->filter->tersalurkan()->count() }} orang</dd></div>
        </dl>
        <div class="table-wrap" tabindex="0"><table>
            <thead><tr><th class="num">No</th><th>Nama</th><th>Tujuan penyaluran</th><th class="num">Diterima</th><th>Status</th></tr></thead>
            <tbody>
            @foreach($penerima as $i => $p)
                <tr>
                    <td class="num">{{ $i + 1 }}</td>
                    <td><strong>{{ $p->nama }}</strong></td>
                    <td>{{ $p->tujuan($periode) }}</td>
                    <td class="num">{{ $periode->format($p->tersalurkan() ? $p->jumlah_disalurkan : $periode->besaran_bantuan) }}</td>
                    <td><span class="badge {{ $p->tersalurkan() ? 'rendah' : 'sedang' }}">{{ $p->tersalurkan() ? 'Disalurkan '.$p->tersalurkan_at->format('d/m/Y') : 'Belum' }}</span></td>
                </tr>
            @endforeach
            </tbody>
        </table></div>
    @endif
@endsection
