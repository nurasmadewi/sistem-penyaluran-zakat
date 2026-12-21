<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Beranda') — SPK Zakat Masjid Al Muhajirin</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%230f5132'/%3E%3Cpath d='M16 6c-3.5 3.2-6 6-6 9.5V24h12v-8.5C22 12 19.5 9.2 16 6zm0 11a2.5 2.5 0 0 1 2.5 2.5V24h-5v-4.5A2.5 2.5 0 0 1 16 17z' fill='%23fff'/%3E%3C/svg%3E">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script src="{{ asset('js/app.js') }}" defer></script>
    <script src="{{ asset('js/skor.js') }}" defer></script>
</head>
<body class="{{ auth()->check() ? 'auth-page' : 'guest-page' }}">
<a class="skip" href="#isi">Lewati ke isi halaman</a>
<div class="shell{{ auth()->check() ? ' has-side' : '' }}">
@if(auth()->check())
<header class="topbar">
    <div class="topbar-in">
        <div class="topbar-row">
            <a class="brand" href="{{ url('/') }}">
                <span>SPK Zakat Al Muhajirin</span>
            </a>
        </div>
        <nav class="nav" aria-label="Menu utama">
            <a class="btn secondary" href="{{ url('/') }}" @if(request()->is('/')) aria-current="page" @endif>Beranda</a>
            @if(auth()->user()->hasRole('sekretaris', 'bidang_sosial'))
                <a class="btn secondary" href="{{ url('/mustahik') }}" @if(request()->is('mustahik*')) aria-current="page" @endif>Mustahik</a>
            @endif
            <a class="btn secondary" href="{{ url('/periode') }}" @if(request()->is('periode*', 'penilaian*')) aria-current="page" @endif>Periode</a>
            @if(auth()->user()->hasRole('sekretaris'))
                <a class="btn secondary" href="{{ url('/aturan') }}" @if(request()->is('aturan*')) aria-current="page" @endif>Aturan Fuzzy</a>
                <a class="btn secondary" href="{{ url('/pengguna') }}" @if(request()->is('pengguna*')) aria-current="page" @endif>Pengguna</a>
                <a class="btn secondary" href="{{ url('/cadangan') }}" @if(request()->is('cadangan*')) aria-current="page" @endif>Cadangan</a>
            @endif
            <a class="btn secondary" href="{{ url('/kata-sandi') }}" @if(request()->is('kata-sandi*')) aria-current="page" @endif>Kata sandi</a>
            <form method="POST" action="{{ url('/logout') }}">
                @csrf
                <button type="submit" class="btn secondary">Keluar ({{ auth()->user()->roleLabel() }})</button>
            </form>
        </nav>
    </div>
</header>
@endif
<div class="main-col">
<main class="container" id="isi">
    @if(session('status'))
        <div class="alert ok" role="status"><strong>Berhasil.</strong> {{ session('status') }}</div>
    @endif
    @if($errors->any() && !request()->is('login'))
        <div class="alert error" role="alert">
            <strong>Perlu diperbaiki:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    @yield('content')
</main>
@if(auth()->check())
<footer class="foot">Sistem pendukung keputusan: keputusan akhir penyaluran zakat tetap ada pada pengurus.</footer>
@endif
</div>
</div>
</body>
</html>
