<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ConceptosBecaSeeder extends Seeder
{
    public function run(): void
    {
        $campusIds = DB::table('campus')->pluck('id')->all();
        $nombres = ['Beca Académica','Beca Deportiva','Beca Cultural'];

        $rows = [];
        foreach ($campusIds as $campusId) {
            foreach ($nombres as $nombre) {
                $rows[] = [
                    'nombre' => $nombre,
                    'campus_id' => $campusId,
                ];
            }
        }

        DB::table('conceptos_beca')->insert($rows);
    }
}
