<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class campus extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        DB::table('campus')->insert([
            ['id' => 1, 'nombre' => 'Campus Central', ],
            ['id' => 2, 'nombre' => 'Campus Norte', ],
            ['id' => 3, 'nombre' => 'Campus Sur', ],
            ['id' => 4, 'nombre' => 'Campus Este', ],
            ['id' => 5, 'nombre' => 'Campus Oeste',],
        ]);
    }
}
