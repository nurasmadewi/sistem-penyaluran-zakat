@extends('layouts.app')
@section('title', $mustahik->exists ? 'Ubah Mustahik' : 'Tambah Mustahik')
@section('content')
    <h1>{{ $mustahik->exists ? 'Ubah data '.$mustahik->nama : 'Tambah mustahik' }}</h1>
    @php $belum = $mustahik->exists && ! $mustahik->terdata && ! $mustahik->skor_tempat_tinggal && ! $mustahik->skor_kesehatan; @endphp
    <p class="muted">Isi bagian 1 sampai 3. Bagian 4 boleh dikosongkan.@if($mustahik->exists) Kode cek status: <strong>{{ $mustahik->kode }}</strong>@endif</p>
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
                <div class="field wide">
                    <label for="alamat">Alamat</label>
                    <textarea id="alamat" name="alamat" rows="2" placeholder="Jalan, nomor rumah, RT/RW">{{ old('alamat', $mustahik->alamat) }}</textarea>
                </div>
            </div>
        </section>

        <section class="bagian" aria-labelledby="b2">
            <header><span aria-hidden="true">2</span><div><h2 id="b2">Syarat dasar</h2><p>Baru ikut dihitung bila tiga yang pertama dicentang. SKTM boleh menyusul.</p></div></header>
            <div class="pilih empat">
                @foreach(\App\Models\Mustahik::SYARAT + ['ada_sktm' => 'SKTM (bila ada)'] as $kolom => $nama)
                    <label><input type="checkbox" name="{{ $kolom }}" value="1" @checked(old('_token') ? old($kolom) : $mustahik->$kolom)><span><b>{{ $nama }}</b></span></label>
                @endforeach
            </div>
            @if($mustahik->exists && ($unggahan = $mustahik->berkasAda()))
                <p class="actions unggahan">Berkas yang diunggah:
                    @foreach($unggahan as $jenis)
                        <a class="btn secondary" href="{{ url('/mustahik/'.$mustahik->id.'/berkas/'.$jenis) }}" target="_blank" rel="noopener">Lihat {{ \App\Models\Mustahik::BERKAS[$jenis] }}</a>
                    @endforeach
                </p>
            @endif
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

            <div class="skor-blok">
                <div class="field">
                    <label for="skor_tempat_tinggal">Skor tempat tinggal</label>
                    <div class="affix">
                        <input type="number" id="skor_tempat_tinggal" name="skor_tempat_tinggal" min="0" max="100" value="{{ old('skor_tempat_tinggal', $belum ? '' : $mustahik->skor_tempat_tinggal) }}" required placeholder="0 - 100" data-arti="arti-rumah" data-batas='[[37,"Buruk","merah"],[62,"Cukup","kuning"],[100,"Baik","hijau"]]'>
                        <span>dari 100</span>
                    </div>
                    <p class="arti" id="arti-rumah" aria-live="polite"></p>
                    <p class="hint">Makin kecil, makin buruk. Bisa diisi otomatis lewat bantuan di samping.</p>
                </div>
                <div class="calc" data-skor-otomatis data-target="skor_tempat_tinggal">
                    <h3>Bantuan menghitung skor rumah</h3>
                    <p class="hint">Pilih ketiganya, skor terisi sendiri.</p>
                    <div class="form-grid three">
                        @foreach(config('zakat.skor_rumah') as $kunci => $u)
                            <div class="field">
                                <label for="calc_{{ $kunci }}">{{ $u['label'] }} ({{ $u['bobot'] }}%)</label>
                                <select id="calc_{{ $kunci }}" data-bobot="{{ $u['bobot'] }}">
                                    <option value="">Pilih</option>
                                    @foreach($u['pilihan'] as $nama => $nilai)
                                        <option value="{{ $nilai }}">{{ $nama }}</option>
                                    @endforeach
                                </select>
                                <p class="hint">{{ $u['bantuan'] }}</p>
                            </div>
                        @endforeach
                    </div>
                    <p class="calc-hasil" data-hasil aria-live="polite"></p>
                </div>
            </div>

            <div class="skor-blok">
                <div class="field">
                    <label for="skor_kesehatan">Skor kondisi kesehatan</label>
                    <div class="affix">
                        <input type="number" id="skor_kesehatan" name="skor_kesehatan" min="0" max="100" value="{{ old('skor_kesehatan', $belum ? '' : $mustahik->skor_kesehatan) }}" required placeholder="0 - 100" data-arti="arti-sehat" data-batas='[[25,"Sakit berat","merah"],[50,"Sakit menahun","kuning"],[75,"Sakit ringan","kuning"],[100,"Sehat","hijau"]]'>
                        <span>dari 100</span>
                    </div>
                    <p class="arti" id="arti-sehat" aria-live="polite"></p>
                    <p class="hint">Makin kecil, makin berat sakitnya.</p>
                </div>
                <ul class="pedoman">
                    <li class="merah"><b>0 - 25</b> Sakit menahun atau disabilitas, tidak dapat bekerja</li>
                    <li class="kuning"><b>26 - 50</b> Sakit menahun, masih bekerja</li>
                    <li class="kuning"><b>51 - 75</b> Sakit ringan sesekali</li>
                    <li class="hijau"><b>76 - 100</b> Sehat</li>
                </ul>
            </div>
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
