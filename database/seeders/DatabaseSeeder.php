<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::create([
            'name' => 'Pemilik toko',
            'email' => 'admin@admin.com',
            'password'=> bcrypt('admin'),
            'role'=> 'admin',
        ]);
        User::create([
            'name' => 'kasir toko',
            'email' => 'kasir@kasir.com',
            'password'=> bcrypt(value: 'kasir'),
            'role'=> 'kasir',
        ]);

        $this->call(JenisSeeder::class);
        $this->call(ProdukSeeder::class);
    }
}
