<?php

namespace Tests\Unit\Fuzzy;

use App\Fuzzy\Membership;
use PHPUnit\Framework\TestCase;

class MembershipTest extends TestCase
{
    public function test_segitiga_penghasilan_sedang(): void
    {
        $this->assertEqualsWithDelta(0.5, Membership::triangle(1000, 500, 1500, 2500), 1e-9);
        $this->assertEqualsWithDelta(1.0, Membership::triangle(1500, 500, 1500, 2500), 1e-9);
        $this->assertEqualsWithDelta(0.0, Membership::triangle(500, 500, 1500, 2500), 1e-9);
        $this->assertEqualsWithDelta(0.0, Membership::triangle(2500, 500, 1500, 2500), 1e-9);
    }

    public function test_trapesium_bahu_kiri_dan_kanan(): void
    {
        $this->assertEqualsWithDelta(1.0, Membership::trapezoid(0, 0, 0, 500, 1500), 1e-9);
        $this->assertEqualsWithDelta(0.5, Membership::trapezoid(1000, 0, 0, 500, 1500), 1e-9);
        $this->assertEqualsWithDelta(0.0, Membership::trapezoid(1500, 0, 0, 500, 1500), 1e-9);
        $this->assertEqualsWithDelta(1.0, Membership::trapezoid(4000, 1500, 2500, 4000, 4000), 1e-9);
        $this->assertEqualsWithDelta(0.5, Membership::trapezoid(2000, 1500, 2500, 4000, 4000), 1e-9);
    }
}
