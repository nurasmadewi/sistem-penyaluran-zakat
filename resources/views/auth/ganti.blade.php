@extends('layouts.app')
@section('title', 'Ganti Kata Sandi')
@section('content')
    <div class="narrow panel">
        <h1>Ganti kata sandi</h1>
        <form method="POST" action="{{ url('/kata-sandi') }}" class="stack">
            @csrf
            <label for="password_lama">Kata sandi lama</label>
            <input type="password" data-password id="password_lama" name="password_lama" required autocomplete="current-password">
            <label for="password">Kata sandi baru (minimal 8 karakter)</label>
            <input type="password" data-password id="password" name="password" required minlength="8" autocomplete="new-password">
            <label for="password_confirmation">Ulangi kata sandi baru</label>
            <input type="password" data-password id="password_confirmation" name="password_confirmation" required autocomplete="new-password">
            <label class="check"><input type="checkbox" data-show-password> Tampilkan kata sandi</label>
            <div class="actions"><button class="btn" type="submit">Simpan</button></div>
        </form>
    </div>
@endsection
