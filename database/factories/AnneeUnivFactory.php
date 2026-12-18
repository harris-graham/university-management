<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\AnneeUniv;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AnneeUniv>
 */
class AnneeUnivFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $debut = fake()->unique()->numberBetween(2000, 2099);

        return [
            'AnneeUniv' => $debut.'-'.($debut + 1),
        ];
    }
}
