@extends('layouts.app')
@section('title', $mustahik->exists ? 'Ubah Mustahik' : 'Tambah Mustahik')
@section('content')
    <h1>{{ $mustahik->exists ? 'Ubah' : 'Tambah' }} mustahik</h1>
    <form method="POST" action="{{ $mustahik->exists ? url('/mustahik/'.$mustahik->id) : url('/mustahik') }}" class="stack mform">
        @csrf
        @if($mustahik->exists) @method('PUT') @endif

        <fieldset class="panel">
            <legend>Identitas</legend>
            <div class="form-grid">
                <div class="field">
                    <label for="nama">Nama lengkap</label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama', $mustahik->nama) }}" required autofocus>
                </div>
                <div class="field">
                    <label for="golongan">Golongan</label>
                    <select id="golongan" name="golongan">
                        @foreach(['fakir' => 'Fakir', 'miskin' => 'Miskin'] as $v => $l)
                            <option value="{{ $v }}" @selected(old('golongan', $mustahik->golongan) === $v)>{{ $l }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field wide">
                    <label for="alamat">Alamat</label>
                    <textarea id="alamat" name="alamat" rows="2">{{ old('alamat', $mustahik->alamat) }}</textarea>
                </div>
            </div>
        </fieldset>

        <fieldset class="panel">
            <legend>Syarat dasar penerima zakat</legend>
            <p class="hint">Mustahik baru ikut dihitung setelah keempatnya terpenuhi.</p>
            <div class="checks">
                @foreach(\App\Models\Mustahik::SYARAT as $kolom => $nama)
                    <label class="check"><input type="checkbox" name="{{ $kolom }}" value="1" @checked(old('_token') ? old($kolom) : $mustahik->$kolom)> {{ $nama }}</label>
                @endforeach
            </div>
        </fieldset>

        <fieldset class="panel">
            <legend>Data untuk perhitungan prioritas</legend>
            <div class="form-grid three">
                <div class="field">
                    <label for="penghasilan">Penghasilan per bulan</label>
                    <div class="affix"><span>Rp</span>
                        <input type="text" inputmode="numeric" id="penghasilan" name="penghasilan" value="{{ old('penghasilan', $mustahik->penghasilan) }}" required placeholder="0">
                    </div>
                    <p class="hint">Angka saja, tanpa titik. Isi 0 bila tidak berpenghasilan.</p>
                </div>
                <div class="field">
                    <label for="tanggungan">Jumlah tanggungan</label>
                    <div class="affix">
                        <input type="number" id="tanggungan" name="tanggungan" min="0" max="50" value="{{ old('tanggungan', $mustahik->tanggungan ?? 0) }}" required>
                        <span>orang</span>
                    </div>
                    <p class="hint">Anggota keluarga yang ditanggung.</p>
                </div>
                <div class="field">
                    <label for="skor_tempat_tinggal">Skor tempat tinggal</label>
                    <div class="affix">
                        <input type="number" id="skor_tempat_tinggal" name="skor_tempat_tinggal" min="0" max="100" value="{{ old('skor_tempat_tinggal', $mustahik->skor_tempat_tinggal) }}" required>
                        <span>dari 100</span>
                    </div>
                    <p class="hint">0 = sangat buruk, 100 = sangat baik. Dinilai dari kondisi bangunan, status kepemilikan, dan kelayakan.</p>
                </div>
                <div class="field">
                    <label for="skor_kesehatan">Skor kondisi kesehatan</label>
                    <div class="affix">
                        <input type="number" id="skor_kesehatan" name="skor_kesehatan" min="0" max="100" value="{{ old('skor_kesehatan', $mustahik->skor_kesehatan) }}" required>
                        <span>dari 100</span>
                    </div>
                    <p class="hint">0–25: sakit menahun/disabilitas tidak dapat bekerja; 26–50: sakit menahun masih bekerja; 51–75: sakit ringan sesekali; 76–100: sehat.</p>
                </div>
                <div class="field wide">
                    <div class="calc" data-skor-otomatis data-target="skor_tempat_tinggal">
                        <h3>Bantuan menghitung skor tempat tinggal</h3>
                        <p class="hint">Pilih tiga penilaian di bawah, kolom "Skor tempat tinggal" di atas terisi otomatis. Skor tetap bisa diubah langsung.</p>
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
            </div>
        </fieldset>

        <fieldset class="panel">
            <legend>Pembanding untuk uji kesesuaian (boleh dikosongkan)</legend>
            <div class="form-grid">
                <div class="field">
                    <label for="penilaian_pengurus">Menurut pengurus, tingkat prioritasnya</label>
                    <select id="penilaian_pengurus" name="penilaian_pengurus">
                        <option value="">Tidak diisi</option>
                        @foreach(['rendah' => 'Rendah', 'sedang' => 'Sedang', 'tinggi' => 'Tinggi'] as $v => $l)
                            <option value="{{ $v }}" @selected(old('penilaian_pengurus', $mustahik->penilaian_pengurus) === $v)>{{ $l }}</option>
                        @endforeach
                    </select>
                    <p class="hint">Tidak memengaruhi skor maupun peringkat. Hanya dibandingkan dengan hasil sistem di Laporan kesesuaian. Kosongkan bila tidak ingin diuji.</p>
                </div>
            </div>
        </fieldset>

        <fieldset class="panel">
            <legend>Catatan (boleh dikosongkan)</legend>
            <div class="field">
                <label for="catatan">Catatan</label>
                <textarea id="catatan" name="catatan" rows="2">{{ old('catatan', $mustahik->catatan) }}</textarea>
            </div>
        </fieldset>

        <div class="actions">
            <button class="btn" type="submit">Simpan</button>
            <a class="btn secondary" href="{{ url('/mustahik') }}">Batal</a>
        </div>
    </form>
@endsection
