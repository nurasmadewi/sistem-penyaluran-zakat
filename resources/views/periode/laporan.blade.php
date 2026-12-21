<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan penyaluran {{ $periode->nama }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="cetak">
@php
    $rp = fn ($x) => 'Rp'.number_format((int) $x, 0, ',', '.');
    $besaran = (int) $periode->besaran_bantuan;
    $tersalur = $penerima->sum('jumlah_disalurkan');
@endphp
<main class="container">
    <p class="actions no-print">
        <button class="btn" type="button" id="tombol-cetak">Cetak</button>
        <a class="btn secondary" href="{{ url('/periode/'.$periode->id) }}">Kembali</a>
    </p>
    <h1>Laporan Penyaluran Zakat</h1>
    <p>Masjid Al Muhajirin Cibubur. Periode <strong>{{ $periode->nama }}</strong>. Dicetak {{ now()->format('d/m/Y') }}.</p>
    <p>Jenis zakat: {{ $periode->jenisLabel() }}.</p>
    <div class="table-wrap"><table>
        <thead><tr><th class="num">No</th><th>Nama</th><th>Alamat</th><th class="num">Besaran</th><th>Tanggal salur</th><th>Tanda tangan</th></tr></thead>
        <tbody>
        @forelse($penerima as $i => $p)
            <tr>
                <td class="num">{{ $i + 1 }}</td><td>{{ $p->nama }}</td><td>{{ $p->alamat }}</td>
                <td class="num">{{ $p->tersalurkan() ? $rp($p->jumlah_disalurkan) : ($besaran ? $rp($besaran) : '-') }}</td>
                <td>{{ $p->tersalurkan() ? $p->tersalurkan_at->format('d/m/Y') : 'Belum' }}</td>
                <td class="ttd"></td>
            </tr>
        @empty
            <tr><td colspan="6">Belum ada penerima yang ditetapkan.</td></tr>
        @endforelse
        </tbody>
    </table></div>
    <p>
        Dana tersedia: <strong>{{ $rp($periode->dana_tersedia) }}</strong><br>
        Total tersalurkan: <strong>{{ $rp($tersalur) }}</strong><br>
        Sisa dana: <strong>{{ $rp((int) $periode->dana_tersedia - $tersalur) }}</strong>
    </p>
    <div class="tanda-tangan">
        <p>Ketua<br><br><br><br>(..............................)</p>
        <p>Sekretaris<br><br><br><br>(..............................)</p>
        <p>Bendahara<br><br><br><br>(..............................)</p>
    </div>
</main>
<script>document.getElementById('tombol-cetak').addEventListener('click',function(){window.print();});</script>
</body>
</html>
