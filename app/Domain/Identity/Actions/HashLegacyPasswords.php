<?php

declare(strict_types=1);

namespace App\Domain\Identity\Actions;

use App\Models\Utilisateur;
use Illuminate\Support\Facades\Hash;

final class HashLegacyPasswords
{
    /**
     * Hash every password that is still stored in plain text.
     *
     * @return int number of accounts updated
     */
    public function handle(): int
    {
        $updated = 0;

        Utilisateur::query()->each(function (Utilisateur $user) use (&$updated): void {
            if (Hash::isHashed($user->MdpCGU)) {
                return;
            }

            $user->update(['MdpCGU' => $user->MdpCGU]);
            $updated++;
        });

        return $updated;
    }
}
