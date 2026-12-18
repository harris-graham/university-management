<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\AnneeUniv;
use App\Models\Classe;
use App\Models\Etudiant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Etudiant>
 */
class EtudiantFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $classe = Classe::factory()->create();
        $faker = fake('fr_FR');
        $annee = AnneeUniv::query()->inRandomOrder()->firstOr(fn (): AnneeUniv => AnneeUniv::factory()->create())->AnneeUniv;

        return [
            'NomEtu' => mb_strtoupper($faker->lastName()),
            'PrenomEtu' => $faker->firstName(),
            'DateNaiss' => $faker->dateTimeBetween('-30 years', '-17 years')->format('Y-m-d'),
            'CinEtu' => $faker->unique()->numerify('############'),
            'SexeEtu' => $faker->randomElement(['Masculin', 'Feminin']),
            'NationEtu' => 'Malagasy',
            'TelEtu' => $faker->numerify('03# ## ### ##'),
            'AdresseEtu' => $faker->streetAddress(),
            'EmailEtu' => $faker->unique()->safeEmail(),
            'DateInscr' => $faker->dateTimeBetween('-1 year', 'now')->format('Y-m-d'),
            'AnneeUniv' => $annee,
            'CodeNiveau' => $classe->CodeNiveau,
            'CodeMention' => $classe->CodeMention,
        ];
    }

    /**
     * Attach the model to an existing class.
     */
    public function forClasse(string $codeNiveau, string $codeMention): static
    {
        return $this->state(fn (array $attributes): array => [
            'CodeNiveau' => $codeNiveau,
            'CodeMention' => $codeMention,
        ]);
    }
}
