<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class OtrosCobrosSeeder extends Seeder
{
    public function run(): void
    {
        $base = [
            [
                'nombre' => 'Constancia de Estudios',
                'cantidad' => 150.00,
                'aplicacion' => 'alumno',
                'nivel_id' => 1,
                'grado_grupo' => '1A',
                'alumno_id' => 1,
            ],
            [
                'nombre' => 'Credencial Reposición',
                'cantidad' => 100.00,
                'aplicacion' => 'alumno',
                'nivel_id' => 2,
                'grado_grupo' => '2B',
                'alumno_id' => 2,
            ],
            [
                'nombre' => 'Examen Extraordinario',
                'cantidad' => 200.00,
                'aplicacion' => 'alumno',
                'nivel_id' => 3,
                'grado_grupo' => '3C',
                'alumno_id' => 3,
            ],
            [
                'nombre' => 'Curso de Verano',
                'cantidad' => 1500.00,
                'aplicacion' => 'nivel',
                'nivel_id' => 1,
            ],
            [
                'nombre' => 'Material Didáctico',
                'cantidad' => 350.00,
                'aplicacion' => 'grupo',
                'nivel_id' => 2,
                'grado_grupo' => '2A',
            ],
        ];

        $rows = [];
        $firstCampusId = DB::table('campus')->min('id');
        foreach ($base as $item) {
            $campusId = null;
            if (isset($item['alumno_id'])) {
                $campusId = DB::table('users')->where('id', $item['alumno_id'])->value('campus_id');
            }
            if (!$campusId && isset($item['nivel_id'])) {
                $campusId = DB::table('niveles')->where('id', $item['nivel_id'])->value('campus_id');
            }
            if (!$campusId) {
                $campusId = $firstCampusId;
            }

            $rows[] = array_merge(
                [
                    'activo' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                $item,
                [
                    'campus_id' => $campusId,
                    'grado_grupo' => $item['grado_grupo'] ?? null,
                    'alumno_id' => $item['alumno_id'] ?? null,
                ],
            );
        }

        DB::table('otros_cobros')->insert($rows);
    }
}
