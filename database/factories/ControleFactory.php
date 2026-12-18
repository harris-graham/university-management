<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Controle;
use App\Models\Etudiant;
use App\Models\Examen;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Controle>
 */
class ControleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $examen = Examen::factory()->create();
        $etudiant = Etudiant::factory()->forClasse($examen->CodeNiveau, $examen->CodeMention)->create();

        return [
            'CodeExam' => $examen->CodeExam,
            'NumEtu' => $etudiant->NumEtu,
            'Note' => fake()->randomFloat(2, 0, 20),
        ];
    }

    /**
     * Indicate that no grade has been entered yet.
     */
    public function withoutNote(): static
    {
        return $this->state(fn (array $attributes): array => [
            'Note' => null,
        ]);
    }
}
