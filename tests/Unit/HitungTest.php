<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class HitungTest extends TestCase
{
    public function test_hitung_total_harga(): void
    {
        $harga = 15000;
        $jumlah = 3;
        $total = $harga * $jumlah;

        $this->assertEquals(45000, $total);
    }
}