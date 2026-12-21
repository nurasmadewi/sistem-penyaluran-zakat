@extends('layouts.app')
@section('title', 'Cadangan Data')
@section('content')
    <h1>Cadangan data</h1>
    <p class="muted">Berkas cadangan berisi data pribadi mustahik. Simpan di tempat aman.</p>

    <div class="dua">
        <section class="card">
            <h2>Simpan cadangan</h2>
            <p>Unduh seluruh data dalam satu berkas. Lakukan secara berkala.</p>
            <a class="btn" href="{{ url('/cadangan/unduh') }}">Unduh cadangan</a>
        </section>
        <section class="card">
            <h2>Pulihkan data</h2>
            <p>Data sekarang <strong>diganti</strong> dengan isi berkas. Salinan data sekarang disimpan otomatis di <code>{{ $folder }}</code>, lalu Anda masuk ulang.</p>
            <form method="POST" action="{{ url('/cadangan/pulihkan') }}" enctype="multipart/form-data"
                  data-confirm="Ganti seluruh data sekarang dengan isi berkas cadangan?">
                @csrf
                <input type="file" name="berkas" required aria-label="Berkas cadangan (.sqlite)">
                <div class="actions"><button class="btn danger" type="submit">Pulihkan</button></div>
            </form>
        </section>
    </div>
@endsection
