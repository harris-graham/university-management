<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Niveau;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Niveau>
 */
class NiveauFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'NumNiveau' => fake()->unique()->numberBetween(1, 100000),
            'CodeNiveau' => fake()->unique()->bothify('N####'),
            'NomNiveau' => fake('fr_FR')->words(3, true),
            'NomCycle' => fake()->randomElement(['Licence', 'Master', 'Doctorat']),
        ];
    }
}
