<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->call([
            DivisionSeeder::class,   // 1. Divisi dulu
            UserSeeder::class,        // 2. User (butuh division_id)
            CategorySeeder::class,    // 3. Kategori
            ItemSeeder::class,        // 4. Barang (butuh category_id)
        ]);
    }
}
