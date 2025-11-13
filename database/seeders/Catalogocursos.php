<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class Catalogocursos extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // crea el seeder para catalogos_cursos sin factory 
        DB::table('catalogos_cursos')->insert([
            [
                'titulo' => 'Introducción a la Programación',
                'descripcion' => 'Curso básico sobre los fundamentos de la programación.',
                'materia_id' => 1,
                'planeacion_id' => 1,
            ],
            [
                'titulo' => 'Matemáticas Avanzadas',
                'descripcion' => 'Curso avanzado de matemáticas para estudiantes de nivel superior.',
                'materia_id' => 2,
                'planeacion_id' => 2,
            ],
            [
                'titulo' => 'Química Orgánica',
                'descripcion' => 'Estudio de los compuestos de carbono y sus reacciones.',
                'materia_id' => 3,
                'planeacion_id' => 3,
            ],
            [
                'titulo' => 'Biología Celular',
                'descripcion' => 'Análisis de la estructura y función de las células.',
                'materia_id' => 4,
                'planeacion_id' => 4,
            ],
            
        ]);
}
}
