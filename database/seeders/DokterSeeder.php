<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Dokter;

class DokterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Dokter::create([
            'nama' => 'Dr. Budi Santoso',
            'spesialis' => 'Umum',
            'no_hp' => '081234567892',
            'alamat' => 'Jl. Gatot Subroto No. 3, Jakarta',
        ]);

        Dokter::create([
            'nama' => 'Dr. Rina Sari',
            'spesialis' => 'Anak',
            'no_hp' => '081234567893',
            'alamat' => 'Jl. Sudirman No. 4, Jakarta',
        ]);

        // Tambahkan lebih banyak data jika diperlukan
    }
}