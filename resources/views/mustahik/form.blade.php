@extends('layouts.app')
@section('title', $mustahik->exists ? 'Ubah Mustahik' : 'Tambah Mustahik')
@section('content')
    <h1>{{ $mustahik->exists ? 'Ubah' : 'Tambah' }} Mustahik</h1>
    <form method="POST" action="{{ $mustahik->exists ? url('/mustahik/'.$mustahik->id) : url('/mustahik') }}" class="stack">
        @csrf
        @if($mustahik->exists) @method('PUT') @endif

        <label for="nama">Nama</label>
        <input type="text" id="nama" name="nama" value="{{ old('nama', $mustahik->nama) }}" required>

        <label for="alamat">Alamat</label>
        <textarea id="alamat" name="alamat" rows="2">{{ old('alamat', $mustahik->alamat) }}</textarea>

        <label for="golongan">Golongan</label>
        <select id="golongan" name="golongan">
            @foreach(['fakir' => 'Fakir', 'miskin' => 'Miskin'] as $v => $l)
                <option value="{{ $v }}" @selected(old('golongan', $mustahik->golongan) === $v)>{{ $l }}</option>
            @endforeach
        </select>

        <label for="penghasilan">Penghasilan per bulan (Rupiah)</label>
        <input type="text" inputmode="numeric" id="penghasilan" name="penghasilan" value="{{ old('penghasilan', $mustahik->penghasilan) }}" required>
        <div class="muted">Isi angka saja, misalnya 1000000. Isi 0 bila tidak berpenghasilan.</div>

        <label for="tanggungan">Jumlah tanggungan (orang)</label>
        <input type="number" id="tanggungan" name="tanggungan" min="0" max="50" value="{{ old('tanggungan', $mustahik->tanggungan ?? 0) }}" required>

        <label for="skor_tempat_tinggal">Skor kondisi tempat tinggal (0-100)</label>
        <input type="number" id="skor_tempat_tinggal" name="skor_tempat_tinggal" min="0" max="100" value="{{ old('skor_tempat_tinggal', $mustahik->skor_tempat_tinggal ?? 0) }}" required>
        <div class="muted">Dinilai pengurus dari kondisi bangunan, status kepemilikan, dan kelayakan. Semakin tinggi skor, semakin baik kondisinya (0 = sangat buruk, 100 = sangat baik).</div>

        <label for="penilaian_pengurus">Penilaian prioritas oleh pengurus (opsional)</label>
        <select id="penilaian_pengurus" name="penilaian_pengurus">
            <option value="">- belum dinilai -</option>
            @foreach(['rendah' => 'Rendah', 'sedang' => 'Sedang', 'tinggi' => 'Tinggi'] as $v => $l)
                <option value="{{ $v }}" @selected(old('penilaian_pengurus', $mustahik->penilaian_pengurus) === $v)>{{ $l }}</option>
            @endforeach
        </select>
        <div class="muted">Dipakai hanya untuk laporan kesesuaian sistem dengan penilaian pengurus.</div>

        <label for="catatan">Catatan</label>
        <textarea id="catatan" name="catatan" rows="2">{{ old('catatan', $mustahik->catatan) }}</textarea>

        <p>
            <button class="btn" type="submit">Simpan</button>
            <a class="btn secondary" href="{{ url('/mustahik') }}">Batal</a>
        </p>
    </form>
@endsection
