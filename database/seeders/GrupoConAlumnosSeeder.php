<?php

namespace Database\Seeders;

use App\Models\Curso;
use App\Models\Inscripcion;
use App\Models\User;
use App\Models\CicloEscolar;
use App\Models\CatalogoCurso;
use App\Models\Materia;
use App\Models\Planeacion;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class GrupoConAlumnosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Obtener o crear un profesor
        $profesor = User::where('rols_id', 2)->first();
        
        if (!$profesor) {
            $profesor = User::create([
                'name' => 'Profesor',
                'lastname' => 'Demo',
                'age' => 35,
                'gender' => 'M',
                'email' => 'profesor.demo@example.com',
                'password' => bcrypt('password'),
                'rols_id' => 2,
                'campus_id' => 1,
                'status' => 1,
            ]);
        }

        // Obtener o crear alumnos
        $alumnos = User::where('rols_id', 3)->limit(5)->get();
        
        if ($alumnos->count() < 3) {
            // Crear alumnos adicionales si no hay suficientes
            $alumnosNecesarios = 3 - $alumnos->count();
            for ($i = 0; $i < $alumnosNecesarios; $i++) {
                User::create([
                    'name' => 'Alumno',
                    'lastname' => 'Demo ' . ($i + 1),
                    'age' => 18 + $i,
                    'gender' => 'M',
                    'email' => 'alumno.demo' . ($i + 1) . '@example.com',
                    'password' => bcrypt('password'),
                    'rols_id' => 3,
                    'campus_id' => 1,
                    'status' => 1,
                ]);
            }
            $alumnos = User::where('rols_id', 3)->limit(5)->get();
        }

        // Obtener un ciclo escolar (usar el más reciente o el primero disponible)
        $cicloEscolar = CicloEscolar::orderBy('fecha_inicio', 'desc')->first();
        
        if (!$cicloEscolar) {
            $this->command->error('No hay ciclos escolares disponibles. Ejecuta CiclosEscolaresSeeder primero.');
            return;
        }

        // Obtener o crear un catálogo de curso
        $catalogoCurso = null;
        
        // Verificar si la tabla existe
        if (Schema::hasTable('catalogos_cursos')) {
            $catalogoCurso = CatalogoCurso::first();
        }
        
        // Si no existe, intentar crear uno
        if (!$catalogoCurso) {
            // Verificar si hay materias y planeaciones
            $materia = Materia::first();
            $planeacion = Planeacion::first();
            
            if (!$materia || !$planeacion) {
                $this->command->error('No hay materias o planeaciones disponibles. Ejecuta los seeders correspondientes primero.');
                return;
            }
            
            // Crear un catálogo de curso si la tabla existe
            if (Schema::hasTable('catalogos_cursos')) {
                $catalogoCurso = CatalogoCurso::create([
                    'titulo' => 'Curso de Prueba',
                    'descripcion' => 'Catálogo de curso creado automáticamente por el seeder',
                    'materia_id' => $materia->id,
                    'planeacion_id' => $planeacion->id,
                ]);
            } else {
                $this->command->error('La tabla catalogos_cursos no existe. Ejecuta las migraciones primero: php artisan migrate');
                return;
            }
        }

        // Crear el curso (grupo)
        $curso = Curso::create([
            'titulo' => 'Grupo de Prueba - ' . $catalogoCurso->titulo,
            'descripcion' => 'Este es un grupo de prueba creado por el seeder con alumnos y profesor.',
            'codigo' => strtoupper(Str::random(7)),
            'seccion' => 'A',
            'propietario_id' => $profesor->id,
            'profesor_id' => $profesor->id,
            'ciclo_escolar_id' => $cicloEscolar->id,
            'catalogo_curso_id' => $catalogoCurso->id,
            'status' => 1,
        ]);

        // Crear inscripción del profesor
        Inscripcion::firstOrCreate(
            [
                'curso_id' => $curso->id,
                'user_id' => $profesor->id,
            ],
            [
                'rol' => 'docente',
                'status' => 1,
            ]
        );

        // Crear inscripciones de los alumnos
        foreach ($alumnos as $alumno) {
            Inscripcion::firstOrCreate(
                [
                    'curso_id' => $curso->id,
                    'user_id' => $alumno->id,
                ],
                [
                    'rol' => 'alumno',
                    'status' => 1,
                ]
            );
        }

        $this->command->info("Grupo creado exitosamente:");
        $this->command->info("- Curso ID: {$curso->id}");
        $this->command->info("- Título: {$curso->titulo}");
        $this->command->info("- Código: {$curso->codigo}");
        $this->command->info("- Profesor: {$profesor->name} {$profesor->lastname}");
        $this->command->info("- Alumnos inscritos: {$alumnos->count()}");
    }
}

