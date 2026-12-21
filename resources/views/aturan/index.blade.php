@extends('layouts.app')
@section('title', 'Basis Aturan Fuzzy')
@section('content')
    <h1>Basis aturan Fuzzy Mamdani (81 aturan)</h1>
    <p class="muted">Sesuai Tabel 3.7 proposal. Perubahan berlaku untuk perhitungan prioritas berikutnya.</p>

    <div class="actions">
        <form method="POST" action="{{ url('/aturan/reset') }}" class="inline" data-confirm="Kembalikan seluruh 81 aturan ke pengaturan awal proposal?">
            @csrf
            <button class="btn secondary" type="submit">Reset ke default proposal</button>
        </form>
    </div>

    <form method="POST" action="{{ url('/aturan') }}" class="stack">
        @csrf
        <div class="table-wrap" tabindex="0">
            <table>
                <thead><tr>
                    <th>Kode</th><th>Penghasilan</th><th>Tanggungan</th><th>Tempat tinggal</th><th>Kesehatan</th><th>Prioritas</th>
                </tr></thead>
                <tbody>
                @foreach($aturan as $kode => $r)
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
        <div class="actions"><button class="btn" type="submit">Simpan perubahan aturan</button></div>
    </form>
@endsection
