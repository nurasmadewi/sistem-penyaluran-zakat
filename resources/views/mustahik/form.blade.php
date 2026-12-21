@extends('layouts.app')
@section('title', ! $mustahik->exists ? 'Tambah Mustahik' : ($mustahik->terdata ? 'Ubah Mustahik' : 'Verifikasi Mustahik'))
@section('content')
    <h1>{{ ! $mustahik->exists ? 'Tambah mustahik' : ($mustahik->terdata ? 'Ubah data '.$mustahik->nama : 'Verifikasi: '.$mustahik->nama) }}</h1>
    <p class="muted">{{ $mustahik->exists && ! $mustahik->terdata ? 'Periksa berkas, isi penilaian, centang "Data sudah diperiksa", lalu simpan.' : 'Bagian 4 boleh dikosongkan.' }}</p>
    @php $unggahan = $mustahik->exists ? $mustahik->berkasAda() : []; @endphp
    <form method="POST" action="{{ $mustahik->exists ? url('/mustahik/'.$mustahik->id) : url('/mustahik') }}" class="stack isian">
        @csrf
        @if($mustahik->exists) @method('PUT') @endif

        <section class="bagian" aria-labelledby="b1">
            <header><span aria-hidden="true">1</span><div><h2 id="b1">Identitas</h2><p>Siapa calon penerimanya.</p></div></header>
            <div class="form-grid">
                <div class="field">
                    <label for="nama">Nama lengkap</label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama', $mustahik->nama) }}" required autofocus placeholder="Sesuai KTP">
                </div>
                <fieldset class="field">
                    <legend>Golongan</legend>
                    <div class="pilih">
                        @foreach(['fakir' => ['Fakir', 'Tidak punya penghasilan layak'], 'miskin' => ['Miskin', 'Punya penghasilan, belum cukup']] as $v => [$l, $ket])
                            <label><input type="radio" name="golongan" value="{{ $v }}" @checked(old('golongan', $mustahik->golongan ?? 'fakir') === $v)><span><b>{{ $l }}</b><small>{{ $ket }}</small></span></label>
                        @endforeach
                    </div>
                </fieldset>
                <div class="field">
                    <label for="tanggal_lahir">Tanggal lahir</label>
                    <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir', $mustahik->tanggal_lahir?->toDateString()) }}" max="{{ now()->toDateString() }}">
                </div>
                <div class="field wide">
                    <label for="alamat">Alamat</label>
                    <textarea id="alamat" name="alamat" rows="2" placeholder="Jalan, nomor rumah, RT/RW">{{ old('alamat', $mustahik->alamat) }}</textarea>
                </div>
            </div>
        </section>

        <section class="bagian" aria-labelledby="b2">
            <header><span aria-hidden="true">2</span><div><h2 id="b2">Verifikasi berkas</h2><p>Centang berkas yang sudah cocok. SKTM boleh menyusul.</p></div></header>
            <ul class="periksa">
                @foreach(['ada_ktp' => ['KTP', 'ktp'], 'ada_kk' => ['Kartu Keluarga', 'kk'], 'ada_sktm' => ['SKTM (bila ada)', 'sktm']] as $kolom => [$nama, $jenis])
                    <li>
                        <label><input type="checkbox" name="{{ $kolom }}" value="1" @checked(old('_token') ? old($kolom) : $mustahik->$kolom)> {{ $nama }}</label>
                        @if(in_array($jenis, $unggahan))
                            <a class="btn secondary" href="{{ url('/mustahik/'.$mustahik->id.'/berkas/'.$jenis) }}" target="_blank" rel="noopener">Lihat {{ $nama }}</a>
                        @else
                            <small>Tidak diunggah</small>
                        @endif
                    </li>
                @endforeach
                <li class="akhir"><label><input type="checkbox" name="terdata" value="1" @checked(old('_token') ? old('terdata') : $mustahik->terdata)> <b>Data sudah diperiksa</b></label></li>
            </ul>
        </section>

        <section class="bagian" aria-labelledby="b3">
            <header><span aria-hidden="true">3</span><div><h2 id="b3">Data penilaian</h2><p>Empat hal ini menentukan urutan prioritas.</p></div></header>
            <div class="form-grid">
                <div class="field">
                    <label for="penghasilan">Penghasilan per bulan</label>
                    <div class="affix"><span>Rp</span>
                        <input type="text" inputmode="numeric" id="penghasilan" name="penghasilan" value="{{ old('penghasilan', $mustahik->penghasilan) }}" required placeholder="0" data-rupiah="baca-penghasilan">
                    </div>
                    <p class="hint">Angka saja, tanpa titik. Isi 0 bila tidak berpenghasilan. <b id="baca-penghasilan" aria-live="polite"></b></p>
                </div>
                <div class="field">
                    <label for="tanggungan">Jumlah tanggungan</label>
                    <div class="affix">
                        <input type="number" id="tanggungan" name="tanggungan" min="0" max="50" value="{{ old('tanggungan', $mustahik->tanggungan ?? 0) }}" required>
                        <span>orang</span>
                    </div>
                    <p class="hint">Anggota keluarga yang ditanggung.</p>
                </div>
            </div>

            @foreach(['skor_tempat_tinggal' => 'Kondisi rumah', 'skor_kesehatan' => 'Kesehatan'] as $kolom => $judul)
                @php
                    $pilih = old($kolom, $mustahik->$kolom === null || ($mustahik->exists && ! $mustahik->terdata && ! $mustahik->skor_tempat_tinggal && ! $mustahik->skor_kesehatan)
                        ? null : (\App\Models\Mustahik::level($mustahik->$kolom) - 1) * 25);
                @endphp
                <fieldset class="field likert">
                    <legend>{{ $judul }}</legend>
                    <div class="pilih lima">
                        @foreach(\App\Models\Mustahik::SKALA[$kolom] as $n => [$kata, $ket])
                            <label><input type="radio" name="{{ $kolom }}" value="{{ ($n - 1) * 25 }}" required @checked($pilih !== null && (int) $pilih === ($n - 1) * 25)><span><b>{{ $n }}. {{ $kata }}</b><small>{{ $ket }}</small></span></label>
                        @endforeach
                    </div>
                </fieldset>
            @endforeach
        </section>

        <section class="bagian" aria-labelledby="b4">
            <header><span aria-hidden="true">4</span><div><h2 id="b4">Kontak dan rekening</h2><p>Boleh dikosongkan. Tanpa rekening, zakat uang diterima tunai.</p></div></header>
            <div class="field">
                <label for="hp">Nomor HP</label>
                <input type="text" inputmode="tel" id="hp" name="hp" value="{{ old('hp', $mustahik->hp) }}" maxlength="20">
            </div>
            @include('mustahik._rekening')
            <div class="form-grid">
                <div class="field">
                    <label for="penilaian_pengurus">Menurut pengurus, tingkat prioritasnya</label>
                    <select id="penilaian_pengurus" name="penilaian_pengurus">
                        <option value="">Tidak diisi</option>
                        @foreach(['rendah' => 'Rendah', 'sedang' => 'Sedang', 'tinggi' => 'Tinggi'] as $v => $l)
                            <option value="{{ $v }}" @selected(old('penilaian_pengurus', $mustahik->penilaian_pengurus) === $v)>{{ $l }}</option>
                        @endforeach
                    </select>
                    <p class="hint">Hanya pembanding di Laporan kesesuaian, tidak memengaruhi skor.</p>
                </div>
                <div class="field">
                    <label for="catatan">Catatan</label>
                    <textarea id="catatan" name="catatan" rows="2">{{ old('catatan', $mustahik->catatan) }}</textarea>
                </div>
            </div>
        </section>

        <div class="simpan">
            <a class="btn secondary" href="{{ url('/mustahik') }}">Batal</a>
            <button class="btn" type="submit">{{ $mustahik->exists && ! $mustahik->terdata ? 'Simpan verifikasi' : 'Simpan data' }}</button>
        </div>
    </form>
@endsection
