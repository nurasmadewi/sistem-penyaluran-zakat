@extends('layouts.app')
@section('title', 'Masuk')
@section('content')
    <div class="narrow panel">
        <h1>Masuk</h1>
        <form method="POST" action="{{ url('/login') }}" class="stack">
            @csrf
            <label for="password">Kata sandi</label>
            <input type="password" data-password id="password" name="password" required autocomplete="current-password" autofocus>
            <label class="check"><input type="checkbox" data-show-password> Tampilkan kata sandi</label>
            <div class="actions"><button class="btn" type="submit">Masuk</button></div>
        </form>
    </div>
@endsection
