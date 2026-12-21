@extends('layouts.app')
@section('title', 'Laporan')
@section('content')
    @php $daftar = \App\Models\Periode::latest('id')->get(); @endphp
    <h1>Laporan</h1>
    <p class="muted">Cetak atau unduh hasil penyaluran tiap periode.</p>
    @if($daftar->isEmpty())
        <div class="alert warn">Belum ada periode.</div>
    @else
        <div class="table-wrap" tabindex="0"><table>
            <thead><tr><th class="num">No</th><th>Periode</th><th>Jenis zakat</th><th>Laporan</th></tr></thead>
            <tbody>
            @foreach($daftar as $p)
                <tr>
                    <td class="num">{{ $loop->iteration }}</td>
                    <td><strong>{{ $p->nama }}</strong></td>
                    <td>{{ $p->jenisLabel() }}</td>
                    <td><div class="cell-actions">
                        <a class="btn secondary" href="{{ url('/periode/'.$p->id.'/laporan') }}" target="_blank" rel="noopener">Laporan penyaluran</a>
                        <a class="btn secondary" href="{{ url('/periode/'.$p->id.'/penerima') }}">Daftar penerima</a>
                        <a class="btn secondary" href="{{ url('/periode/'.$p->id.'/ekspor.csv') }}">Unduh CSV</a>
                    </div></td>
                </tr>
            @endforeach
            </tbody>
        </table></div>
    @endif
@endsection
