<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('rols')->insert([
            ['id' => 1, 'name' => 'admin'],
            ['id' => 2, 'name' => 'professor'],
            ['id' => 3, 'name' => 'student'],
            ['id' => 4, 'name' => 'contador'],
            ['id' => 5, 'name' => 'disabled'],
            ['id' => 6, 'name' => 'prefectura'],
        ]);
    }
}
