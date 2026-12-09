<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Beranda') - SPK Zakat Al Muhajirin</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<header class="topbar">
    <div class="brand">SPK Zakat Al Muhajirin</div>
    @if(auth()->check())
    <nav>
        <a href="{{ url('/') }}">Beranda</a>
        <a href="{{ url('/mustahik') }}">Mustahik</a>
        <a href="{{ url('/periode') }}">Periode</a>
        <a href="{{ url('/cadangan') }}">Cadangan</a>
        <a href="{{ url('/kata-sandi') }}">Kata sandi</a>
        <form method="POST" action="{{ url('/logout') }}" class="inline">
            @csrf
            <button type="submit" class="link">Keluar</button>
        </form>
    </nav>
    @endif
</header>
<main class="container">
    @if(session('status'))
        <div class="alert ok">{{ session('status') }}</div>
    @endif
    @if($errors->any())
        <div class="alert error">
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
</body>
</html>
