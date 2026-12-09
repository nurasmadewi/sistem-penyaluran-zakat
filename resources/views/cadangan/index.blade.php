@extends('layouts.app')
@section('title', 'Cadangan Data')
@section('content')
    <h1>Cadangan data</h1>
    <div class="alert warn" role="alert">
        <p><strong>Perhatian:</strong> berkas cadangan berisi data pribadi mustahik (nama, alamat, penghasilan). Simpan di tempat aman dan jangan dibagikan sembarangan.</p>
    </div>

    <div class="panel">
        <h2 style="margin-top:0">Simpan cadangan</h2>
        <p>Mengunduh satu berkas <code>.sqlite</code> berisi seluruh data. Lakukan secara berkala dan simpan di flashdisk.</p>
        <div class="actions"><a class="btn" href="{{ url('/cadangan/unduh') }}">Unduh cadangan</a></div>
    </div>

    <div class="panel" style="margin-top:1.5rem">
        <h2 style="margin-top:0">Pulihkan dari cadangan</h2>
        <p>Data yang sekarang akan <strong>diganti</strong> dengan isi cadangan. Salinan otomatis data sekarang disimpan lebih dulu di <code>{{ $folder }}</code>. Setelah pulih, Anda harus masuk ulang.</p>
        <form method="POST" action="{{ url('/cadangan/pulihkan') }}" enctype="multipart/form-data" class="stack"
              data-confirm="Ganti seluruh data sekarang dengan isi berkas cadangan?">
            @csrf
            <label for="berkas" style="margin-top:0">Berkas cadangan (.sqlite)</label>
            <input type="file" id="berkas" name="berkas" required>
            <div class="actions"><button class="btn danger" type="submit">Pulihkan data</button></div>
        </form>
    </div>
@endsection
