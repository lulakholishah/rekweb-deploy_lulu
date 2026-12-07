<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mahasiswa; // Import Model Mahasiswa

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        Mahasiswa::create([
            'nim' => '22101140001',
            'nama' => 'Ahmad Rizky',
            'jurusan' => 'Teknik Informatika',
        ]);

        Mahasiswa::create([
            'nim' => '22101140002',
            'nama' => 'Siti Nurhaliza',
            'jurusan' => 'Sistem Informasi',
        ]);
    }
}
