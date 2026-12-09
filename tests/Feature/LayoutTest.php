<?php

namespace Tests\Feature;

use Tests\TestCase;

class LayoutTest extends TestCase
{
    public function test_halaman_dimuat_tanpa_aset_eksternal(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $html = $response->getContent();
        $this->assertDoesNotMatchRegularExpression('#https?://(?!127\.0\.0\.1|localhost)#i', $html);
        $response->assertSee('SPK Zakat Al Muhajirin');
    }
}
