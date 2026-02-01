<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Pasien;

class PasienSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Pasien::create([
            'nama' => 'Ahmad Surya',
            'umur' => 30,
            'alamat' => 'Jl. Sudirman No. 1, Jakarta',
            'jenis_kelamin' => 'L',
            'no_hp' => '081234567890',
        ]);

        Pasien::create([
            'nama' => 'Siti Aminah',
            'umur' => 25,
            'alamat' => 'Jl. Thamrin No. 2, Jakarta',
            'jenis_kelamin' => 'P',
            'no_hp' => '081234567891',
        ]);

        // Tambahkan lebih banyak data jika diperlukan
    }
}