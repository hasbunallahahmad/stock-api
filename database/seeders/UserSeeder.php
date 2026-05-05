<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'division_id' => 4, // Umum & Logistik
                'employee_id' => 'ADM-001',
                'name'        => 'Admin Gudang',
                'email'       => 'admin@stock.local',
                'password'    => Hash::make('password123'),
                'role'        => 'admin',
                'is_active'   => true,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'division_id' => 1, // IT
                'employee_id' => 'EMP-001',
                'name'        => 'Budi Santoso',
                'email'       => 'budi@stock.local',
                'password'    => Hash::make('password123'),
                'role'        => 'user',
                'is_active'   => true,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'division_id' => 2, // Keuangan
                'employee_id' => 'EMP-002',
                'name'        => 'Siti Rahayu',
                'email'       => 'siti@stock.local',
                'password'    => Hash::make('password123'),
                'role'        => 'user',
                'is_active'   => true,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
        ]);
    }
}
