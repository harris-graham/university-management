<?php

declare(strict_types=1);

namespace Database\Factories;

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
            'NomCGU' => fake()->unique()->userName(),
            'MdpCGU' => static::$password ??= Hash::make('password'),
            'RoleUGU' => 'Administrateur',
            'AbrRole' => 'ADM',
            'Email' => fake()->unique()->safeEmail(),
        ];
    }
}
