<?php

declare(strict_types=1);

namespace App\Domain\Identity\Actions;

use App\Models\Utilisateur;

final class UpdateProfile
{
    public function handle(Utilisateur $user, string $username, ?string $email): Utilisateur
    {
        $user->update(['NomCGU' => $username, 'Email' => $email]);

        return $user;
    }
}
