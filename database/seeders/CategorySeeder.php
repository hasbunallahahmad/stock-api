<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('categories')->insert([
            [
                'name'              => 'ATK Umum',
                'code'              => 'ATK',
                'requires_approval' => false,   // Langsung ambil
                'description'       => 'Alat tulis kantor umum seperti pulpen, pensil, penghapus',
                'is_active'         => true,
                'created_at'        => now(),
                'updated_at'        => now(),
            ],
            [
                'name'              => 'Kertas & Formulir',
                'code'              => 'KTF',
                'requires_approval' => false,   // Langsung ambil
                'description'       => 'Kertas HVS, formulir, buku tulis',
                'is_active'         => true,
                'created_at'        => now(),
                'updated_at'        => now(),
            ],
            [
                'name'              => 'Tinta & Toner',
                'code'              => 'TNT',
                'requires_approval' => true,    // Perlu approval
                'description'       => 'Tinta printer, toner, refill',
                'is_active'         => true,
                'created_at'        => now(),
                'updated_at'        => now(),
            ],
            [
                'name'              => 'Perlengkapan Elektronik',
                'code'              => 'ELEK',
                'requires_approval' => true,    // Perlu approval
                'description'       => 'Kabel, flashdisk, mouse, keyboard',
                'is_active'         => true,
                'created_at'        => now(),
                'updated_at'        => now(),
            ],
        ]);
    }
}
