<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Peringkat {{ $periode->nama }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<main class="container">
    <p class="actions no-print">
        <button class="btn" onclick="window.print()">Cetak</button>
        <a class="btn secondary" href="{{ url('/periode/'.$periode->id) }}">Kembali</a>
    </p>
    <h1>Peringkat Prioritas Penyaluran Zakat</h1>
    <p>Masjid Al Muhajirin Cibubur · Periode: <strong>{{ $periode->nama }}</strong> · Dicetak {{ now()->format('d/m/Y') }}</p>
    <p class="muted">Peringkat ini hanya saran; keputusan akhir ada pada pengurus.</p>
    @if($peringkat->isEmpty())
        <p>Belum ada penilaian pada periode ini.</p>
    @else
        <table>
            <thead><tr>
                <th class="num">No</th><th>Nama</th><th>Alamat</th><th class="num">Penghasilan (Rp)</th>
                <th class="num">Tanggungan</th><th class="num">Tempat tinggal</th><th class="num">Skor</th><th>Kategori</th><th>Penerima</th>
            </tr></thead>
            <tbody>
            @foreach($peringkat as $i => $p)
                <tr>
                    <td class="num">{{ $i + 1 }}</td><td>{{ $p->nama }}</td><td>{{ $p->alamat }}</td>
                    <td class="num">{{ number_format($p->penghasilan, 0, ',', '.') }}</td>
                    <td class="num">{{ $p->tanggungan }}</td><td class="num">{{ $p->skor_tempat_tinggal }}</td>
                    <td class="num">{{ number_format($p->z, 2, ',', '.') }}</td>
                    <td>{{ ucfirst($p->kategori) }}</td><td>{{ $p->ditetapkan ? 'Ya' : '' }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif
</main>
</body>
</html>
