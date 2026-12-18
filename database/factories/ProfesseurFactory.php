<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Professeur;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Professeur>
 */
class ProfesseurFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $faker = fake('fr_FR');

        return [
            'NomProf' => mb_strtoupper($faker->lastName()),
            'PrenomProf' => $faker->firstName(),
            'EmailProf' => $faker->unique()->safeEmail(),
            'TelProf' => $faker->numerify('03# ## ### ##'),
            'GradeProf' => $faker->randomElement(['Enseignant', 'Maître de conférences', 'Professeur titulaire']),
            'SpecialiteProf' => $faker->words(2, true),
            'DateRecrutement' => $faker->dateTimeBetween('-20 years', '-1 year')->format('Y-m-d'),
        ];
    }
}
