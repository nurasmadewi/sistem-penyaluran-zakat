@extends('layouts.app')
@section('title', 'Masuk')
@section('content')
    <h1>Masuk</h1>
    <form method="POST" action="{{ url('/login') }}" class="stack">
        @csrf
        <label for="password">Kata sandi</label>
        <input type="password" id="password" name="password" required autofocus>
        <p><button class="btn" type="submit">Masuk</button></p>
    </form>
@endsection
