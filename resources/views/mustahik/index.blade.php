@extends('layouts.app')
@section('title', 'Mustahik')
@section('content')
    <h1>Data mustahik</h1>
    <p class="muted">Mustahik adalah orang yang berhak menerima zakat.</p>
    <form method="GET" action="{{ url('/mustahik') }}" class="filter">
        <div>
            <label for="q">Cari</label>
            <input type="text" id="q" name="q" value="{{ $q }}" placeholder="Nama atau alamat">
        </div>
        <div>
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="">Semua status</option>
                @foreach(['menunggu' => 'Perlu verifikasi ('.$menunggu.')', 'kurang' => 'Berkas kurang', 'terverifikasi' => 'Terverifikasi'] as $v => $l)
                    <option value="{{ $v }}" @selected($status === $v)>{{ $l }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="golongan">Golongan</label>
            <select id="golongan" name="golongan">
                <option value="">Semua golongan</option>
                <option value="fakir" @selected($golongan === 'fakir')>Fakir</option>
                <option value="miskin" @selected($golongan === 'miskin')>Miskin</option>
            </select>
        </div>
        <button class="btn secondary" type="submit">Terapkan</button>
        @if($q.$status.$golongan !== '')<a class="btn secondary" href="{{ url('/mustahik') }}">Reset</a>@endif
        <a class="btn secondary tambah" href="{{ url('/daftar') }}" target="_blank" rel="noopener">Buka formulir pendaftaran</a>
    </form>
    @if($daftar->isEmpty())
        <div class="alert warn">{{ $q.$status.$golongan !== '' ? 'Tidak ada data yang cocok dengan filter.' : 'Belum ada data mustahik. Data masuk lewat formulir pendaftaran.' }}</div>
    @else
        <div class="table-wrap" tabindex="0">
            <table class="mustahik">
                <thead><tr>
                    <th class="num">No</th><th>Nama</th><th>Tanggal lahir</th><th>Alamat</th><th>Golongan</th><th class="num">Penghasilan per bulan</th><th class="num">Tanggungan</th>
                    <th>Rumah (1-5)</th><th>Kesehatan (1-5)</th><th>Status</th><th>Tindakan</th>
                </tr></thead>
                <tbody>
                @foreach($daftar as $m)
                    <tr>
                        <td class="num">{{ $daftar->firstItem() + $loop->index }}</td>
                        <td class="nama"><strong>{{ $m->nama }}</strong></td>
                        <td>@if($m->tanggal_lahir){{ $m->tanggal_lahir->format('d/m/Y') }}<small>{{ $m->tanggal_lahir->age }} tahun</small>@else<span class="muted">Belum diisi</span>@endif</td>
                        <td class="alamat">{{ $m->alamat ?: '-' }}</td>
                        <td>{{ ucfirst($m->golongan) }}</td>
                        <td class="num">Rp{{ number_format($m->penghasilan, 0, ',', '.') }}</td>
                        <td class="num">{{ $m->tanggungan }} orang</td>
                        @foreach(['skor_tempat_tinggal', 'skor_kesehatan'] as $kolom)
                            @if(! $m->terdata && ! $m->skor_tempat_tinggal && ! $m->skor_kesehatan)
                                <td class="muted">Belum dinilai</td>
                            @else
                                @php $n = \App\Models\Mustahik::level($m->$kolom); @endphp
                                <td class="skor {{ $n <= 2 ? 'merah' : ($n <= 4 && $kolom === 'skor_kesehatan' || $n === 3 ? 'kuning' : 'hijau') }}">
                                    <span><b>{{ \App\Models\Mustahik::SKALA[$kolom][$n][0] }}</b><em>{{ $n }}</em></span>
                                    <i aria-hidden="true"><i style="width:{{ $n * 20 }}%"></i></i>
                                </td>
                            @endif
                        @endforeach
                        <td>
                            @if(! $m->terdata)<span class="badge sedang">Menunggu</span>
                            @elseif($m->kurang())<span class="badge tinggi">Kurang: {{ implode(', ', $m->kurang()) }}</span>
                            @else<span class="badge rendah">Terverifikasi</span>
                            @endif
                        </td>
                        <td class="aksi">
                            <div class="cell-actions">
                                @if(! $m->terdata)
                                    <a class="btn" href="{{ url('/mustahik/'.$m->id.'/edit') }}" aria-label="Verifikasi {{ $m->nama }}">Verifikasi</a>
                                @else
                                    <a class="btn secondary ikon-saja" href="{{ url('/mustahik/'.$m->id.'/edit') }}" title="Ubah" aria-label="Ubah {{ $m->nama }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20h4L19 9l-4-4L4 16v4ZM13.5 6.5l4 4"/></svg></a>
                                @endif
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
        <nav class="halaman" aria-label="Halaman tabel">
            <span>{{ $daftar->firstItem() }}-{{ $daftar->lastItem() }} dari {{ $daftar->total() }} data</span>
            @if($daftar->hasPages())
                <ul>
                    <li>@if($daftar->onFirstPage())<span class="mati">Sebelumnya</span>@else<a href="{{ $daftar->previousPageUrl() }}">Sebelumnya</a>@endif</li>
                    @foreach($daftar->getUrlRange(1, $daftar->lastPage()) as $n => $url)
                        <li><a href="{{ $url }}" @if($n === $daftar->currentPage()) aria-current="page" @endif>{{ $n }}</a></li>
                    @endforeach
                    <li>@if($daftar->hasMorePages())<a href="{{ $daftar->nextPageUrl() }}">Berikutnya</a>@else<span class="mati">Berikutnya</span>@endif</li>
                </ul>
            @endif
        </nav>
    @endif
@endsection
