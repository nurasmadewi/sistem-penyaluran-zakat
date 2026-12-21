@extends('layouts.app')
@section('title', 'Verifikasi Mustahik')
@section('content')
    <h1>Verifikasi: {{ $mustahik->nama }}</h1>
    <p class="muted">Data dari pendaftar tidak bisa diubah. Periksa berkas, lalu isi penilaian.</p>
    @php $unggahan = $mustahik->berkasAda(); @endphp
    <form method="POST" action="{{ url('/mustahik/'.$mustahik->id) }}" class="stack isian">
        @csrf @method('PUT')

        <section class="bagian" aria-labelledby="b1">
            <header><span aria-hidden="true">1</span><div><h2 id="b1">Data pendaftar</h2></div></header>
            <dl class="data">
                @foreach([
                    'Nama' => $mustahik->nama,
                    'Tanggal lahir' => $mustahik->tanggal_lahir ? $mustahik->tanggal_lahir->format('d/m/Y').' ('.$mustahik->tanggal_lahir->age.' tahun)' : '-',
                    'Alamat' => $mustahik->alamat ?: '-',
                    'Nomor HP' => $mustahik->hp ?: '-',
                    'Penghasilan per bulan' => 'Rp'.number_format($mustahik->penghasilan, 0, ',', '.'),
                    'Jumlah tanggungan' => $mustahik->tanggungan.' orang',
                    'Penerimaan uang' => $mustahik->rekening(),
                ] as $label => $isi)
                    <div><dt>{{ $label }}</dt><dd>{{ $isi }}</dd></div>
                @endforeach
            </dl>
        </section>

        <section class="bagian" aria-labelledby="b2">
            <header><span aria-hidden="true">2</span><div><h2 id="b2">Berkas</h2><p>Centang yang sudah cocok. SKTM boleh menyusul.</p></div></header>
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
            </ul>
        </section>

        <section class="bagian" aria-labelledby="b3">
            <header><span aria-hidden="true">3</span><div><h2 id="b3">Yang dinilai</h2><p>Hanya 4 hal ini yang menentukan urutan penerima.</p></div></header>
            <dl class="data">
                <div><dt>1. Penghasilan (dari pendaftar)</dt><dd>Rp{{ number_format($mustahik->penghasilan, 0, ',', '.') }}</dd></div>
                <div><dt>2. Tanggungan (dari pendaftar)</dt><dd>{{ $mustahik->tanggungan }} orang</dd></div>
            </dl>
            <p class="muted likert">3 dan 4 diisi pengurus. Makin kecil angkanya, makin didahulukan.</p>
            @include('mustahik._skala')
        </section>

        <section class="bagian" aria-labelledby="b4">
            <header><span aria-hidden="true">4</span><div><h2 id="b4">Hanya dicatat</h2><p>Tidak memengaruhi urutan.</p></div></header>
            <fieldset class="field">
                <legend>Golongan</legend>
                <div class="pilih">
                    @foreach(['fakir' => ['Fakir', 'Tidak punya penghasilan layak'], 'miskin' => ['Miskin', 'Punya penghasilan, belum cukup']] as $v => [$l, $ket])
                        <label><input type="radio" name="golongan" value="{{ $v }}" required @checked(old('golongan', $mustahik->golongan) === $v)><span><b>{{ $l }}</b><small>{{ $ket }}</small></span></label>
                    @endforeach
                </div>
            </fieldset>
            @include('mustahik._status_rumah')
            <div class="form-grid likert">
                <div class="field">
                    <label for="penilaian_pengurus">Tingkat prioritas menurut pengurus (boleh kosong)</label>
                    <select id="penilaian_pengurus" name="penilaian_pengurus">
                        <option value="">Tidak diisi</option>
                        @foreach(['rendah' => 'Rendah', 'sedang' => 'Sedang', 'tinggi' => 'Tinggi'] as $v => $l)
                            <option value="{{ $v }}" @selected(old('penilaian_pengurus', $mustahik->penilaian_pengurus) === $v)>{{ $l }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="catatan">Catatan (boleh kosong)</label>
                    <textarea id="catatan" name="catatan" rows="2">{{ old('catatan', $mustahik->catatan) }}</textarea>
                </div>
            </div>
            <ul class="periksa">
                <li class="akhir"><label><input type="checkbox" name="terdata" value="1" @checked(old('terdata'))> <b>Data sudah diperiksa dan sesuai</b></label></li>
            </ul>
        </section>

        <div class="simpan">
            <a class="btn secondary" href="{{ url('/mustahik') }}">Batal</a>
            <button class="btn" type="submit">Simpan verifikasi</button>
        </div>
    </form>
@endsection
