<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_sekretaris_melihat_tabel_tanpa_hash_kata_sandi(): void
    {
        $user = User::factory()->create(['role' => 'sekretaris', 'email' => 'lihat@contoh.test']);

        $this->actingAs($user)->get('/database?tabel=users')->assertOk()
            ->assertSee('lihat@contoh.test')->assertSee('disembunyikan')->assertDontSee($user->password);
        $this->get('/database?tabel=tidak_ada')->assertOk();
    }

    public function test_bendahara_boleh_tetapi_tamu_tidak(): void
    {
        $user = User::factory()->create(['role' => 'bendahara']);
        $this->get('/database')->assertRedirect('/login');
        $this->actingAs($user)->get('/database?tabel=users')->assertOk()->assertDontSee($user->password);
    }

    /** Semua halaman utama terbuka tanpa error untuk kedua akun. */
    public function test_semua_halaman_terbuka(): void
    {
        $periode = \App\Models\Periode::create(['nama' => 'P']);
        $halaman = [
            'sekretaris' => ['/', '/mustahik', '/periode', "/periode/{$periode->id}", '/laporan', '/database', '/mustahik?q[]=x&status[]=x&golongan[]=x', "/periode/{$periode->id}?lihat[]=x", '/aturan', '/himpunan', '/pengguna', '/profil'],
            'bendahara' => ['/', '/database', '/periode', "/periode/{$periode->id}", '/laporan', '/profil'],
        ];
        foreach (['penerima', 'kesesuaian', 'laporan', 'cetak'] as $l) {
            $halaman['sekretaris'][] = "/periode/{$periode->id}/$l";
            $halaman['bendahara'][] = "/periode/{$periode->id}/$l";
        }
        foreach ($halaman as $role => $daftar) {
            $this->actingAs(User::factory()->create(['role' => $role]));
            foreach ($daftar as $url) {
                $this->assertSame(200, $this->get($url)->status(), "$role $url");
            }
        }
    }
}
