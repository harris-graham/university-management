<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\AnneeUniv;
use App\Models\Examen;
use App\Models\Matiere;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Examen>
 */
class ExamenFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $matiere = Matiere::factory()->create();

        return [
            'CodeExam' => fake()->unique()->bothify('EX-####-????'),
            'CodeNiveau' => $matiere->CodeNiveau,
            'CodeMention' => $matiere->CodeMention,
            'CodeMatiere' => $matiere->CodeMatiere,
            'DateExam' => fake()->dateTimeBetween('-6 months', '+6 months')->format('Y-m-d'),
            'AnneeUniv' => AnneeUniv::query()->orderByDesc('AnneeUniv')->firstOr(fn (): AnneeUniv => AnneeUniv::factory()->create())->AnneeUniv,
        ];
    }
}
