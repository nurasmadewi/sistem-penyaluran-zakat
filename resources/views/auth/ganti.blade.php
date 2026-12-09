@extends('layouts.app')
@section('title', 'Ganti Kata Sandi')
@section('content')
    <h1>Ganti kata sandi</h1>
    <form method="POST" action="{{ url('/kata-sandi') }}" class="stack">
        @csrf
        <label for="password_lama">Kata sandi lama</label>
        <input type="password" id="password_lama" name="password_lama" required>
        <label for="password">Kata sandi baru (minimal 8 karakter)</label>
        <input type="password" id="password" name="password" required minlength="8">
        <label for="password_confirmation">Ulangi kata sandi baru</label>
        <input type="password" id="password_confirmation" name="password_confirmation" required>
        <p><button class="btn" type="submit">Simpan</button></p>
    </form>
@endsection
