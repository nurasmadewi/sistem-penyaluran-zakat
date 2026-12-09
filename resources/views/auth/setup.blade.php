@extends('layouts.app')
@section('title', 'Buat Kata Sandi')
@section('content')
    <h1>Selamat datang</h1>
    <p>Ini pertama kali aplikasi dipakai. Buat kata sandi untuk pengurus. Catat dan simpan baik-baik.</p>
    <form method="POST" action="{{ url('/setup') }}" class="stack">
        @csrf
        <label for="password">Kata sandi (minimal 8 karakter)</label>
        <input type="password" id="password" name="password" required minlength="8" autofocus>
        <label for="password_confirmation">Ulangi kata sandi</label>
        <input type="password" id="password_confirmation" name="password_confirmation" required>
        <p><button class="btn" type="submit">Simpan dan masuk</button></p>
    </form>
@endsection
