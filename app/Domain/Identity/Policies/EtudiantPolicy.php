<?php

declare(strict_types=1);

namespace App\Domain\Identity\Policies;

use App\Domain\Identity\Enums\Role;
use App\Models\Etudiant;
use App\Models\Utilisateur;

/**
 * Everyone may read students (RM only within their mention); only the
 * registrar's office (Scolarité, Secrétaire) may enrol, edit or expel.
 */
final class EtudiantPolicy
{
    public function viewAny(Utilisateur $user): bool
    {
        return true;
    }

    /**
     * Listing a whole class: a Responsable de mention only sees their own mention.
     */
    public function viewClass(Utilisateur $user, string $codeMention): bool
    {
        return $user->managesMention($codeMention);
    }

    public function view(Utilisateur $user, Etudiant $etudiant): bool
    {
        return $user->managesMention($etudiant->CodeMention);
    }

    public function create(Utilisateur $user): bool
    {
        return $this->canManage($user);
    }

    public function update(Utilisateur $user, Etudiant $etudiant): bool
    {
        return $this->canManage($user);
    }

    public function delete(Utilisateur $user, Etudiant $etudiant): bool
    {
        return $this->canManage($user);
    }

    private function canManage(Utilisateur $user): bool
    {
        return in_array($user->role(), [Role::Scolarite, Role::Secretaire], true);
    }
}
