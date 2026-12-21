@extends('layouts.app')
@section('title', 'Profil')
@section('content')
    <div class="narrow panel">
        <h1>Profil</h1>
        <form method="POST" action="{{ url('/profil') }}" class="stack">
            @csrf
            <label for="name">Nama</label>
            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required maxlength="100">
            <label for="role">Peran</label>
            <input type="text" id="role" value="{{ $user->roleLabel() }}" readonly disabled>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required>

            <h2>Ganti kata sandi</h2>
            <p class="hint">Kosongkan jika tidak diganti. Kata sandi lama wajib diisi bila mengganti email atau kata sandi.</p>
            <label for="password_lama">Kata sandi lama</label>
            <input type="password" data-password id="password_lama" name="password_lama" autocomplete="current-password">
            <label for="password">Kata sandi baru (minimal 8 karakter)</label>
            <input type="password" data-password id="password" name="password" minlength="8" autocomplete="new-password">
            <label for="password_confirmation">Ulangi kata sandi baru</label>
            <input type="password" data-password id="password_confirmation" name="password_confirmation" autocomplete="new-password">
            <label class="check"><input type="checkbox" data-show-password> Tampilkan kata sandi</label>
            <div class="actions"><button class="btn" type="submit">Simpan</button></div>
        </form>
    </div>
@endsection
