<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Perabotan;

class PerabotanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Perabotan::create([
            'nama_barang' => 'Meja Pemeriksaan',
            'jumlah' => 5,
        ]);

        Perabotan::create([
            'nama_barang' => 'Kursi Tunggu',
            'jumlah' => 10,
        ]);

        Perabotan::create([
            'nama_barang' => 'Lampu Operasi',
            'jumlah' => 2,
        ]);

        // Tambahkan lebih banyak data jika diperlukan
    }
}