<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CarreraSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('carreras')->insert([
            [
                'nombre' => 'Informática',
                'descripcion' => 'Esta carrera se centra en el desarrollo de software y tecnología',
                'campus_id' => 1,
                'activa' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'Administración',
                'descripcion' => 'Esta carrera se centra en la gestión de la empresa y el control de los procesos',
                'campus_id' => 1,
                'activa' => false,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'Contabilidad',
                'descripcion' => 'Esta carrera se centra en la gestión de los gastos y ingresos de la empresa',
                'campus_id' => 1,
                'activa' => false,
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}
