<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CampusSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('campus')->insert([
            [
                'nombre' => 'Campus Principal',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}
