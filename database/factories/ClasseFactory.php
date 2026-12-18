<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Classe;
use App\Models\Mention;
use App\Models\Niveau;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Classe>
 */
class ClasseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'CodeNiveau' => fn (): string => Niveau::factory()->create()->CodeNiveau,
            'CodeMention' => fn (): string => Mention::factory()->create()->CodeMention,
        ];
    }
}
