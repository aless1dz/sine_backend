<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Curso;
use App\Models\Material;
use App\Models\Asistencia;
use App\Models\User;

class MultiCampusDemoSeeder extends Seeder
{
    public function run(): void
    {
        // Asegurar ciclos y materias existen (usamos ids 1..)
        $cicloId = DB::table('ciclos_escolares')->value('id') ?? 1;
        $materiaId = DB::table('materias')->value('id') ?? 1;

        foreach ([1,2] as $campusId) {
            $profesor = User::where('rols_id', 2)->where('campus_id', $campusId)->first();
            $alumno = User::where('rols_id', 3)->where('campus_id', $campusId)->first();

            if (!$profesor || !$alumno) {
                continue;
            }

            // Crear curso simple por campus
            $curso = Curso::create([
                'titulo' => 'Curso Demo C'.$campusId,
                'descripcion' => 'Curso de prueba por campus',
                'codigo' => 'DEMOC'.$campusId,
                'seccion' => 'A',
                'propietario_id' => $profesor->id,
                'archivado' => 0,
                'status' => 1,
                'ciclo_escolar_id' => $cicloId,
                'materia_id' => $materiaId,
                'campus_id' => $campusId,
            ]);

            // Material del curso
            Material::create([
                'curso_id' => $curso->id,
                'autor_id' => $profesor->id,
                'titulo' => 'Material Demo C'.$campusId,
                'descripcion' => 'Archivo de apoyo',
                'archivo_path' => null,
                'url' => null,
                'status' => 1,
                'campus_id' => $campusId,
            ]);

            // Asistencia de ejemplo
            Asistencia::create([
                'curso_id' => $curso->id,
                'alumno_id' => $alumno->id,
                'fecha' => now()->toDateString(),
                'estado' => 'presente',
                'observaciones' => null,
                'tomado_por_id' => $profesor->id,
                'status' => 1,
                'campus_id' => $campusId,
            ]);
        }
    }
}


