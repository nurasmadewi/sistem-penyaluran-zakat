@extends('layouts.app')
@section('title', 'Kelola Pengguna')
@section('content')
    <h1>Kelola pengguna</h1>
    <p class="muted">Sekretaris dapat menambahkan akun pengurus sesuai perannya (Bidang Sosial, Ketua, Bendahara, atau Sekretaris).</p>

    <div class="panel">
        <h2 style="margin-top:0">Tambah pengguna baru</h2>
        <form method="POST" action="{{ url('/pengguna') }}" class="stack">
            @csrf
            <div class="form-grid">
                <div class="field">
                    <label for="name">Nama</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required>
                </div>
                <div class="field">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="contoh@masjid.local">
                </div>
                <div class="field">
                    <label for="role">Peran</label>
                    <select id="role" name="role">
                        @foreach($roles as $k => $label)
                            <option value="{{ $k }}" @selected(old('role') === $k)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="password">Kata sandi (min. 8 karakter)</label>
                    <input type="password" id="password" name="password" required minlength="8">
                </div>
            </div>
            <div class="actions"><button class="btn" type="submit">Tambah pengguna</button></div>
        </form>
    </div>

    <h2>Daftar pengguna</h2>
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
                                <button class="btn danger" type="submit">Hapus</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
