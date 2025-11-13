<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MotivoDescuentoSeeder extends Seeder
{
    public function run(): void
    {
        $nombres = ['Pago anticipado', 'Descuento familiar', 'Convenio especial'];

        // Si existe la columna campus_id, crear motivos por cada campus
        if (Schema::hasColumn('motivos_descuento', 'campus_id')) {
            $campusIds = DB::table('campus')->pluck('id')->all();
            $rows = [];
            foreach ($campusIds as $campusId) {
                foreach ($nombres as $nombre) {
                    $rows[] = [
                        'nombre' => $nombre,
                        'campus_id' => $campusId,
                    ];
                }
            }
            DB::table('motivos_descuento')->insert($rows);
            return;
        }

        // Fallback si no existe la columna campus_id
        DB::table('motivos_descuento')->insert(array_map(fn ($nombre) => ['nombre' => $nombre], $nombres));
    }
}
