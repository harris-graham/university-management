<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Domain\Identity\Enums\Role;
use App\Models\Utilisateur;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends Factory<Utilisateur>
 */
class UtilisateurFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'NomCGU' => fake()->unique()->lexify('user_??????'),
            'MdpCGU' => static::$password ??= Hash::make('password'),
            'RoleUGU' => Role::Scolarite->label(),
            'AbrRole' => Role::Scolarite->value,
            'Email' => fake()->unique()->safeEmail(),
            'CodeMention' => null,
        ];
    }

    public function scolarite(): static
    {
        return $this->withRole(Role::Scolarite);
    }

    public function secretaire(): static
    {
        return $this->withRole(Role::Secretaire);
    }

    public function respMention(?string $codeMention = null): static
    {
        return $this->withRole(Role::RespMention)->state(['CodeMention' => $codeMention]);
    }

    public function withRole(Role $role): static
    {
        return $this->state([
            'RoleUGU' => $role->label(),
            'AbrRole' => $role->value,
        ]);
    }
}
