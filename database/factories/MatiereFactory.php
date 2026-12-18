<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Classe;
use App\Models\Matiere;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Matiere>
 */
class MatiereFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $classe = Classe::factory()->create();

        return [
            'CodeMatiere' => fake()->unique()->bothify('MAT####'),
            'NomMatiere' => fake('fr_FR')->words(3, true),
            'CoeffMatiere' => fake()->numberBetween(1, 5),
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
