<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class NivelesSeeder extends Seeder
{
    public function run(): void
    {
        $campusIds = DB::table('campus')->pluck('id')->all();
        $nombres = ['Preescolar','Primaria','Secundaria','Preparatoria'];

        $rows = [];
        foreach ($campusIds as $campusId) {
            foreach ($nombres as $nombre) {
                $row = ['nombre' => $nombre];
                if (Schema::hasColumn('niveles', 'campus_id')) {
                    $row['campus_id'] = $campusId;
                }
                $rows[] = $row;
            }
        }

        DB::table('niveles')->insert($rows);
    }
}
