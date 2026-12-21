@extends('layouts.app')
@section('title', 'Daftar Mustahik')
@section('content')
    <div class="publik">
    <h1>Pendaftaran penerima zakat</h1>
    <p class="muted">Masjid Al Muhajirin Cibubur. Status bisa dicek dengan nama dan tanggal lahir.</p>
    <form method="POST" action="{{ url('/daftar') }}" class="stack isian" enctype="multipart/form-data">
        @csrf
        <section class="bagian" aria-labelledby="b1">
            <header><span aria-hidden="true">1</span><div><h2 id="b1">Data diri</h2></div></header>
            <div class="form-grid">
                <div class="field">
                    <label for="nama">Nama lengkap</label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required maxlength="150" placeholder="Sesuai KTP">
                </div>
                <div class="field">
                    <label for="tanggal_lahir">Tanggal lahir</label>
                    <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required max="{{ now()->toDateString() }}">
                </div>
                <div class="field">
                    <label for="hp">Nomor HP (bila ada)</label>
                    <input type="text" inputmode="tel" id="hp" name="hp" value="{{ old('hp') }}" maxlength="20">
                </div>
                <div class="field wide">
                    <label for="alamat">Alamat</label>
                    <textarea id="alamat" name="alamat" rows="2" required placeholder="Jalan, nomor rumah, RT/RW">{{ old('alamat') }}</textarea>
                    <p class="hint">Beras zakat fitrah diantar ke alamat ini.</p>
                </div>
                <div class="field">
                    <label for="penghasilan">Penghasilan per bulan</label>
                    <div class="affix"><span>Rp</span><input type="text" inputmode="numeric" id="penghasilan" name="penghasilan" value="{{ old('penghasilan') }}" required data-rupiah="baca-penghasilan"></div>
                    <p class="hint">Isi 0 bila tidak berpenghasilan. <b id="baca-penghasilan" aria-live="polite"></b></p>
                </div>
                <div class="field">
                    <label for="tanggungan">Jumlah tanggungan</label>
                    <div class="affix"><input type="number" id="tanggungan" name="tanggungan" min="0" max="50" value="{{ old('tanggungan') }}" required><span>orang</span></div>
                </div>
            </div>
        </section>
        <section class="bagian" aria-labelledby="bu">
            <header><span aria-hidden="true">2</span><div><h2 id="bu">Unggah berkas</h2><p>Foto atau PDF, paling besar 5 MB per berkas. Hanya dibuka oleh pengurus.</p></div></header>
            <div class="form-grid">
                @foreach(\App\Models\Mustahik::BERKAS as $jenis => $nama)
                    <div class="field">
                        <label for="berkas_{{ $jenis }}">{{ $nama }}{{ $jenis === 'sktm' ? ' (bila ada)' : '' }}</label>
                        <input type="file" id="berkas_{{ $jenis }}" name="berkas_{{ $jenis }}" accept=".jpg,.jpeg,.png,.pdf" @required($jenis !== 'sktm')>
                    </div>
                @endforeach
            </div>
        </section>
        <section class="bagian" aria-labelledby="b2">
            <header><span aria-hidden="true">3</span><div><h2 id="b2">Penerimaan uang</h2><p>Untuk zakat maal. Zakat fitrah berupa beras diantar ke alamat.</p></div></header>
            @include('mustahik._rekening', ['mustahik' => null])
        </section>
        <div class="simpan">
            <a class="btn secondary" href="{{ url('/login') }}">Kembali</a>
            <button class="btn" type="submit">Kirim pendaftaran</button>
        </div>
    </form>
    </div>
@endsection
