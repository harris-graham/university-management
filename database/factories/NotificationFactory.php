<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Notification;
use App\Models\Utilisateur;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Notification>
 */
class NotificationFactory extends Factory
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
            'Message' => fake('fr_FR')->sentence(),
            'TypeNotif' => fake()->randomElement(['info', 'warning', 'success', 'danger']),
            'Lu' => false,
        ];
    }
}
