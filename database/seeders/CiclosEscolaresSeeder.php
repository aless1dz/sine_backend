<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CiclosEscolaresSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('ciclos_escolares')->insert([
            ['id' => 1, 'nombre' => '2023-2024', 'fecha_inicio' => '2023-08-01', 'fecha_fin' => '2024-05-31'],
            ['id' => 2, 'nombre' => '2024-2025', 'fecha_inicio' => '2024-08-01', 'fecha_fin' => '2025-05-31'],
            ['id' => 3, 'nombre' => '2025-2026', 'fecha_inicio' => '2025-08-01', 'fecha_fin' => '2026-05-31'],
            ['id' => 4, 'nombre' => '2026-2027', 'fecha_inicio' => '2026-08-01', 'fecha_fin' => '2027-05-31'],
            ['id' => 5, 'nombre' => '2027-2028', 'fecha_inicio' => '2027-08-01', 'fecha_fin' => '2028-05-31'],
        ]);
    }
}
