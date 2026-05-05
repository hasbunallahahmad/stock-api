<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('items')->insert([
            // ATK Umum (category_id: 1)
            ['category_id' => 1, 'name' => 'Pulpen Hitam',     'code' => 'ATK-001', 'unit' => 'pcs',  'stock_current' => 100, 'stock_minimum' => 20, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['category_id' => 1, 'name' => 'Pensil 2B',        'code' => 'ATK-002', 'unit' => 'pcs',  'stock_current' => 50,  'stock_minimum' => 10, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['category_id' => 1, 'name' => 'Penghapus',        'code' => 'ATK-003', 'unit' => 'pcs',  'stock_current' => 8,   'stock_minimum' => 10, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['category_id' => 1, 'name' => 'Staples No.10',    'code' => 'ATK-004', 'unit' => 'buah', 'stock_current' => 15,  'stock_minimum' => 5,  'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['category_id' => 1, 'name' => 'Isi Staples No.10', 'code' => 'ATK-005', 'unit' => 'box',  'stock_current' => 3,   'stock_minimum' => 5,  'is_active' => true, 'created_at' => $now, 'updated_at' => $now],

            // Kertas & Formulir (category_id: 2)
            ['category_id' => 2, 'name' => 'Kertas HVS A4 80gr', 'code' => 'KTF-001', 'unit' => 'rim',  'stock_current' => 20, 'stock_minimum' => 5,  'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['category_id' => 2, 'name' => 'Kertas HVS F4 80gr', 'code' => 'KTF-002', 'unit' => 'rim',  'stock_current' => 10, 'stock_minimum' => 5,  'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['category_id' => 2, 'name' => 'Buku Tulis 58 Lembar', 'code' => 'KTF-003', 'unit' => 'buah', 'stock_current' => 4,  'stock_minimum' => 10, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],

            // Tinta & Toner (category_id: 3)
            ['category_id' => 3, 'name' => 'Tinta Printer HP Black', 'code' => 'TNT-001', 'unit' => 'buah', 'stock_current' => 5, 'stock_minimum' => 2, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['category_id' => 3, 'name' => 'Toner Canon 2900',       'code' => 'TNT-002', 'unit' => 'buah', 'stock_current' => 2, 'stock_minimum' => 1, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],

            // Elektronik (category_id: 4)
            ['category_id' => 4, 'name' => 'Flashdisk 32GB',   'code' => 'ELEK-001', 'unit' => 'buah', 'stock_current' => 3,  'stock_minimum' => 2,  'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['category_id' => 4, 'name' => 'Mouse USB',         'code' => 'ELEK-002', 'unit' => 'buah', 'stock_current' => 2,  'stock_minimum' => 2,  'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['category_id' => 4, 'name' => 'Kabel HDMI 1.5m',  'code' => 'ELEK-003', 'unit' => 'buah', 'stock_current' => 1,  'stock_minimum' => 2,  'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }
}
