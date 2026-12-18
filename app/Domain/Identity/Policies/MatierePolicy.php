<?php

declare(strict_types=1);

namespace App\Domain\Identity\Policies;

use App\Domain\Identity\Enums\Role;
use App\Models\Matiere;
use App\Models\Utilisateur;

/**
 * Everyone may read; Scolarité may write anywhere, a Responsable de mention
 * only inside their own mention. Secrétaire is read-only.
 */
final class MatierePolicy
{
    public function viewAny(Utilisateur $user): bool
    {
        return true;
    }

    public function view(Utilisateur $user, Matiere $model): bool
    {
        return true;
    }

    public function create(Utilisateur $user, string $codeMention): bool
    {
        return $this->canWrite($user, $codeMention);
    }

    public function update(Utilisateur $user, Matiere $model): bool
    {
        return $this->canWrite($user, $model->CodeMention);
    }

    public function delete(Utilisateur $user, Matiere $model): bool
    {
        return $this->canWrite($user, $model->CodeMention);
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
