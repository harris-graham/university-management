<?php

declare(strict_types=1);

namespace App\Domain\Identity\Policies;

use App\Domain\Identity\Enums\Role;
use App\Models\Utilisateur;

/**
 * Only the Scolarité may open a new academic year.
 */
final class AnneeUnivPolicy
{
    public function create(Utilisateur $user): bool
    {
        return $user->role() === Role::Scolarite;
    }
}
