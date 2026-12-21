<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LayoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_login_dimuat_tanpa_aset_eksternal(): void
    {
        User::create(['name' => 'Pengurus', 'email' => 'pengurus@masjid.local', 'password' => 'rahasia123']);

        $response = $this->get('/login');

        $response->assertOk();
        $this->assertDoesNotMatchRegularExpression('#https?://(?!127\.0\.0\.1|localhost)#i', $response->getContent());
        $response->assertSee('Masjid Al Muhajirin Cibubur');
    }

    public function test_beranda_setelah_masuk_tanpa_aset_eksternal(): void
    {
        $user = User::create(['name' => 'Pengurus', 'email' => 'pengurus@masjid.local', 'password' => 'rahasia123']);

        $response = $this->actingAs($user)->get('/');

        $response->assertOk();
        $this->assertDoesNotMatchRegularExpression('#https?://(?!127\.0\.0\.1|localhost)#i', $response->getContent());
    }
}
