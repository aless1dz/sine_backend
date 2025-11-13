<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ColegiaturaSeeder extends Seeder
{
    public function run(): void
    {
        // Get all niveles IDs
        $nivelesIds = DB::table('niveles')->pluck('id')->all();
        
        // Get active ciclo escolar
        $cicloId = DB::table('ciclos_escolares')
            ->where('activo', true)
            ->value('id');

        if (!$cicloId) {
            return;
        }

        $meses = [
            'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre',
            'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio'
        ];

        $colegiaturas = [];
        $fechaBase = Carbon::create(2025, 8, 1); // Agosto 2025

        foreach ($nivelesIds as $nivelId) {
            // Get campus_id from nivel
            $campusId = DB::table('niveles')
                ->where('id', $nivelId)
                ->value('campus_id');

            // Get monto by nivel
            $monto = match($nivelId) {
                1 => 2000, // Preescolar
                2 => 2500, // Primaria
                3 => 3000, // Secundaria
                4 => 3500, // Preparatoria
                default => 2000
            };

            foreach ($meses as $index => $mes) {
                $fechaCargo = $fechaBase->copy()->addMonths($index);
                $limitePago = $fechaCargo->copy()->addDays(15);

                $colegiaturas[] = [
                    'mes' => $mes,
                    'nivel_id' => $nivelId,
                    'ciclo_escolar_id' => $cicloId,
                    'cantidad' => $monto,
                    'fecha_cargo' => $fechaCargo,
                    'limite_pago' => $limitePago,
                    'campus_id' => $campusId,
                    'activo' => true,
                    'alumnos_sin_cargo' => 0,
                    'alumnos_con_cargo' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ];
            }
        }

        DB::table('colegiaturas')->insert($colegiaturas);

        // Update counters
        $niveles = DB::table('niveles')->get();
        foreach ($niveles as $nivel) {
            $alumnosCount = DB::table('users')
                ->join('alumno_datos', 'users.id', '=', 'alumno_datos.alumno_id')
                ->where('users.rols_id', 3)
                ->where('users.status', true)
                ->where('alumno_datos.nivel_id', $nivel->id)
                ->where('alumno_datos.ciclo_escolar_id', $cicloId)
                ->count();

            DB::table('colegiaturas')
                ->where('nivel_id', $nivel->id)
                ->where('ciclo_escolar_id', $cicloId)
                ->update(['alumnos_sin_cargo' => $alumnosCount]);
        }
    }
}