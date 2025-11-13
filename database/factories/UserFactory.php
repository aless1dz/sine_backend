<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\Campus;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $first = fake()->firstName();
        $last = fake()->lastName();

        // Asegurar un campus válido
        $campusId = Campus::query()->value('id') ?? Campus::query()->create(['nombre' => 'Campus Principal'])->id;

        return [
            'name' => $first,
            'lastname' => $last,
            'age' => fake()->numberBetween(15, 60),
            'gender' => fake()->randomElement(['M','F']),
            'email' => fake()->unique()->safeEmail(),
            'matricula' => fake()->unique()->numerify('########'),
            // CURP de 18 caracteres (formato simplificado válido en longitud)
            'curp' => strtoupper(Str::random(4)).fake()->numerify('######').fake()->randomElement(['H','M']).strtoupper(Str::random(5)).fake()->numerify('##'),
            'password' => static::$password ??= Hash::make('password'),
            'rols_id' => 3, // por defecto alumno
            'campus_id' => $campusId,
            'email_verified_at' => now(),
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
