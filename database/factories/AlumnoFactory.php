<?php

namespace Database\Factories;

use App\Models\AlumnoDato;
use App\Models\Nivel;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * Factory para crear usuarios con rol Alumno (rols_id = 3)
 * y su registro en alumno_datos (si existen niveles).
 */
class AlumnoFactory extends Factory
{
    /** @var class-string<\Illuminate\Database\Eloquent\Model> */
    protected $model = User::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->firstName(),
            'lastname' => $this->faker->lastName(),
            'age' => $this->faker->numberBetween(15, 45),
            'gender' => $this->faker->randomElement(['M', 'F']),
            'email' => $this->faker->unique()->safeEmail(),
            'matricula' => $this->faker->unique()->numerify('########'),
            'curp' => $this->generarCurpFake(),
            'password' => Hash::make('password'),
            'rols_id' => 3,
            'email_verified_at' => now(),
        ];
    }

    public function configure(): static
    {
        return $this->afterCreating(function (User $alumno) {
            $nivelId = Nivel::query()->inRandomOrder()->value('id');
            if ($nivelId) {
                $grado = $this->faker->randomElement(['PRIMER SEMESTRE','SEGUNDO SEMESTRE','TERCER SEMESTRE','CUARTO SEMESTRE']);
                $grupo = $this->faker->randomElement(['A','B','C']);
                AlumnoDato::create([
                    'user_id' => $alumno->id,
                    'nivel_id' => $nivelId,
                    'curso_id' => null,
                    'grado' => $grado,
                    'grupo' => $grupo,
                    'grado_grupo' => trim($grado . ' ' . $grupo),
                    'becado' => false,
                ]);
            }
        });
    }

    private function generarCurpFake(): string
    {
        // CURP: 4 letras + 6 dígitos + H/M + 5 letras + 2 dígitos => 18 chars
        $letras = fn (int $n) => strtoupper($this->faker->bothify(str_repeat('#', $n)));
        // bothify con # genera dígitos; para letras usamos randomLetter
        $randLetters = function (int $n): string {
            $s = '';
            for ($i = 0; $i < $n; $i++) { $s .= strtoupper(chr(rand(65, 90))); }
            return $s;
        };
        $part1 = $randLetters(4);
        $part2 = $this->faker->numerify('######');
        $part3 = $this->faker->randomElement(['H', 'M']);
        $part4 = $randLetters(5);
        $part5 = $this->faker->numerify('##');
        return $part1 . $part2 . $part3 . $part4 . $part5;
    }
}


