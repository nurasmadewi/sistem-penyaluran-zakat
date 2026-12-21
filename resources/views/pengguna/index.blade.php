@extends('layouts.app')
@section('title', 'Kelola Pengguna')
@section('content')
    <h1>Pengguna</h1>
    <p class="muted">Akun pengurus: Sekretaris (mengurus data dan penyaluran) dan Bendahara (mengisi keuangan).</p>

    <form method="POST" action="{{ url('/pengguna') }}" class="filter">
        @csrf
        <div>
            <label for="name">Nama</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required>
        </div>
        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
        </div>
        <div>
            <label for="role">Peran</label>
            <select id="role" name="role">
                @foreach($roles as $k => $label)
                    <option value="{{ $k }}" @selected(old('role') === $k)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="password">Kata sandi (min. 8)</label>
            <input type="password" id="password" name="password" required minlength="8">
        </div>
        <button class="btn" type="submit">Tambah</button>
    </form>

    <div class="table-wrap" tabindex="0">
        <table>
            <thead><tr><th class="num">No</th><th>Nama</th><th>Email</th><th>Peran</th><th>Tindakan</th></tr></thead>
            <tbody>
            @foreach($daftar as $u)
                <tr>
                    <td class="num">{{ $loop->iteration }}</td>
                    <td><strong>{{ $u->name }}</strong>@if($u->id === auth()->id()) <span class="badge">Anda</span>@endif</td>
                    <td>{{ $u->email }}</td>
                    <td>
                        <form method="POST" action="{{ url('/pengguna/'.$u->id) }}" class="inline-form">
                            @csrf @method('PUT')
                            <input type="hidden" name="name" value="{{ $u->name }}">
                            <select name="role" aria-label="Peran {{ $u->name }}">
                                @foreach($roles as $k => $label)
                                    <option value="{{ $k }}" @selected($u->role === $k)>{{ $label }}</option>
                                @endforeach
                            </select>
                            <input type="password" name="password" placeholder="Sandi baru (opsional)" style="max-width:11rem">
                            <button class="btn secondary" type="submit">Simpan</button>
                        </form>
                    </td>
                    <td class="aksi">
                        @if($u->id !== auth()->id())
                            <form method="POST" action="{{ url('/pengguna/'.$u->id) }}" class="table-form" data-confirm="Hapus pengguna {{ $u->name }}?">
                                @csrf @method('DELETE')
                                <button class="btn danger ikon" type="submit" title="Hapus" aria-label="Hapus {{ $u->name }}">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6M10 11v6M14 11v6"/></svg>
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
