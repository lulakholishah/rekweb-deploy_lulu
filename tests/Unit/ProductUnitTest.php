<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class ProductUnitTest extends TestCase
{
    public function test_hitung_total_nilai_stok_produk(): void
    {
        $price = 8000000;
        $stock = 17;
        $total = $price * $stock;

        $this->assertEquals(136000000, $total);
    }
}