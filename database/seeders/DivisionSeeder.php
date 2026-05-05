<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DivisionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('divisions')->insert([
            ['name' => 'IT & Teknologi',  'code' => 'IT',  'head_name' => null, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Keuangan',        'code' => 'KEU', 'head_name' => null, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Sumber Daya Manusia', 'code' => 'SDM', 'head_name' => null, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Umum & Logistik', 'code' => 'UM',  'head_name' => null, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Operasional',     'code' => 'OPS', 'head_name' => null, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
