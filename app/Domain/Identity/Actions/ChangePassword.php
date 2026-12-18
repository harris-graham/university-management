<?php

declare(strict_types=1);

namespace App\Domain\Identity\Actions;

use App\Models\Utilisateur;

final class ChangePassword
{
    public function handle(Utilisateur $user, string $newPassword): void
    {
        $user->update(['MdpCGU' => $newPassword]);
    }
}
