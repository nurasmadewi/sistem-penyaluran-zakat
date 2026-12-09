@extends('layouts.app')
@section('title', 'Cadangan Data')
@section('content')
    <h1>Cadangan Data</h1>
    <div class="alert error">
        Berkas cadangan berisi data pribadi mustahik (nama, alamat, penghasilan). Simpan di tempat aman
        dan jangan dibagikan sembarangan.
    </div>

    <h2>1. Simpan cadangan</h2>
    <p>Mengunduh satu berkas <code>.sqlite</code> berisi seluruh data. Lakukan secara berkala dan simpan di flashdisk.</p>
    <p><a class="btn" href="{{ url('/cadangan/unduh') }}">Unduh cadangan</a></p>

    <h2>2. Pulihkan dari cadangan</h2>
    <p>Data yang sekarang akan <strong>diganti</strong> dengan isi cadangan. Salinan otomatis data sekarang disimpan lebih dulu di
       <code>{{ $folder }}</code>. Setelah pulih, Anda harus masuk ulang.</p>
    <form method="POST" action="{{ url('/cadangan/pulihkan') }}" enctype="multipart/form-data" class="stack"
          onsubmit="return confirm('Ganti seluruh data sekarang dengan isi berkas cadangan?')">
        @csrf
        <label for="berkas">Berkas cadangan (.sqlite)</label>
        <input type="file" id="berkas" name="berkas" required>
        <p><button class="btn danger" type="submit">Pulihkan data</button></p>
    </form>
@endsection
