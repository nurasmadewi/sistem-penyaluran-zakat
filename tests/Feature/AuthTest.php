<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    private function buatPengurus(string $sandi = 'rahasia123'): User
    {
        return User::create([
            'name' => 'Pengurus',
            'email' => 'pengurus@masjid.local',
            'password' => $sandi,
        ]);
    }

    public function test_belum_ada_pengguna_diarahkan_ke_setup(): void
    {
        $this->get('/')->assertRedirect('/setup');
        $this->get('/login')->assertRedirect('/setup');
    }

    public function test_setup_menolak_sandi_pendek_dan_menerima_sandi_valid(): void
    {
        $this->post('/setup', ['password' => 'pendek', 'password_confirmation' => 'pendek'])
            ->assertSessionHasErrors('password');
        $this->assertSame(0, User::count());

        $this->post('/setup', ['password' => 'rahasia123', 'password_confirmation' => 'rahasia123'])
            ->assertRedirect('/');
        $this->assertSame(1, User::count());
        $this->assertAuthenticated();
    }

    public function test_setup_tidak_bisa_dipakai_lagi_setelah_ada_pengguna(): void
    {
        $this->buatPengurus();
        $this->get('/setup')->assertRedirect('/login');
        $this->post('/setup', ['password' => 'barusandi1', 'password_confirmation' => 'barusandi1'])
            ->assertRedirect('/login');
        $this->assertSame(1, User::count());
        $this->assertTrue(Hash::check('rahasia123', User::first()->password));
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->buatPengurus();
        $this->get('/')->assertRedirect('/login');
    }

    public function test_sandi_salah_ditolak_dan_sandi_benar_masuk(): void
    {
        $this->buatPengurus();
        $this->post('/login', ['email' => 'pengurus@masjid.local', 'password' => 'salah'])
            ->assertSessionHasErrors('password');
        $this->assertGuest();

        $this->post('/login', ['email' => 'pengurus@masjid.local', 'password' => 'rahasia123'])->assertRedirect('/');
        $this->assertAuthenticated();
        $this->get('/')->assertOk();
    }

    public function test_login_dibatasi_setelah_lima_kali_gagal(): void
    {
        $this->buatPengurus();
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['email' => 'pengurus@masjid.local', 'password' => 'salah']);
        }
        $this->post('/login', ['email' => 'pengurus@masjid.local', 'password' => 'rahasia123'])->assertStatus(429);
        $this->assertGuest();
    }

    public function test_keluar_mengakhiri_sesi(): void
    {
        $user = $this->buatPengurus();
        $this->actingAs($user)->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_ganti_kata_sandi_butuh_sandi_lama(): void
    {
        $user = $this->buatPengurus();
        $this->actingAs($user)->post('/profil', ['name' => $user->name, 'email' => $user->email,
            'password_lama' => 'keliru',
            'password' => 'sandibaru99',
            'password_confirmation' => 'sandibaru99',
        ])->assertSessionHasErrors('password_lama');

        $this->actingAs($user)->post('/profil', ['name' => $user->name, 'email' => $user->email,
            'password_lama' => 'rahasia123',
            'password' => 'sandibaru99',
            'password_confirmation' => 'sandibaru99',
        ])->assertRedirect('/profil');
        $this->assertTrue(Hash::check('sandibaru99', $user->fresh()->password));
    }

    public function test_perintah_reset_password_mengganti_sandi(): void
    {
        $this->buatPengurus();
        $this->artisan('zakat:reset-password', ['--password' => 'sandidarurat1'])->assertSuccessful();
        $this->assertTrue(Hash::check('sandidarurat1', User::first()->password));
    }

    public function test_reset_password_menolak_sandi_pendek(): void
    {
        $this->buatPengurus();
        $this->artisan('zakat:reset-password', ['--password' => 'pendek'])->assertFailed();
        $this->assertTrue(Hash::check('rahasia123', User::first()->password));
    }

    public function test_profil_mengubah_nama_dan_email_tetapi_bukan_peran(): void
    {
        $user = \App\Models\User::factory()->create(['role' => 'bendahara', 'password' => 'rahasia123']);
        $kirim = ['name' => 'Nama Baru', 'email' => 'baru@contoh.test', 'role' => 'sekretaris'];

        $this->actingAs($user)->post('/profil', $kirim)->assertSessionHasErrors('password_lama');
        $this->post('/profil', $kirim + ['password_lama' => 'rahasia123'])->assertRedirect('/profil');

        $user->refresh();
        $this->assertSame(['Nama Baru', 'baru@contoh.test', 'bendahara'], [$user->name, $user->email, $user->role]);
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('rahasia123', $user->password));
    }

    public function test_sesi_dengan_kata_sandi_lama_ditolak(): void
    {
        $user = \App\Models\User::factory()->create();

        $this->actingAs($user)->withSession(['password_hash_web' => 'hash-lama'])
            ->get('/profil')->assertRedirect('/login');
    }
}
