<?php

namespace Tests\Unit;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class ProductDebugServiceTest extends TestCase
{
    private function hitungHargaDiskon(float $harga, float $persenDiskon): float
    {
        if ($persenDiskon < 0 || $persenDiskon > 100) {
            throw new InvalidArgumentException('Persentase diskon harus antara 0 sampai 100.');
        }

        return $harga - ($harga * ($persenDiskon / 100));
    }

    private function hitungTotalNilaiAsetStok(float $harga, int $stok): float
    {
        return $harga * $stok;
    }

    private function cekStatusStok(int $stok): string
    {
        if ($stok <= 0) {
            return 'Habis';
        }

        if ($stok <= 5) {
            return 'Menipis';
        }

        return 'Tersedia';
    }

    public function test_hitung_harga_setelah_diskon_produk(): void
    {
        $hasil = $this->hitungHargaDiskon(100000, 20);

        $this->assertEquals(80000, $hasil);
    }

    public function test_hitung_harga_diskon_melempar_exception_jika_persen_tidak_valid(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->hitungHargaDiskon(100000, 150);
    }

    public function test_hitung_total_nilai_aset_stok_produk(): void
    {
        $totalAset = $this->hitungTotalNilaiAsetStok(8000000, 17);

        $this->assertEquals(136000000, $totalAset);
    }

    public function test_cek_status_stok_produk(): void
    {
        $this->assertEquals('Habis', $this->cekStatusStok(0));
        $this->assertEquals('Menipis', $this->cekStatusStok(3));
        $this->assertEquals('Tersedia', $this->cekStatusStok(17));
    }
}