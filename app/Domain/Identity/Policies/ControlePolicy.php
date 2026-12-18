<?php

declare(strict_types=1);

namespace App\Domain\Identity\Policies;

use App\Domain\Identity\Enums\Role;
use App\Models\Controle;
use App\Models\Examen;
use App\Models\Utilisateur;

/**
 * Grades: readable by all roles, writable by Scolarité and by a Responsable
 * de mention within their own mention.
 */
final class ControlePolicy
{
    public function viewAny(Utilisateur $user): bool
    {
        return true;
    }

    public function view(Utilisateur $user, Controle $controle): bool
    {
        return true;
    }

    public function create(Utilisateur $user, Examen $examen): bool
    {
        return $this->canWrite($user, $examen->CodeMention);
    }

    public function update(Utilisateur $user, Controle $controle): bool
    {
        return $this->canWrite($user, $controle->examen?->CodeMention);
    }

    public function delete(Utilisateur $user, Controle $controle): bool
    {
        return $this->canWrite($user, $controle->examen?->CodeMention);
    }

    private function canWrite(Utilisateur $user, ?string $codeMention): bool
    {
        return match ($user->role()) {
            Role::Scolarite => true,
            Role::RespMention => $user->managesMention($codeMention),
            Role::Secretaire => false,
        };
    }
}
