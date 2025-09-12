<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Jenis;

class JenisSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Menambahkan jenis-jenis produk
        Jenis::create([
            'nama_jenis' => 'Makanan',
        ]);

        Jenis::create([
            'nama_jenis' => 'Minuman',
        ]);

        Jenis::create([
            'nama_jenis' => 'Kebutuhan Rumah Tangga',
        ]);

        Jenis::create([
            'nama_jenis' => 'Snacks',
        ]);
    }
}
