@extends('layouts.app')
@section('title', 'Mustahik')
@section('content')
    <h1>Data mustahik</h1>
    <p class="muted">Mustahik adalah orang yang berhak menerima zakat.</p>
    <dl class="angka">
        <div><dt>{{ $q === '' ? 'Total mustahik' : 'Hasil pencarian' }}</dt><dd>{{ $daftar->count() }}</dd></div>
        <div><dt>Golongan fakir</dt><dd>{{ $daftar->where('golongan', 'fakir')->count() }}</dd></div>
        <div><dt>Golongan miskin</dt><dd>{{ $daftar->where('golongan', 'miskin')->count() }}</dd></div>
        <div><dt>Berkas belum lengkap</dt><dd>{{ $daftar->filter(fn ($m) => $m->kurang())->count() }}</dd></div>
    </dl>
    <form method="GET" action="{{ url('/mustahik') }}" class="actions">
        <label for="q" class="muted" style="margin:0">Cari:</label>
        <input type="text" id="q" name="q" value="{{ $q }}" placeholder="Nama atau alamat" style="max-width:20rem">
        <button class="btn secondary" type="submit">Cari</button>
        <a class="btn" href="{{ url('/mustahik/create') }}">Tambah mustahik</a>
    </form>
    @if($daftar->isEmpty())
        <div class="alert warn">{{ $q !== '' ? 'Tidak ada data yang cocok dengan pencarian.' : 'Belum ada data mustahik. Klik "Tambah mustahik" untuk mulai.' }}</div>
    @else
        @php
            // [batas atas skor, arti, warna]
            $arti = [
                'rumah' => [[37, 'Buruk', 'merah'], [62, 'Cukup', 'kuning'], [100, 'Baik', 'hijau']],
                'sehat' => [[25, 'Sakit berat', 'merah'], [50, 'Sakit menahun', 'kuning'], [75, 'Sakit ringan', 'kuning'], [100, 'Sehat', 'hijau']],
            ];
            $nilai = fn ($jenis, $skor) => collect($arti[$jenis])->first(fn ($r) => $skor <= $r[0]);
        @endphp
        <ul class="legenda">
            <li><b>Skor 0 sampai 100:</b> makin kecil, makin buruk kondisinya dan makin didahulukan</li>
            <li><i class="dot merah"></i>Sangat butuh</li>
            <li><i class="dot kuning"></i>Cukup butuh</li>
            <li><i class="dot hijau"></i>Relatif baik</li>
        </ul>
        <div class="table-wrap" tabindex="0">
            <table class="mustahik">
                <thead><tr>
                    <th class="num">No</th><th>Nama</th><th>Golongan</th><th class="num">Penghasilan per bulan</th><th class="num">Tanggungan</th>
                    <th>Kondisi rumah</th><th>Kesehatan</th><th>Tindakan</th>
                </tr></thead>
                <tbody>
                @foreach($daftar as $m)
                    <tr>
                        <td class="num">{{ $loop->iteration }}</td>
                        <td class="nama"><strong>{{ $m->nama }}</strong>@if($m->alamat)<small>{{ $m->alamat }}</small>@endif<small>Kode: {{ $m->kode }}</small>
                            @if($m->kurang())<span class="badge sedang">{{ $m->terdata ? 'Kurang: '.implode(', ', $m->kurang()) : 'Menunggu verifikasi' }}</span>@endif</td>
                        <td><span class="badge {{ $m->golongan === 'fakir' ? 'tinggi' : 'sedang' }}">{{ ucfirst($m->golongan) }}</span></td>
                        <td class="num">Rp{{ number_format($m->penghasilan, 0, ',', '.') }}</td>
                        <td class="num">{{ $m->tanggungan }} orang</td>
                        @foreach([['rumah', $m->skor_tempat_tinggal], ['sehat', $m->skor_kesehatan]] as [$jenis, $skor])
                            @php [, $teks, $warna] = $nilai($jenis, $skor); @endphp
                            <td class="skor {{ $warna }}">
                                <span><b>{{ $teks }}</b><em>{{ $skor }}</em></span>
                                <i aria-hidden="true"><i style="width:{{ max(4, $skor) }}%"></i></i>
                            </td>
                        @endforeach
                        <td class="aksi">
                            <div class="cell-actions">
                                <a class="btn secondary ikon-saja" href="{{ url('/mustahik/'.$m->id.'/edit') }}" title="Ubah" aria-label="Ubah {{ $m->nama }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20h4L19 9l-4-4L4 16v4ZM13.5 6.5l4 4"/></svg></a>
                                <form method="POST" action="{{ url('/mustahik/'.$m->id) }}" class="table-form" data-confirm="Hapus data {{ $m->nama }}?">
                                    @csrf @method('DELETE')
                                    <button class="btn danger ikon-saja" type="submit" title="Hapus" aria-label="Hapus {{ $m->nama }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"/></svg></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
