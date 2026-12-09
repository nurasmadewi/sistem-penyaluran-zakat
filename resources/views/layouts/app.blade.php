<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Beranda') - SPK Zakat Al Muhajirin</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http%3A//www.w3.org/2000/svg' viewBox='0 0 40 40'%3E%3Ccircle cx='20' cy='20' r='19' fill='%230f5132'/%3E%3Ccircle cx='18' cy='20' r='10' fill='%23fff'/%3E%3Ccircle cx='22' cy='20' r='8.5' fill='%230f5132'/%3E%3Cpath d='M28.5 12.5l1.3 2.7 3 .4-2.2 2.1.5 3-2.6-1.4-2.7 1.4.6-3-2.2-2.1 3-.4z' fill='%23fff'/%3E%3C/svg%3E">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script src="{{ asset('js/app.js') }}" defer></script>
    <script src="{{ asset('js/skor.js') }}" defer></script>
</head>
<body>
<a class="skip" href="#isi">Lewati ke isi halaman</a>
<div class="shell{{ auth()->check() ? ' has-side' : '' }}">
<header class="topbar">
    <div class="topbar-in">
        <div class="topbar-row">
            <a class="brand" href="{{ url('/') }}">
                <svg width="32" height="32" viewBox="0 0 40 40" aria-hidden="true"><circle cx="20" cy="20" r="19" fill="#0f5132"/><circle cx="18" cy="20" r="10" fill="#fff"/><circle cx="22" cy="20" r="8.5" fill="#0f5132"/><path d="M28.5 12.5l1.3 2.7 3 .4-2.2 2.1.5 3-2.6-1.4-2.7 1.4.6-3-2.2-2.1 3-.4z" fill="#fff"/></svg>
                <span>SPK Zakat Al Muhajirin</span>
            </a>
        </div>
        @if(auth()->check())
        <nav class="nav" aria-label="Menu utama">
            <a class="btn secondary" href="{{ url('/') }}" @if(request()->is('/')) aria-current="page" @endif>Beranda</a>
            <a class="btn secondary" href="{{ url('/mustahik') }}" @if(request()->is('mustahik*')) aria-current="page" @endif>Mustahik</a>
            <a class="btn secondary" href="{{ url('/periode') }}" @if(request()->is('periode*', 'penilaian*')) aria-current="page" @endif>Periode</a>
            <a class="btn secondary" href="{{ url('/cadangan') }}" @if(request()->is('cadangan*')) aria-current="page" @endif>Cadangan</a>
            <a class="btn secondary" href="{{ url('/kata-sandi') }}" @if(request()->is('kata-sandi*')) aria-current="page" @endif>Kata sandi</a>
            <form method="POST" action="{{ url('/logout') }}">
                @csrf
                <button type="submit" class="btn secondary">Keluar</button>
            </form>
        </nav>
        @endif
    </div>
</header>
<div class="main-col">
<main class="container" id="isi">
    @if(session('status'))
        <div class="alert ok" role="status"><strong>Berhasil.</strong> {{ session('status') }}</div>
    @endif
    @if($errors->any())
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
<footer class="foot">Sistem pendukung keputusan: keputusan akhir penyaluran zakat tetap ada pada pengurus.</footer>
</div>
</div>
</body>
</html>
