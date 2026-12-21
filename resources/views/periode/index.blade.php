@extends('layouts.app')
@section('title', 'Periode')
@section('content')
    <h1>Periode penilaian</h1>
    <p class="muted">Satu periode adalah satu kali penilaian, misalnya satu bulan Ramadan.</p>
    @include('periode._panduan', ['judul' => 'Cara memakai halaman ini', 'butir' => [
        ['Buat periode', 'Sekretaris memberi nama dan memilih jenis zakat: fitrah (beras) atau maal (uang).'],
        ['Buka periode', 'Tekan "Buka" pada tabel untuk melihat peringkat.'],
        ['Isi dan hitung', 'Bendahara mengisi zakat yang tersedia, lalu Sekretaris menghitung prioritas.'],
        ['Tetapkan dan salurkan', 'Sekretaris menetapkan penerima, lalu penyaluran dicatat.'],
    ]])
    @if(auth()->user()->hasRole('sekretaris'))
    <div class="panel">
        <form method="POST" action="{{ url('/periode') }}" class="stack">
            @csrf
            <label for="jenis" style="margin-top:0">Jenis zakat</label>
            <select id="jenis" name="jenis" required>
                <option value="">Pilih jenis</option>
                @foreach(\App\Models\Periode::JENIS as $k => $l)
                    <option value="{{ $k }}" @selected(old('jenis') === $k)>{{ $l }}</option>
                @endforeach
            </select>
            <p class="hint">Fitrah dan maal dibuat sebagai periode terpisah, masing-masing dengan dana sendiri.</p>
            <label for="nama">Nama periode baru</label>
            <div class="inline-form">
                <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required maxlength="100" placeholder="Contoh: Ramadan 1447 H" aria-describedby="nama-bantu">
                <button class="btn" type="submit">Buat periode</button>
            </div>
            <p class="hint" id="nama-bantu">Isi dengan waktu penyaluran agar mudah dicari, maksimal 100 huruf.</p>
        </form>
    </div>
    @endif

    <h2>Daftar periode</h2>
    @if($daftar->isEmpty())
        <div class="alert warn">Belum ada periode. {{ auth()->user()->hasRole('sekretaris') ? 'Buat periode pertama di atas.' : 'Sekretaris perlu membuat periode pertama.' }}</div>
    @else
        <div class="table-wrap" tabindex="0">
            <table>
                <thead><tr>
                    <th class="num">No</th><th>Periode</th><th>Jenis zakat</th><th class="num">Dinilai</th><th class="num">Penerima / kuota</th>
                    <th class="num">Zakat tersedia</th><th class="num">Disalurkan</th><th class="num">Sisa</th><th>Status</th><th class="aksi-col">Tindakan</th>
                </tr></thead>
                <tbody>
                @foreach($daftar as $p)
                    <tr>
                        <td class="num">{{ $loop->iteration }}</td>
                        <td><strong>{{ $p->nama }}</strong><small>Dibuat {{ $p->created_at->format('d/m/Y') }}</small></td>
                        <td><span class="badge {{ $p->jenis === 'maal' ? 'sedang' : ($p->jenis ? 'rendah' : '') }}">{{ $p->jenisLabel() }}</span></td>
                        <td class="num">{{ $p->penilaians_count }}</td>
                        <td class="num">{{ $p->penerima_count }} / {{ $p->kuotaPenerima() ?? '-' }}</td>
                        <td class="num">{{ $p->format($p->dana_tersedia) }}</td>
                        <td class="num">{{ $p->format($p->disalurkan ?? 0) }}</td>
                        <td class="num">{{ $p->format($p->dana_tersedia === null ? null : $p->dana_tersedia - $p->disalurkan) }}</td>
                        <td><span class="badge {{ $p->terkunci() ? '' : 'rendah' }}">{{ $p->terkunci() ? 'Dikunci' : 'Terbuka' }}</span></td>
                        <td class="aksi-col"><a class="btn secondary" href="{{ url('/periode/'.$p->id) }}">Buka</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <h2>Beda zakat fitrah dan zakat maal</h2>
        <div class="table-wrap" tabindex="0">
            <table>
                <thead><tr><th>Hal</th><th>Zakat fitrah</th><th>Zakat maal</th></tr></thead>
                <tbody>
                    <tr><td><strong>Waktu</strong></td><td>Ramadan, sebelum salat Idulfitri</td><td>Kapan saja sesuai jadwal pengurus</td></tr>
                    <tr><td><strong>Dicatat sebagai</strong></td><td>Satu periode tiap Ramadan</td><td>Periode tersendiri tiap kali dibagikan</td></tr>
                    <tr><td><strong>Bentuk</strong></td><td>Beras (kg), diantar ke alamat</td><td>Uang, lewat rekening atau tunai</td></tr>
                    <tr><td><strong>Cara menilai</strong></td><td colspan="2">Sama: penghasilan, tanggungan, tempat tinggal, dan kesehatan</td></tr>
                </tbody>
            </table>
        </div>
    @endif
@endsection
