<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Mention;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Mention>
 */
class MentionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'CodeMention' => fake()->unique()->bothify('M####'),
            'NomMention' => fake('fr_FR')->words(4, true),
        ];
    }
}
