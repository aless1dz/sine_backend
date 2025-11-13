<?php

namespace Database\Seeders;

use App\Models\AlumnoDato;
use App\Models\Nivel;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AlumnosConDatosSeeder extends Seeder
{
    public function run(): void
    {
        // Asegurar que existan niveles
        if (Nivel::count() === 0) {
            $this->command?->warn('No hay niveles. Ejecuta NivelesSeeder primero.');
            return;
        }

        // Si no hay alumnos, crear algunos
        if (User::where('rols_id', 3)->count() === 0) {
            $this->command?->info('No hay alumnos; creando 30...');
            \Database\Factories\AlumnoFactory::new()->count(30)->create();
        }

        $niveles = Nivel::pluck('id')->all();
        $grados = ['PRIMER SEMESTRE','SEGUNDO SEMESTRE','TERCER SEMESTRE','CUARTO SEMESTRE'];
        $grupos = ['A','B','C'];

        $alumnos = User::where('rols_id', 3)->get();
        $creados = 0;
        foreach ($alumnos as $alumno) {
            if (!AlumnoDato::where('user_id', $alumno->id)->exists()) {
                $grado = $grados[array_rand($grados)];
                $grupo = $grupos[array_rand($grupos)];
                AlumnoDato::create([
                    'user_id' => $alumno->id,
                    'nivel_id' => $niveles[array_rand($niveles)],
                    'grado' => $grado,
                    'grupo' => $grupo,
                    'grado_grupo' => trim($grado.' '.$grupo),
                    'curso_id' => null,
                    'becado' => false,
                    'campus_id' => $alumno->campus_id,
                ]);
                $creados++;
            }
        }

        $this->command?->info("AlumnoDatos creados/asegurados: {$creados}");
    }
}


