<?php

namespace Database\Seeders;

use App\Models\Clase;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         // Admin
        User::create([
            'name' => 'Admin User',
            'lastname' => 'asdf',
            'age' => 30,
            'gender' => 'M',
            'email' => 'admin@example.com',
            'curp' => 'RISA040518HCLVCNA2',
            'matricula' => '23170065',
            'password' => Hash::make('password'),
            'rols_id' => 1,
            'campus_id' => 1,
        ]);
        User::create([
            'name' => 'Saúl',
            'lastname' => 'Sánchez',
            'age' => 20,
            'gender' => 'M',
            'email' => 'saulsanchez@gmail.com',
            'password' => Hash::make('12345678'),
            'rols_id' => 1,
            'campus_id' => 1,
        ]);

        User::create([
            'name' => 'Admin Sistemas',
            'lastname' => 'ara',
            'age' => 60,
            'gender' => 'F',
            'email' => 'developeriesiz@gmail.com',
            'password' => Hash::make('iesiz2025ara'),
            'rols_id' => 1,
            'campus_id' => 1,
        ]);
        User::create([
            'name' => 'Alberto',
            'lastname' => 'Miguel Cruz',
            'age' => 40,
            'gender' => 'M',
            'email' => 'betomiguel2930@gmail.com',
            'password' => Hash::make('iesizadmin2025'),
            'rols_id' => 1,
            'campus_id' => 1,
        ]);

        // Professor
        User::create([
            'name' => 'Professor',
            'lastname' => 'User',
            'age' => 30,
            'gender' => 'M',
            'email' => 'professor@example.com',
            'curp' => 'RISA040518HCLVCNA1',
            'matricula' => '23170064',
            'password' => Hash::make('password'),
            'rols_id' => 2,
            'campus_id' => 1,
        ]);

        // Student
        User::create([
            'name' => 'Gael',
            'lastname' => 'Meza',
            'age' => 17,
            'gender' => 'M',
            'email' => 'student@example.com',
            'curp' => 'RISA040518HCLVCNA0',
            'matricula' => '23170063',
            'password' => Hash::make('password'),
            'rols_id' => 3,
            'campus_id' => 1,

        ]);
        User::create([
            'name' => 'Aless',
            'lastname' => 'Sifuentes',
            'age' => 17,
            'gender' => 'M',
            'email' => 'alesolimtz@gmail.com',
            'curp' => 'MASA060706HCLRLA7A',
            'matricula' => '34242142',
            'password' => Hash::make('password'),
            'rols_id' => 3,
            'campus_id' => 1,
        ]);


        // Student
        User::create([
            'name' => 'Misael',
            'lastname' => 'Perez',
            'age' => 21,
            'gender' => 'M',
            'email' => 'misaelperez@gmail.com',
            'curp' => 'RISA040518HCLVCNA4',
            'matricula' => '23170062',
            'password' => Hash::make('password'),
            'rols_id' => 3,
            'campus_id' => 1,
        ]);

        // Student
        User::create([
            'name' => 'Ricardo',
            'lastname' => 'Martinez',
            'age' => 30,
            'gender' => 'M',
            'email' => 'student3@example.com',
            'curp' => 'RISA040518HCLVCNA9',
            'matricula' => '23170061',
            'password' => Hash::make('password'),
            'rols_id' => 3,
            'campus_id' => 1,
        ]);

        User::create([
            'name' => 'Ricardo',
            'lastname' => 'Martinez',
            'age' => 30,
            'gender' => 'M',
            'email' => 'contador@example.com',
            'curp' => 'SICA040518HCLVCNA9',
            'matricula' => '11111111',
            'password' => Hash::make('password'),
            'rols_id' => 4,
            'campus_id' => 1,
        ]);

        // Prefectura
        User::create([
            'name' => 'Prefecto',
            'lastname' => 'Usuario',
            'age' => 35,
            'gender' => 'M',
            'email' => 'prefectura@example.com',
            'curp' => 'PREF040518HCLVCNA9',
            'matricula' => '22222222',
            'password' => Hash::make('password'),
            'rols_id' => 6,
            'campus_id' => 1,
        ]);

        // Campus 2 - usuarios de prueba
        User::create([
            'name' => 'Admin Campus 2',
            'lastname' => 'Test',
            'age' => 33,
            'gender' => 'F',
            'email' => 'admin.c2@example.com',
            'password' => Hash::make('password'),
            'rols_id' => 1,
            'campus_id' => 2,
        ]);
        User::create([
            'name' => 'Profesor C2',
            'lastname' => 'Demo',
            'age' => 40,
            'gender' => 'M',
            'email' => 'prof.c2@example.com',
            'password' => Hash::make('password'),
            'rols_id' => 2,
            'campus_id' => 2,
        ]);
        User::create([
            'name' => 'Alumno C2',
            'lastname' => 'Demo',
            'age' => 18,
            'gender' => 'F',
            'email' => 'student.c2@example.com',
            'password' => Hash::make('password'),
            'rols_id' => 3,
            'campus_id' => 2,
        ]);
    }
}
