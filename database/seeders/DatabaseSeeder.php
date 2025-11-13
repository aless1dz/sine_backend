<?php

namespace Database\Seeders;

use App\Models\Nivel;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        $this->call([
             campus::class,
            RoleSeeder::class,
            UserSeeder::class,
            CampusSeeder::class,
            CarreraSeeder::class,
            NivelesSeeder::class,
            planeaciones::class,
            CiclosEscolaresSeeder::class,
            ConceptosBecaSeeder::class,
            MotivoDescuentoSeeder::class,
            DescuentosSeeder::class,
            RegistrationSeeder::class,
            BecasSeeder::class,
            materias::class,
            OtrosCobrosSeeder::class,
            AlumnosConDatosSeeder::class,
          //  MultiCampusDemoSeeder::class,
            Catalogocursos::class,
            GrupoConAlumnosSeeder::class,
            // MultiCampusDemoSeeder::class,
            ColegiaturaSeeder::class,
            PuntoCobroSeeder::class,
        ]);
    }
}
