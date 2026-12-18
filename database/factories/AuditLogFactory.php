<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\AuditLog;
use App\Models\Utilisateur;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AuditLog>
 */
class AuditLogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'IdUGU' => Utilisateur::factory(),
            'Action' => fake()->randomElement(['login', 'create', 'update', 'delete']),
            'Cible' => fake()->randomElement(['etudiant', 'matiere', 'examen', 'controle']),
            'Details' => fake('fr_FR')->sentence(),
            'IpAddress' => fake()->ipv4(),
        ];
    }
}
