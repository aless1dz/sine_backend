<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class materias extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // insterata los datos con nombre, descripcion y codigo
        DB::table('materias')->insert([
            [
                'nombre' => 'Matemáticas',
                'codigo' => 'MAT101',
            ],
            [
                'nombre' => 'Física',
                'codigo' => 'FIS101',
            ],
            [
                'nombre' => 'Química',
                'codigo' => 'QUI101',
            ],
            [
                'nombre' => 'Biología',
                'codigo' => 'BIO101',
            ],
            [
                'nombre' => 'Historia',
                'codigo' => 'HIS101',
            ],
            [
                'nombre' => 'Geografía',
                'codigo' => 'GEO101',
            ],
            [
                'nombre' => 'Literatura',
                'codigo' => 'LIT101',
            ],
            [
                'nombre' => 'Arte',
                'codigo' => 'ART101',
            ],
            [
                'nombre' => 'Educación Física',
                'codigo' => 'EDF101',
            ],
            [
                'nombre' => 'Informática',
                'codigo' => 'INF101',
            ],
        ]); 
    }
}
