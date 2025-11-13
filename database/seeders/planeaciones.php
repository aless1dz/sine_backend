<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class planeaciones extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('planeaciones')->insert([
            [
                'nombre' => 'Planeación de Matemáticas',
                'descripcion' => 'Planeación para la materia de Matemáticas.',
                'activo' => true,
            ],
            [
                'nombre' => 'Planeación de Física',
                'descripcion' => 'Planeación para la materia de Física.',
                'activo' => true,
            ],
            [
                'nombre' => 'Planeación de Química',
                'descripcion' => 'Planeación para la materia de Química.',
                'activo' => true,
            ],
            [
                'nombre' => 'Planeación de Biología',
                'descripcion' => 'Planeación para la materia de Biología.',
                'activo' => true,
            ],
            [
                'nombre' => 'Planeación de Historia',
                'descripcion' => 'Planeación para la materia de Historia.',
                'activo' => true,
            ],
            [
                'nombre' => 'Planeación de Geografía',
                'descripcion' => 'Planeación para la materia de Geografía.',
                'activo' => true,
            ],
            [
                'nombre' => 'Planeación de Literatura',
                'descripcion' => 'Planeación para la materia de Literatura.',
                'activo' => true,
            ],
            [
                'nombre' => 'Planeación de Arte',
                'descripcion' => 'Planeación para la materia de Arte.',
                'activo' => true,
            ],
            [
                'nombre' => 'Planeación de Educación Física',
                'descripcion' => 'Planeación para la materia de Educación Física.',
                'activo' => true,
            ],
            [
                'nombre' => 'Planeación de Informática',
                'descripcion' => 'Planeación para la materia de Informática.',
                'activo' => true,
            ],
        ]);
    }
}
