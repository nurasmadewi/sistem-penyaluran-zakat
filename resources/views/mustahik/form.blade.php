@extends('layouts.app')
@section('title', 'Ubah Mustahik')
@section('content')
    <h1>Ubah data {{ $mustahik->nama }}</h1>
    <p class="muted">Bagian 4 boleh dikosongkan.</p>
    @php $unggahan = $mustahik->exists ? $mustahik->berkasAda() : []; @endphp
    <form method="POST" action="{{ url('/mustahik/'.$mustahik->id) }}" class="stack isian">
        @csrf
        @method('PUT')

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

            @include('mustahik._status_rumah')
            @include('mustahik._skala')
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
            <button class="btn" type="submit">Simpan data</button>
        </div>
    </form>
@endsection
