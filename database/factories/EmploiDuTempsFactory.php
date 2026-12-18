<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\AnneeUniv;
use App\Models\EmploiDuTemps;
use App\Models\Matiere;
use App\Models\Professeur;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EmploiDuTemps>
 */
class EmploiDuTempsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $matiere = Matiere::factory()->create();
        $debut = fake()->numberBetween(7, 16);

        return [
            'CodeNiveau' => $matiere->CodeNiveau,
            'CodeMention' => $matiere->CodeMention,
            'CodeMatiere' => $matiere->CodeMatiere,
            'IdProf' => Professeur::factory(),
            'JourSemaine' => fake()->randomElement(['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi']),
            'HeureDebut' => sprintf('%02d:00:00', $debut),
            'HeureFin' => sprintf('%02d:00:00', $debut + 2),
            'Salle' => 'Salle '.fake()->numberBetween(1, 30),
            'AnneeUniv' => fn (): string => AnneeUniv::query()->inRandomOrder()->firstOr(fn (): AnneeUniv => AnneeUniv::factory()->create())->AnneeUniv,
        ];
    }
}
