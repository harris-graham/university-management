<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\AnneeUniv;
use App\Models\Enseigner;
use App\Models\Matiere;
use App\Models\Professeur;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Enseigner>
 */
class EnseignerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'IdProf' => fn (): int => Professeur::factory()->create()->IdProf,
            'CodeMatiere' => fn (): string => Matiere::factory()->create()->CodeMatiere,
            'AnneeUniv' => fn (): string => AnneeUniv::query()->inRandomOrder()->firstOr(fn (): AnneeUniv => AnneeUniv::factory()->create())->AnneeUniv,
        ];
    }
}
