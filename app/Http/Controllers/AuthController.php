<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public const EMAIL = 'pengurus@masjidalmuhajirin.com';

    public function setupForm()
    {
        if (User::query()->exists()) {
            return redirect('/login');
        }

        return view('auth.setup');
    }

    public function setup(Request $request)
    {
        if (User::query()->exists()) {
            return redirect('/login');
        }
        $data = $request->validate([
            'name' => ['nullable', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:150'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
        $user = User::create([
            'name' => ($data['name'] ?? null) ?: 'Sekretaris',
            'email' => ($data['email'] ?? null) ?: self::EMAIL,
            'role' => 'sekretaris',
            'password' => $data['password'],
        ]);
        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/');
    }

    public function loginForm()
    {
        if (! User::query()->exists()) {
            return redirect('/setup');
        }
        if (Auth::check()) {
            return redirect('/');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        if (! User::query()->exists()) {
            return redirect('/setup');
        }
        $data = $request->validate([
            'email' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);
        if (! Auth::attempt($data)) {
            // satu pesan untuk email maupun sandi salah, agar email terdaftar tidak bisa ditebak
            return back()->withErrors(['password' => 'Email atau kata sandi salah.'])->onlyInput('email');
        }
        $request->session()->regenerate();

        return redirect('/');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    public function profilForm(Request $request)
    {
        return view('auth.profil', ['user' => $request->user()]);
    }

    public function profil(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users')->ignore($user->id)],
            'password_lama' => ['nullable', 'string'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ], [], ['name' => 'Nama', 'password' => 'Kata sandi baru']);
        // email dan kata sandi adalah kunci masuk: harus dibuktikan dengan kata sandi lama
        $perluBukti = ($data['password'] ?? null) || $data['email'] !== $user->email;
        if ($perluBukti && ! Hash::check($data['password_lama'] ?? '', $user->password)) {
            return back()->withErrors(['password_lama' => 'Kata sandi lama salah.'])->onlyInput('name', 'email');
        }
        if ($perluBukti) {
            // hash diganti, sehingga sesi di perangkat lain tidak berlaku lagi
            Auth::logoutOtherDevices($data['password_lama']);
            $request->session()->regenerate();
        }
        // peran sengaja tidak diambil dari formulir
        $user->update(array_filter([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'] ?? null,
        ]));

        return redirect('/profil')->with('status', 'Profil disimpan.');
    }
}
