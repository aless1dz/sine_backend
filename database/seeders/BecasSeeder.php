<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Beca;
use App\Models\User;
use App\Models\CicloEscolar;
use App\Models\ConceptoBeca;
use App\Models\Nivel;

class BecasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Obtenemos algunos datos de referencia existentes
        $alumnos = User::where('rols_id', 3)->take(5)->get(); // Rol 1 = Estudiante
        $conceptos = ConceptoBeca::all();
        $ciclos = CicloEscolar::all();
        $niveles = Nivel::all();

        // Si faltan datos base, mostramos advertencia en consola
        if ($alumnos->isEmpty() || $conceptos->isEmpty() || $ciclos->isEmpty() || $niveles->isEmpty()) {
            $this->command->warn('⚠️  No hay suficientes datos para generar becas. Asegúrate de tener alumnos, conceptos de beca, ciclos escolares y niveles.');
            return;
        }

        foreach ($alumnos as $alumno) {
            Beca::create([
                'alumno_id' => $alumno->id,
                'concepto_becas_id' => $conceptos->random()->id,
                'ciclo_escolar_id' => $ciclos->random()->id,
                'nivel_id' => $niveles->random()->id,
                'porcentaje' => fake()->randomFloat(2, 10, 80), // entre 10% y 80%
                'comentario' => fake()->sentence(),
                'activa' => fake()->boolean(90), // 90% activas
                'campus_id' => $alumno->campus_id,
            ]);
        }

        $this->command->info('✅ Becas generadas correctamente.');
    }
}
