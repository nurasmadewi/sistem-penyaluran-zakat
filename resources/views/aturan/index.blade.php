@extends('layouts.app')
@section('title', 'Aturan Fuzzy')
@section('content')
    @php $contoh = collect($aturan)->first(); $kodeContoh = collect($aturan)->keys()->first(); @endphp
    <h1>Aturan fuzzy</h1>
    <p class="muted">Aturan "jika, maka" yang dipakai sistem untuk menentukan prioritas.</p>

    <section class="card">
        <p style="margin:0"><strong>R</strong> artinya <em>rule</em> (aturan). {{ $kodeContoh }} adalah aturan nomor 1, dan seterusnya sampai R{{ count($aturan) }}.
        Jumlahnya {{ count($aturan) }} karena 4 kriteria masing-masing punya 3 tingkat (3 &times; 3 &times; 3 &times; 3).</p>
        <p style="margin:.75rem 0 0">Contoh {{ $kodeContoh }}: <strong>jika</strong> penghasilan {{ $contoh['penghasilan'] }}, tanggungan {{ $contoh['tanggungan'] }}, tempat tinggal {{ $contoh['tempat_tinggal'] }}, dan kesehatan {{ $contoh['kesehatan'] }}, <strong>maka</strong> prioritasnya {{ $contoh['prioritas'] }}.</p>
    </section>

    <form method="POST" action="{{ url('/aturan') }}">
        @csrf
        @foreach(collect($aturan)->groupBy('penghasilan', true) as $tingkat => $grup)
            <details class="kelompok" @if($loop->first) open @endif>
                <summary>Penghasilan {{ $tingkat }} <small>{{ $grup->keys()->first() }} sampai {{ $grup->keys()->last() }}</small></summary>
                <div class="table-wrap" tabindex="0">
                    <table>
                        <thead><tr>
                            <th>Aturan</th><th>Jika penghasilan</th><th>dan tanggungan</th><th>dan tempat tinggal</th><th>dan kesehatan</th><th>maka prioritas</th>
                        </tr></thead>
                        <tbody>
                        @foreach($grup as $kode => $r)
                            <tr>
                                <td><strong>{{ $kode }}</strong></td>
                                <td>{{ ucfirst($r['penghasilan']) }}</td>
                                <td>{{ ucfirst($r['tanggungan']) }}</td>
                                <td>{{ ucfirst($r['tempat_tinggal']) }}</td>
                                <td>{{ ucfirst($r['kesehatan']) }}</td>
                                <td>
                                    <select name="prioritas[{{ $kode }}]" aria-label="Prioritas {{ $kode }}">
                                        @foreach(['rendah' => 'Rendah', 'sedang' => 'Sedang', 'tinggi' => 'Tinggi'] as $v => $l)
                                            <option value="{{ $v }}" @selected($r['prioritas'] === $v)>{{ $l }}</option>
                                        @endforeach
                                    </select>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </details>
        @endforeach
        <div class="actions ujung"><button class="btn" type="submit">Simpan aturan</button><button class="btn secondary" type="submit" form="ulang">Kembalikan ke nilai proposal</button></div>
    </form>
    <form id="ulang" method="POST" action="{{ url('/aturan/reset') }}" data-confirm="Kembalikan seluruh aturan ke pengaturan awal proposal?">
        @csrf
    </form>
@endsection
