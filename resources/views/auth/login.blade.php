@extends('layouts.app')
@section('title', 'Masuk Pengurus')
@section('content')
    <div class="auth-split">
        <div class="auth-left">
            <div class="auth-header">
                <p class="auth-kicker">Masjid Al Muhajirin Cibubur</p>
                <h1>Selamat datang</h1>
                <p class="auth-sub">{{ config('zakat.cakupan') }}. Masuk dengan akun pengurus.</p>
            </div>
            <form method="POST" action="{{ url('/login') }}" class="auth-form" data-login-form novalidate>
                @csrf
                <div class="auth-field @error('email') has-error @enderror">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="nama@masjidalmuhajirin.com" autofocus>
                    @error('email')<p class="field-error">{{ $message }}</p>@enderror
                    <p class="field-error" data-error-for="email" hidden></p>
                </div>
                <div class="auth-field @error('password') has-error @enderror">
                    <label for="password">Kata sandi</label>
                    <div class="pw-wrap">
                        <input type="password" data-password id="password" name="password" required autocomplete="current-password" placeholder="Masukkan kata sandi">
                        <button type="button" class="pw-toggle" data-toggle-password aria-label="Tampilkan kata sandi">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                    @error('password')<p class="field-error">{{ $message }}</p>@enderror
                    <p class="field-error" data-error-for="password" hidden></p>
                </div>
                <button class="auth-submit" type="submit" data-login-submit>Masuk</button>
            </form>
            <p class="auth-publik">Calon penerima zakat: <a href="{{ url('/daftar') }}">Daftar</a> atau <a href="{{ url('/cek') }}">Cek status</a></p>
            <p class="auth-note">&copy; {{ date('Y') }} Masjid Al Muhajirin Cibubur. Hak cipta dilindungi.</p>
        </div>
        <div class="auth-visual" aria-hidden="true">
            <img src="{{ asset('images/masjid.jpg') }}" alt="Masjid Al Muhajirin Cibubur">
            <div class="auth-visual-overlay">
                <div class="auth-visual-caption">
                    <strong>Penyaluran Zakat Tepat Sasaran</strong>
                    <span>Transparan, objektif, dan terukur untuk mustahik yang membutuhkan.</span>
                </div>
            </div>
        </div>
    </div>
@endsection
