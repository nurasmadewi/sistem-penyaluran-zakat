<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HalamanTest extends TestCase
{
    use RefreshDatabase;

    /** Semua halaman utama terbuka tanpa error untuk kedua akun. */
    public function test_semua_halaman_terbuka(): void
    {
        $periode = \App\Models\Periode::create(['nama' => 'P']);
        $halaman = [
            'sekretaris' => ['/', '/mustahik', '/periode', "/periode/{$periode->id}", '/laporan', '/mustahik?q[]=x&status[]=x&golongan[]=x', "/periode/{$periode->id}?lihat[]=x", '/aturan', '/himpunan', '/pengguna', '/profil'],
            'bendahara' => ['/', '/periode', "/periode/{$periode->id}", '/laporan', '/profil'],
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
