@extends('layouts.app')
@section('title', $periode->nama)
@section('content')
    <p class="kembali"><a class="btn secondary" href="{{ url('/periode') }}">&larr; Kembali</a></p>
    <h1>{{ $periode->nama }}</h1>
    <p><span class="badge rendah">{{ $periode->jenisLabel() }}</span>@if($periode->terkunci()) <span class="badge">Dikunci {{ $periode->dikunci_at->format('d/m/Y') }}</span>@endif</p>
    @php
        $penerimaSaja = $peringkat->where('ditetapkan', true);
        $langkah = [
            ['Isi zakat', 'Bendahara', $periode->dana_tersedia !== null],
            ['Hitung prioritas', 'Bendahara', $peringkat->isNotEmpty()],
            ['Tetapkan penerima', 'Bendahara', $penerimaSaja->isNotEmpty()],
            ['Salurkan', 'Bendahara', $penerimaSaja->isNotEmpty() && $penerimaSaja->every(fn ($x) => $x->tersalurkan())],
        ];
        $berikut = collect($langkah)->search(fn ($l) => ! $l[2]);
    @endphp
    <section class="card">
        <ol class="alur empat" style="grid-template-columns:repeat({{ count($langkah) }},minmax(0,1fr))">
            @foreach($langkah as $i => [$judul, $oleh, $selesai])
                <li class="{{ $selesai ? 'selesai' : ($i === $berikut ? 'kini' : '') }}">
                    <span class="titik" aria-hidden="true">{{ $selesai ? '✓' : $i + 1 }}</span>
                    <strong>{{ $judul }}</strong>
                </li>
            @endforeach
        </ol>
    </section>
    @php
        $kuota = $periode->kuotaPenerima();
        $jumlahDitetapkan = $penerimaSaja->count();
        $jumlahTersalurkan = $peringkat->filter(fn ($x) => $x->tersalurkan())->count();
        $admin = auth()->user()->hasRole('sekretaris');
        $bendahara = auth()->user()->hasRole('bendahara');
        $url = url('/periode/'.$periode->id);
        $pesan = match (true) {
            $periode->terkunci() => 'Periode sudah dikunci. Hasilnya tidak berubah lagi.',
            ! $bendahara => 'Periode ini dikelola Bendahara.',
            $bendahara && $periode->dana_tersedia === null => 'Isi zakat yang tersedia di bawah ini.',
            $peringkat->isEmpty() => 'Hitung prioritas untuk mengurutkan mustahik.',
            $periode->dana_tersedia === null => 'Penerima bisa ditetapkan setelah zakat tersedia diisi.',
            $penerimaSaja->isEmpty() => 'Centang mustahik di tabel, lalu klik Tetapkan.',
            $penerimaSaja->contains(fn ($x) => ! $x->tersalurkan()) => 'Catat penyaluran di tabel, lalu kunci periode.',
            default => 'Semua penerima sudah menerima. Kunci periode untuk menutupnya.',
        };
    @endphp
    <section class="card lanjut">
        <p><small>{{ $bendahara ? 'Langkah berikutnya' : 'Keterangan' }}</small><strong>{{ $pesan }}</strong></p>
        <div class="actions">
            @if($bendahara && ! $periode->terkunci())
                <form method="POST" action="{{ $url }}/hitung">
                    @csrf <button class="btn {{ $peringkat->isEmpty() ? '' : 'secondary' }}" type="submit">{{ $peringkat->isEmpty() ? 'Hitung prioritas' : 'Hitung ulang' }}</button>
                </form>
                @if($penerimaSaja->isNotEmpty())
                    <form method="POST" action="{{ $url }}/kunci" data-confirm="Kunci periode ini? Penerima dan zakat tidak bisa diubah lagi.">
                        @csrf <button class="btn secondary" type="submit">Kunci periode</button>
                    </form>
                @endif
            @endif
            @if($peringkat->isNotEmpty())
                <details class="menu">
                    <summary class="btn secondary">Laporan</summary>
                    <div>
                        <a href="{{ $url }}/penerima">Daftar penerima</a>
                        <a href="{{ $url }}/kesesuaian">Laporan kesesuaian</a>
                        @if($admin || $bendahara)
                            <a href="{{ $url }}/laporan" target="_blank" rel="noopener">Laporan penyaluran</a>
                            <a href="{{ $url }}/cetak" target="_blank" rel="noopener">Cetak peringkat</a>
                            <a href="{{ $url }}/ekspor.csv">Ekspor CSV</a>
                        @endif
                    </div>
                </details>
            @endif
        </div>
    </section>

    @if($kuota !== null)
        <dl class="angka">
            <div><dt>Zakat tersedia</dt><dd>{{ $periode->format($periode->dana_tersedia) }}</dd></div>
            <div><dt>Per orang</dt><dd>{{ $periode->format($periode->besaran_bantuan) }}</dd></div>
            <div><dt>Kuota</dt><dd>{{ $kuota }} orang</dd></div>
            <div><dt>Ditetapkan</dt><dd>{{ $jumlahDitetapkan }}</dd></div>
            <div><dt>Tersalurkan</dt><dd>{{ $jumlahTersalurkan }}</dd></div>
        </dl>
    @endif

    @if($bendahara && ! $periode->terkunci())
    <details class="kelompok ubah" @if($kuota === null || $errors->any()) open @endif>
        <summary class="btn secondary"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg> {{ $kuota === null ? 'Isi zakat' : 'Edit zakat' }}</summary>
        <div class="card">
        <form method="POST" action="{{ $url }}/anggaran" class="filter">
            @csrf
            <div>
                <label for="jenis">Bentuk zakat</label>
                <select id="jenis" name="jenis" data-jenis required>
                    <option value="">Pilih beras atau uang</option>
                    <option value="fitrah" @selected(old('jenis', $periode->jenis) === 'fitrah')>Beras (kg), zakat fitrah</option>
                    <option value="maal" @selected(old('jenis', $periode->jenis) === 'maal')>Uang (Rp), zakat maal</option>
                </select>
            </div>
            <div>
                <label for="dana_tersedia">Total (<span data-satuan>{{ $periode->jenis ? $periode->satuan() : 'kg / Rp' }}</span>)</label>
                <input type="number" step="any" min="0" id="dana_tersedia" name="dana_tersedia" value="{{ old('dana_tersedia', $periode->dana_tersedia) }}" required placeholder="Contoh: {{ $periode->beras() ? 150 : 15000000 }}">
            </div>
            <div>
                <label for="besaran_bantuan">Per orang (<span data-satuan>{{ $periode->jenis ? $periode->satuan() : 'kg / Rp' }}</span>)</label>
                <input type="number" step="any" min="0.1" id="besaran_bantuan" name="besaran_bantuan" value="{{ old('besaran_bantuan', $periode->besaran_bantuan) }}" required placeholder="Contoh: {{ $periode->beras() ? 5 : 500000 }}">
            </div>
            <button class="btn" type="submit">Simpan</button>
        </form>
        </div>
    </details>
    @endif

    @if($peringkat->isEmpty())
        @unless($adaMustahik)
            <div class="alert warn">Belum ada mustahik untuk dinilai. Mustahik mendaftar lewat formulir pendaftaran.</div>
        @endunless
    @else
        <div class="judul-tabel">
            <div>
                <h2>Urutan penerima</h2>
                <p>Peringkat ini hanya saran; keputusan akhir ada pada pengurus.</p>
            </div>
            <div class="alat">
            @if($bendahara && ! $periode->terkunci())
                <button class="btn" type="submit" form="massal" id="tetapkan-massal" disabled>Tetapkan yang dicentang</button>
            @endif
            <form method="GET" action="{{ url('/periode/'.$periode->id) }}">
                <select name="lihat" aria-label="Tampilkan" data-kirim>
                    @foreach(['' => 'Semua', 'penerima' => 'Sudah ditetapkan', 'belum' => 'Belum ditetapkan'] as $v => $l)
                        <option value="{{ $v }}" @selected($lihat === $v)>{{ $l }}</option>
                    @endforeach
                </select>
            </form>
            </div>
        </div>
        @php $bisaPilih = $bendahara && ! $periode->terkunci(); @endphp
        <div class="pilihan">
        @if($bisaPilih)
        <form id="massal" method="POST" action="{{ $url }}/tetapkan">@csrf</form>
        @endif
        <div class="table-wrap" tabindex="0">
            <table class="mustahik">
                <thead><tr>
                    <th class="num">@if($bisaPilih)<input type="checkbox" data-semua aria-label="Centang semua di halaman ini"> @endif No</th><th>Nama</th>
                    <th class="num">Penghasilan</th><th class="num">Tanggungan</th><th class="num">Rumah</th><th class="num">Kesehatan</th>
                    <th class="num">Skor</th><th>Prioritas</th><th>Penetapan</th><th class="num">Diterima</th><th>Tindakan</th>
                </tr></thead>
                <tbody>
                @foreach($daftar as $i => $p)
                    <tr>
                        <td class="num">
                            @if($bisaPilih && ! $p->ditetapkan)<input type="checkbox" name="ids[]" value="{{ $p->id }}" form="massal" aria-label="Pilih {{ $p->nama }}">@endif
                            {{ $i + 1 }}
                        </td>
                        <td class="nama">
                            <strong>{{ $p->nama }}</strong>
                                                        @if($kuota !== null && $i < $kuota)<span class="badge sedang">Masuk kuota</span>@endif
                        </td>
                        <td class="num">{{ number_format($p->penghasilan, 0, ',', '.') }}</td>
                        <td class="num">{{ $p->tanggungan }}</td>
                        <td class="num">{{ \App\Models\Mustahik::level($p->skor_tempat_tinggal) }}</td>
                        <td class="num">{{ \App\Models\Mustahik::level($p->skor_kesehatan) }}</td>
                        <td class="num">{{ number_format($p->z, 2, ',', '.') }}</td>
                        <td><span class="badge {{ $p->kategori }}">{{ ucfirst($p->kategori) }}</span></td>
                        <td><span class="badge {{ $p->ditetapkan ? 'rendah' : '' }}">{{ $p->ditetapkan ? 'Ditetapkan' : 'Belum' }}</span></td>
                        <td class="num">
                            @if($p->tersalurkan())
                                <strong>{{ $periode->format($p->jumlah_disalurkan) }}</strong><small>{{ $p->tersalurkan_at->format('d/m/Y') }}</small>
                            @elseif($p->ditetapkan && $periode->besaran_bantuan !== null)
                                {{ $periode->format($periode->besaran_bantuan) }}<small>belum disalurkan</small>
                            @else
                                -
                            @endif
                        </td>
                        <td class="aksi">
                            <div class="cell-actions">
                                <a class="btn secondary" href="{{ url('/penilaian/'.$p->id) }}">Rincian</a>
                                @if($bendahara && ! $periode->terkunci())
                                <form method="POST" action="{{ url('/penilaian/'.$p->id.'/tetapkan') }}" class="table-form">
                                    @csrf
                                    <button class="btn secondary" type="submit">{{ $p->ditetapkan ? 'Batalkan' : 'Tetapkan' }}</button>
                                </form>
                                @endif
                                @if($bendahara && $p->ditetapkan && ! ($periode->terkunci() && $p->tersalurkan()))
                                <form method="POST" action="{{ url('/penilaian/'.$p->id.'/salurkan') }}" class="table-form">
                                    @csrf
                                    <button class="btn {{ $p->tersalurkan() ? 'secondary' : '' }}" type="submit">{{ $p->tersalurkan() ? 'Batal salur' : 'Salurkan' }}</button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        </div>
        @if($daftar->total())
            @include('_halaman')
        @else
            <p class="muted">Tidak ada data pada pilihan ini.</p>
        @endif
    @endif
@endsection
