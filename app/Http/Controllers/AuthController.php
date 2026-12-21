<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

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
        if (! User::query()->where('email', $data['email'])->exists()) {
            return back()->withErrors(['email' => 'Email tidak terdaftar pada sistem.'])->withInput();
        }
        if (! Auth::attempt($data)) {
            return back()->withErrors(['password' => 'Kata sandi yang Anda masukkan salah.'])->withInput();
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

    public function gantiForm()
    {
        return view('auth.ganti');
    }

    public function ganti(Request $request)
    {
        $data = $request->validate([
            'password_lama' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
        $user = $request->user();
        if (! Hash::check($data['password_lama'], $user->password)) {
            return back()->withErrors(['password_lama' => 'Kata sandi lama salah.']);
        }
        $user->update(['password' => $data['password']]);

        return redirect('/kata-sandi')->with('status', 'Kata sandi berhasil diganti.');
    }
}
