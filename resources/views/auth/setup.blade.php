@extends('layouts.app')
@section('title', 'Buat Kata Sandi')
@section('content')
    <div class="narrow panel">
        <h1>Buat kata sandi</h1>
        <p>Ini pertama kali aplikasi dipakai. Buat kata sandi untuk pengurus, lalu catat dan simpan baik-baik.</p>
        <form method="POST" action="{{ url('/setup') }}" class="stack">
            @csrf
            <label for="password">Kata sandi (minimal 8 karakter)</label>
            <input type="password" data-password id="password" name="password" required minlength="8" autocomplete="new-password" autofocus>
            <label for="password_confirmation">Ulangi kata sandi</label>
            <input type="password" data-password id="password_confirmation" name="password_confirmation" required autocomplete="new-password">
            <label class="check"><input type="checkbox" data-show-password> Tampilkan kata sandi</label>
            <div class="actions"><button class="btn" type="submit">Simpan dan masuk</button></div>
        </form>
    </div>
@endsection
