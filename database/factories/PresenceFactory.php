<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\EmploiDuTemps;
use App\Models\Etudiant;
use App\Models\Presence;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Presence>
 */
class PresenceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $seance = EmploiDuTemps::factory()->create();
        $etudiant = Etudiant::factory()->forClasse($seance->CodeNiveau, $seance->CodeMention)->create();

        return [
            'NumEtu' => $etudiant->NumEtu,
            'IdSeance' => $seance->IdSeance,
            'DatePresence' => fake()->dateTimeBetween('-3 months', 'now')->format('Y-m-d'),
            'Statut' => fake()->randomElement(['Present', 'Absent', 'Excuse']),
            'Motif' => null,
        ];
    }
}
