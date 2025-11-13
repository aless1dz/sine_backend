<?php

namespace Database\Seeders;

use App\Models\AlumnoDato;
use App\Models\Nivel;
use App\Models\User;
use Illuminate\Database\Seeder;

class AlumnoDatosSeeder extends Seeder
{
    public function run(): void
    {
        $niveles = Nivel::query()->pluck('id')->all();
        if (empty($niveles)) {
            $this->command?->warn('No hay niveles, saltando AlumnoDatosSeeder.');
            return;
        }

        $alumnos = User::query()->where('rols_id', 3)->get();
        foreach ($alumnos as $alumno) {
            if (!AlumnoDato::query()->where('user_id', $alumno->id)->exists()) {
                AlumnoDato::create([
                    'user_id' => $alumno->id,
                    'nivel_id' => $niveles[array_rand($niveles)],
                    'curso_id' => null,
                    'becado' => false,
                    'campus_id' => $alumno->campus_id,
                ]);
            }
        }
    }
}


