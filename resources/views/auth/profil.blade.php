@extends('layouts.app')
@section('title', 'Profil')
@section('content')
    <div class="profil">
        <header>
            <span class="inisial" aria-hidden="true">{{ strtoupper(mb_substr($user->name, 0, 1)) }}</span>
            <div>
                <h1>{{ $user->name }}</h1>
                <span class="badge rendah">{{ $user->roleLabel() }}</span>
            </div>
        </header>

        <form method="POST" action="{{ url('/profil') }}" class="stack">
            @csrf
            <div class="dua">
                <section class="card">
                    <h2>Data akun</h2>
                    <label for="name">Nama</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required maxlength="100">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                    <label for="role">Peran</label>
                    <input type="text" id="role" value="{{ $user->roleLabel() }}" disabled>
                </section>
                <section class="card">
                    <h2>Kata sandi</h2>
                    <label for="password_lama">Kata sandi lama</label>
                    <input type="password" data-password id="password_lama" name="password_lama" autocomplete="current-password">
                    <label for="password">Kata sandi baru (min. 8)</label>
                    <input type="password" data-password id="password" name="password" minlength="8" autocomplete="new-password">
                    <label for="password_confirmation">Ulangi kata sandi baru</label>
                    <input type="password" data-password id="password_confirmation" name="password_confirmation" autocomplete="new-password">
                    <label class="check"><input type="checkbox" data-show-password> Tampilkan kata sandi</label>
                    <p class="hint">Kosongkan jika tidak diganti. Kata sandi lama wajib diisi bila mengganti email atau kata sandi.</p>
                </section>
            </div>
            <div class="actions" style="justify-content:flex-end"><button class="btn" type="submit">Simpan perubahan</button></div>
        </form>
    </div>
@endsection
