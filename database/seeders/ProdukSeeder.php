<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Produk;
use App\Models\Jenis;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Mengambil jenis produk dari JenisSeeder
        $makanan = Jenis::where('nama_jenis', 'Makanan')->first();
        $minuman = Jenis::where('nama_jenis', 'Minuman')->first();
        $kebutuhanRumahTangga = Jenis::where('nama_jenis', 'Kebutuhan Rumah Tangga')->first();
        $snack = Jenis::where('nama_jenis', 'Snacks')->first();

        // Menambahkan produk
        Produk::create([
            'nama_produk' => 'Telur Ayam',
            'harga' => 22000,
            'stok' => 50,
            'id_jenis' => $makanan->id,
            'gambar' => 'telur_ayam.jpg', // Sesuaikan dengan nama gambar
        ]);

        Produk::create([
            'nama_produk' => 'Susu UHT',
            'harga' => 15000,
            'stok' => 30,
            'id_jenis' => $minuman->id,
            'gambar' => 'susu_uht.jpg',
        ]);

        Produk::create([
            'nama_produk' => 'Pempers (Popok)',
            'harga' => 35000,
            'stok' => 20,
            'id_jenis' => $kebutuhanRumahTangga->id,
            'gambar' => 'pempers.jpg',
        ]);

        Produk::create([
            'nama_produk' => 'Mie Instan',
            'harga' => 3500,
            'stok' => 100,
            'id_jenis' => $makanan->id,
            'gambar' => 'mie_instan.jpg',
        ]);

        Produk::create([
            'nama_produk' => 'Keripik Singkong',
            'harga' => 8000,
            'stok' => 40,
            'id_jenis' => $snack->id,
            'gambar' => 'keripik_singkong.jpg',
        ]);

        Produk::create([
            'nama_produk' => 'Teh Gelas',
            'harga' => 4000,
            'stok' => 60,
            'id_jenis' => $minuman->id,
            'gambar' => 'teh_gelas.jpg',
        ]);

        Produk::create([
            'nama_produk' => 'Gula Pasir',
            'harga' => 12000,
            'stok' => 50,
            'id_jenis' => $kebutuhanRumahTangga->id,
            'gambar' => 'gula_pasir.jpg',
        ]);

        Produk::create([
            'nama_produk' => 'Sereal',
            'harga' => 25000,
            'stok' => 30,
            'id_jenis' => $makanan->id,
            'gambar' => 'sereal.jpg',
        ]);

        Produk::create([
            'nama_produk' => 'Kopi Bubuk',
            'harga' => 15000,
            'stok' => 25,
            'id_jenis' => $minuman->id,
            'gambar' => 'kopi_bubuk.jpg',
        ]);

        Produk::create([
            'nama_produk' => 'Kecap Manis',
            'harga' => 10000,
            'stok' => 35,
            'id_jenis' => $makanan->id,
            'gambar' => 'kecap_manis.jpg',
        ]);
    }
}
