<?php

declare(strict_types=1);

namespace App\Domain\Identity\Actions;

use Illuminate\Support\Facades\Auth;
use RuntimeException;

final class AuthenticateUser
{
    /**
     * Log the user in against `utilisateur`. A row whose password is still
     * plain text (not yet hashed by `utilisateur:hash-passwords`) never matches.
     */
    public function handle(string $username, string $password): bool
    {
        try {
            return Auth::attempt(['NomCGU' => $username, 'password' => $password]);
        } catch (RuntimeException) {
            return false;
        }
    }
}
