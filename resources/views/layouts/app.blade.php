<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Beranda') Sistem Penyaluran Zakat Masjid Al Muhajirin</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
    <script src="{{ asset('js/app.js') }}?v={{ filemtime(public_path('js/app.js')) }}" defer></script>
    <script src="{{ asset('js/skor.js') }}?v={{ filemtime(public_path('js/skor.js')) }}" defer></script>
</head>
<body class="{{ auth()->check() || request()->is('daftar', 'cek') ? 'auth-page' : 'guest-page' }}">
<a class="skip" href="#isi">Lewati ke isi halaman</a>
<div class="shell{{ auth()->check() ? ' has-side' : '' }}">
@if(auth()->check())
@php
    $u = auth()->user();
    // [judul, url, pola aktif, peran (null = semua), ikon]
    $menu = [
        ['Beranda', '/', '/', null, '<path d="M3 11 12 4l9 7M5 10v10h14V10"/>'],
        ['Mustahik', '/mustahik', 'mustahik*', ['sekretaris'], '<circle cx="9" cy="8" r="3.5"/><path d="M3 20c0-3.5 2.7-6 6-6s6 2.5 6 6M16 5a3 3 0 0 1 0 6M17 14c2.4.6 4 2.8 4 6"/>'],
        ['Periode', '/periode', ['periode*', 'penilaian*'], null, '<rect x="4" y="5" width="16" height="15" rx="2"/><path d="M4 10h16M8 3v4M16 3v4"/>'],
        ['Laporan', '/laporan', 'laporan', null, '<path d="M7 3h8l4 4v14H7zM15 3v4h4M10 12h6M10 16h6"/>'],
        ['Aturan Fuzzy', '/aturan', 'aturan*', ['sekretaris'], '<path d="M9 6h11M9 12h11M9 18h11M4 6h.01M4 12h.01M4 18h.01"/>'],
        ['Himpunan Fuzzy', '/himpunan', 'himpunan*', ['sekretaris'], '<path d="M3 19h18M3 17 8 7l4 10 4-10 5 10"/>'],
        ['Database', '/database', 'database', ['sekretaris'], '<ellipse cx="12" cy="6" rx="8" ry="3"/><path d="M4 6v12c0 1.7 3.6 3 8 3s8-1.3 8-3V6M4 12c0 1.7 3.6 3 8 3s8-1.3 8-3"/>'],
        ['Pengguna', '/pengguna', 'pengguna*', ['sekretaris'], '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-6 8-6s8 2 8 6"/>'],
    ];
@endphp
<header class="topbar">
    <div class="topbar-in">
        <a class="brand" href="{{ url('/') }}">
            <span>Sistem Penyaluran Zakat<small>Al Muhajirin Cibubur</small></span>
        </a>
        <nav class="nav" aria-label="Menu utama">
            @php $grup = null; @endphp
            @foreach($menu as [$judul, $href, $pola, $peran, $ikon])
                @if($peran === null || $u->hasRole(...$peran))
                    @php $baru = in_array($href, ['/', '/mustahik', '/periode', '/laporan']) ? 'Menu utama' : 'Pengaturan'; @endphp
                    @if($baru !== $grup)
                        <p class="nav-grup">{{ $grup = $baru }}</p>
                    @endif
                    <a class="btn secondary" href="{{ url($href) }}" @if(request()->is(...(array) $pola)) aria-current="page" @endif>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $ikon !!}</svg>
                        {{ $judul }}
                    </a>
                @endif
            @endforeach
        </nav>
        <div class="side-user">
            <div class="side-who">
                <span class="avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($u->name, 0, 1)) }}</span>
                <div><strong>{{ $u->name }}</strong><span>{{ $u->roleLabel() }}</span></div>
            </div>
            <div class="links">
                <a class="side-link" href="{{ url('/profil') }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-6 8-6s8 2 8 6"/></svg>
                    Profil
                </a>
                <form method="POST" action="{{ url('/logout') }}">
                    @csrf
                    <button type="submit" class="side-link">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 4H5v16h4M15 8l4 4-4 4M19 12H9"/></svg>
                        Keluar
                    </button>
                </form>
            </div>
        </div>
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
